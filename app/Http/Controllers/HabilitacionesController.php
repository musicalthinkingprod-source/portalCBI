<?php

namespace App\Http\Controllers;

use App\Helpers\ObservacionFinal;
use App\Support\AnioAcademico;
use App\Support\Habilitaciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Reporte de habilitaciones del año (mat_habilitaciones): coordinación marca
 * H (habilitó) / N (no habilitó) en cada materia pendiente (P). De aquí salen la
 * observación final del informe de promedios y los compromisos de la matrícula.
 */
class HabilitacionesController extends Controller
{
    const CASOS = [
        'pendiente'  => 'Con pendientes (P)',
        'habilito'   => 'Habilitó todo',
        'compromiso' => 'No habilitó (N)',
        'mixto'      => 'Habilitó unas y otras no',
    ];

    public function index(Request $request)
    {
        $anio  = AnioAcademico::actual();
        $curso = trim((string) $request->input('curso', ''));
        $caso  = (string) $request->input('caso', '');

        $filas = DB::table('mat_habilitaciones as h')
            ->leftJoin('ESTUDIANTES as e', 'e.CODIGO', '=', 'h.CODIGO')
            ->where('h.anio', $anio)
            ->orderBy('h.id')
            ->get(['h.id', 'h.CODIGO', 'h.materia', 'h.estado', 'h.cargado_por', 'h.updated_at',
                   DB::raw('COALESCE(e.CURSO, h.curso) as CURSO'), 'e.APELLIDO1', 'e.APELLIDO2', 'e.NOMBRE1', 'e.NOMBRE2']);

        $ordenCurso = fn ($c) => preg_replace('/\D/', '', (string) $c) !== ''
            ? sprintf('1-%02d-%s', (int) preg_replace('/\D/', '', $c), $c) : '0-' . $c;

        $estudiantes = $filas->groupBy('CODIGO')->map(function ($g) {
            $e = $g->first();
            $estados = $g->pluck('estado')->unique();
            $caso = $estados->contains('P') ? 'pendiente'
                : ($estados->contains('N') ? ($estados->contains('H') ? 'mixto' : 'compromiso') : 'habilito');
            $obs = ObservacionFinal::calcular([], '', $e->CURSO, (int) $e->CODIGO);

            return (object) [
                'CODIGO'   => (int) $e->CODIGO,
                'CURSO'    => $e->CURSO,
                'nombre'   => trim("{$e->APELLIDO1} {$e->APELLIDO2} {$e->NOMBRE1} {$e->NOMBRE2}") ?: '—',
                'materias' => $g,
                'caso'     => $caso,
                'obs'      => $obs['texto'] ?? '',
            ];
        });

        $conteo = $estudiantes->countBy('caso');
        $cursos = $estudiantes->pluck('CURSO')->filter()->unique()->sortBy($ordenCurso)->values();

        if ($curso !== '') $estudiantes = $estudiantes->where('CURSO', $curso);
        if (isset(self::CASOS[$caso])) $estudiantes = $estudiantes->where('caso', $caso);
        $estudiantes = $estudiantes->sortBy(fn ($e) => $ordenCurso($e->CURSO) . '|' . $e->nombre)->values();

        $r4        = FechasController::ventanaRecuperacion(4, $anio);
        $generadas = DB::table('parametros_sistema')->where('clave', 'habilitaciones_generadas_' . $anio)->first();
        $casos     = self::CASOS;

        return view('habilitaciones.index', compact('anio', 'estudiantes', 'conteo', 'cursos', 'curso', 'caso', 'casos', 'r4', 'generadas'));
    }

    /** Cambia el estado (P/H/N) de una materia. */
    public function marcar(Request $request, int $id)
    {
        $request->validate(['estado' => 'required|in:' . implode(',', array_keys(Habilitaciones::ESTADOS))]);
        $fila = DB::table('mat_habilitaciones')->where('id', $id)->first();
        abort_unless($fila, 404);

        DB::table('mat_habilitaciones')->where('id', $id)->update([
            'estado' => $request->estado, 'cargado_por' => $this->usuario(), 'updated_at' => now(),
        ]);

        return $this->volver($fila->CODIGO, (int) $fila->anio, "{$fila->CODIGO} · {$fila->materia}: " . Habilitaciones::ESTADOS[$request->estado] . '.');
    }

    /** Agrega una materia (o un estudiante nuevo) al reporte. */
    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'CODIGO'  => 'required|integer|exists:ESTUDIANTES,CODIGO',
            'materia' => 'required|string|max:80',
            'estado'  => 'required|in:' . implode(',', array_keys(Habilitaciones::ESTADOS)),
        ], ['CODIGO.exists' => 'No hay un estudiante con ese código.']);

        $anio    = AnioAcademico::actual();
        $materia = trim($datos['materia']);
        $materia = Habilitaciones::MATERIAS[$materia] ?? $materia;
        DB::table('mat_habilitaciones')->updateOrInsert(
            ['anio' => $anio, 'CODIGO' => $datos['CODIGO'], 'materia' => $materia],
            ['curso' => DB::table('ESTUDIANTES')->where('CODIGO', $datos['CODIGO'])->value('CURSO'),
             'estado' => $datos['estado'], 'nota' => null, 'cargado_por' => $this->usuario(),
             'created_at' => now(), 'updated_at' => now()]
        );

        return $this->volver((int) $datos['CODIGO'], $anio, "{$datos['CODIGO']} · {$materia} agregada.");
    }

    public function quitar(int $id)
    {
        $fila = DB::table('mat_habilitaciones')->where('id', $id)->first();
        abort_unless($fila, 404);
        DB::table('mat_habilitaciones')->where('id', $id)->delete();

        return $this->volver((int) $fila->CODIGO, (int) $fila->anio, "{$fila->CODIGO} · {$fila->materia} quitada del reporte.");
    }

    /** Arma ya los pendientes desde las notas (sin esperar el cierre de R4). */
    public function generar()
    {
        $anio    = AnioAcademico::actual();
        $codigos = Habilitaciones::generarPendientes($anio, $this->usuario());
        foreach ($codigos as $c) Habilitaciones::sincronizarMatricula($c, $anio, $this->usuario());

        return back()->with('success', $codigos
            ? count($codigos) . ' estudiantes agregados con sus materias en P (pendiente).'
            : 'No hay estudiantes nuevos por agregar: los que pierden materias ya están en el reporte.');
    }

    /** Reemplaza el reporte del año con el Excel (mismo formato de «Reporte Habilitaciones.xlsx»). */
    public function subir(Request $request)
    {
        $request->validate(['archivo' => 'required|file|mimes:xlsx,xls|max:5120']);
        $anio = AnioAcademico::actual();

        [$filas, $raras] = Habilitaciones::leerExcel($request->file('archivo')->getRealPath());
        if (!$filas) {
            return back()->with('error', 'El archivo no tiene filas con H o N. No se cambió nada.');
        }

        $antes = DB::table('mat_habilitaciones')->where('anio', $anio)->distinct()->pluck('CODIGO');
        Habilitaciones::guardar($anio, $filas, $this->usuario());

        $avisos = [];
        foreach ($antes->merge(array_column($filas, 'CODIGO'))->unique() as $c) {
            if ($a = Habilitaciones::sincronizarMatricula((int) $c, $anio, $this->usuario())) $avisos[] = $a;
        }

        return back()->with('success', 'Reporte reemplazado: ' . count($filas) . ' materias de '
                . count(array_unique(array_column($filas, 'CODIGO'))) . ' estudiantes.')
            ->with('avisos', array_merge(array_map(fn ($r) => "Fila ignorada (no es H ni N): {$r}", $raras), $avisos));
    }

    private function volver(int $codigo, int $anio, string $mensaje)
    {
        $aviso = Habilitaciones::sincronizarMatricula($codigo, $anio, $this->usuario());

        return back()->with('success', $mensaje)->with('avisos', $aviso ? [$aviso] : []);
    }

    private function usuario(): ?string
    {
        return auth()->user()->USER ?? null;
    }
}
