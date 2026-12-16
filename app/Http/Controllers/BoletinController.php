<?php

namespace App\Http\Controllers;

use App\Support\AnioAcademico;
use App\Helpers\ObservacionFinal;
use App\Helpers\PonderacionArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BoletinController extends Controller
{
    public static function datos(int $codigo, ?int $periodo = null): array
    {
        $anio       = AnioAcademico::actual();
        $estudiante = DB::table('ESTUDIANTES')->where('CODIGO', $codigo)->first();

        if (!$estudiante) return [];

        // Notas con materia y área
        // Extraer grado numérico del curso (ej. "2A" → 2, "10B" → 10)
        $grado = (int) preg_replace('/\D/', '', $estudiante->CURSO ?? '');

        $hayLogros = DB::getSchemaBuilder()->hasTable('LOGROS_' . $anio);

        $notasRaw = collect();
        try {
            $q = DB::table('NOTAS_' . $anio . ' as n')
                ->join('CODIGOSMAT as m',    'm.CODIGO_MAT',   '=', 'n.CODIGO_MAT')
                ->join('CODIGOSAREA as a',   'a.CODIGO_AREA',  '=', 'm.AREA_MAT')
                ->leftJoin('CODIGOS_DOC as d', 'd.CODIGO_EMP', '=', 'n.CODIGO_EMP');

            if ($hayLogros) {
                $q->leftJoin('LOGROS_' . $anio . ' as l', function ($join) use ($grado) {
                    $join->on('l.CODIGO_MAT', '=', 'n.CODIGO_MAT')
                         ->on('l.PERIODO',    '=', 'n.PERIODO')
                         ->where('l.GRADO',   '=', $grado);
                });
            }

            $selectLogro = $hayLogros ? 'l.LOGRO' : DB::raw('NULL as LOGRO');
            $q->where('n.CODIGO_ALUM', $codigo)
              ->select([
                  'n.PERIODO', 'n.NOTA', 'n.TIPODENOTA',
                  'm.NOMBRE_MAT', 'm.CODIGO_MAT',
                  'a.NOMBRE_AREA', 'a.CODIGO_AREA',
                  'd.NOMBRE_DOC',
                  $selectLogro,
              ])
              ->orderBy('a.CODIGO_AREA')
              ->orderBy('m.NOMBRE_MAT');

            if ($periodo !== null) {
                $q->where('n.PERIODO', $periodo);
            }

            $notasRaw = $q->get();
        } catch (\Exception $e) {}

        // Construir estructura áreas > materias > periodos
        $areas = [];
        foreach ($notasRaw as $n) {
            $ak = $n->CODIGO_AREA;
            $mk = $n->CODIGO_MAT;
            if (!isset($areas[$ak])) {
                $areas[$ak] = ['nombre' => $n->NOMBRE_AREA, 'materias' => []];
            }
            if (!isset($areas[$ak]['materias'][$mk])) {
                $areas[$ak]['materias'][$mk] = ['nombre' => $n->NOMBRE_MAT, 'docente' => null, 'docentePeriodo' => 0, 'periodos' => []];
            }
            // Conservar el docente del período más reciente que puso nota (el último docente que calificó).
            // Antes se tomaba el primero disponible, lo que mostraba al profesor anterior cuando cambiaba durante el año.
            if ($n->NOMBRE_DOC && (int) $n->PERIODO >= $areas[$ak]['materias'][$mk]['docentePeriodo']) {
                $areas[$ak]['materias'][$mk]['docente']        = $n->NOMBRE_DOC;
                $areas[$ak]['materias'][$mk]['docentePeriodo'] = (int) $n->PERIODO;
            }
            $areas[$ak]['materias'][$mk]['periodos'][$n->PERIODO] = [
                'nota'  => $n->NOTA,
                'tipo'  => $n->TIPODENOTA,
                'logro' => $n->LOGRO,
            ];
        }

        // Director de grupo del curso del estudiante
        $director = $estudiante->CURSO
            ? DB::table('CODIGOS_DOC')->where('DIR_GRUPO', $estudiante->CURSO)->value('NOMBRE_DOC')
            : null;

        // Observaciones del año
        $observaciones = collect();
        try {
            $observaciones = DB::table('OBSERVACIONES_' . $anio)
                ->where('CODIGO_ALUM', $codigo)
                ->orderBy('PERIODO')
                ->get()
                ->keyBy('PERIODO');
        } catch (\Exception $e) {}

        $periodoFiltro = $periodo;
        $nivel         = PonderacionArea::nivel($estudiante->CURSO ?? null);
        return compact('estudiante', 'areas', 'observaciones', 'director', 'anio', 'periodoFiltro', 'nivel');
    }

    private function accesoDocente(): array|null
    {
        $profile = auth()->user()->PROFILE;
        if (!str_starts_with($profile, 'DOC') && !str_starts_with($profile, 'COR')) return null; // no es docente

        $docente = DB::table('CODIGOS_DOC')->where('CODIGO_EMP', $profile)->first();
        return $docente ? (array) $docente : [];
    }

    public function promedios(int $codigo)
    {
        $datos = self::datos($codigo);
        if (empty($datos)) abort(404);

        $periodosVisibles = [1, 2, 3, 4];
        $origen           = 'interno';
        return view('promedios.informe', array_merge($datos, compact('origen', 'periodosVisibles')));
    }

    /**
     * Impresión masiva de promedios: una hoja por estudiante matriculado,
     * excluyendo a quienes deben más de $100.000 (salvo exención de cartera).
     * Opcional ?curso=XX para imprimir un solo curso y ?habilitaciones=1 para
     * imprimir solo a quienes están en el reporte de habilitaciones del año.
     */
    public function promediosMasivo(Request $request)
    {
        $curso          = trim((string) $request->input('curso', ''));
        $habilitaciones = $request->boolean('habilitaciones');

        $q = DB::table('ESTUDIANTES')->where('ESTADO', 'MATRICULADO');
        if ($curso !== '') $q->where('CURSO', $curso);
        if ($habilitaciones) $q->whereIn('CODIGO', ObservacionFinal::codigosConHabilitacion());
        $estudiantes = $q->get(['CODIGO', 'CURSO', 'APELLIDO1', 'APELLIDO2', 'NOMBRE1']);

        $codigos   = $estudiantes->pluck('CODIGO');
        $facturado = DB::table('facturacion')->whereIn('codigo_alumno', $codigos)
            ->groupBy('codigo_alumno')->selectRaw('codigo_alumno, SUM(valor) s')->pluck('s', 'codigo_alumno');
        $pagado    = DB::table('registro_pagos')->whereIn('codigo_alumno', $codigos)
            ->groupBy('codigo_alumno')->selectRaw('codigo_alumno, SUM(valor) s')->pluck('s', 'codigo_alumno');

        // En el modo habilitaciones se imprimen todos; cartera los retira después.
        $aptos = $habilitaciones ? $estudiantes : $estudiantes->filter(function ($e) use ($facturado, $pagado) {
            $saldo = ($facturado[$e->CODIGO] ?? 0) - ($pagado[$e->CODIGO] ?? 0);
            return $saldo <= 100000 || ExencionCarteraController::tieneExencion((int) $e->CODIGO);
        });

        // Orden por curso (grado numérico; preescolar primero) y luego por apellidos.
        $ordenCurso = fn($c) => is_numeric(preg_replace('/\D/', '', $c)) && preg_replace('/\D/', '', $c) !== ''
            ? sprintf('1-%02d-%s', (int) preg_replace('/\D/', '', $c), $c)
            : '0-' . $c;
        $aptos = $aptos->sortBy(fn($e) => $ordenCurso($e->CURSO ?? '') . '|' . $e->APELLIDO1 . ' ' . $e->APELLIDO2 . ' ' . $e->NOMBRE1);

        $hojas = [];
        foreach ($aptos as $e) {
            $datos = self::datos((int) $e->CODIGO);
            if (!empty($datos) && !empty($datos['areas'])) $hojas[] = $datos;
        }

        $excluidos        = $estudiantes->count() - $aptos->count();
        $periodosVisibles = [1, 2, 3, 4];
        $origen           = 'interno';
        $cursos = DB::table('ESTUDIANTES')->where('ESTADO', 'MATRICULADO')->whereNotNull('CURSO')
            ->distinct()->pluck('CURSO')->sortBy($ordenCurso)->values();
        return view('promedios.masivo', compact('hojas', 'excluidos', 'curso', 'habilitaciones', 'cursos', 'periodosVisibles', 'origen'));
    }

    /** Textos de la observación final del informe de promedios (editables sin tocar código). */
    public function textosObservacion()
    {
        $textos   = ObservacionFinal::textos();
        $ejemplos = ['Matemáticas', 'English Literature'];
        return view('promedios.textos', compact('textos', 'ejemplos'));
    }

    public function guardarTextosObservacion(Request $request)
    {
        $reglas = [];
        foreach (array_keys(ObservacionFinal::TEXTOS) as $clave) $reglas["textos.$clave"] = 'nullable|string|max:255';
        $request->validate($reglas);

        ObservacionFinal::guardarTextos($request->input('textos', []), auth()->user()->USER ?? null);
        return back()->with('success', 'Textos guardados. Los informes de promedios ya salen con la nueva redacción.');
    }

    public function buscar(Request $request)
    {
        $profile      = auth()->user()->PROFILE;
        $user         = auth()->user()->USER;
        $esCoordAcad  = $profile === 'COR001';
        $esDocente    = (str_starts_with($profile, 'DOC') || str_starts_with($profile, 'COR')) && !$esCoordAcad;
        $esOrientador = str_starts_with($profile, 'Ori');
        $cursoDir     = null;

        if ($esDocente) {
            $doc = DB::table('CODIGOS_DOC')->where('CODIGO_EMP', $profile)->first();
            if (!$doc || !$doc->DIR_GRUPO) {
                return redirect()->route('notas.index')
                    ->with('error', 'No tienes una dirección de grupo asignada. No puedes ver boletines.');
            }
            $cursoDir = $doc->DIR_GRUPO;
        }

        $q           = trim($request->input('q', ''));
        $estudiantes = collect();

        if ($esOrientador) {
            // Todos los estudiantes que tienen PIAR registrado
            $codigosPiar = DB::table('PIAR_DIAG')->pluck('CODIGO_ALUM');

            $estudiantes = DB::table('ESTUDIANTES')
                ->where('ESTADO', 'MATRICULADO')
                ->whereIn('CODIGO', $codigosPiar)
                ->orderBy('APELLIDO1')->orderBy('APELLIDO2')->orderBy('NOMBRE1')
                ->get();
        } else {
            $query = DB::table('ESTUDIANTES')->where('ESTADO', 'MATRICULADO');

            if ($cursoDir) {
                $query->where('CURSO', $cursoDir);
            }

            if (!$esDocente && strlen($q) >= 2) {
                $query->where(function ($q2) use ($q) {
                    $q2->where('NOMBRE1',   'like', "%{$q}%")
                       ->orWhere('APELLIDO1', 'like', "%{$q}%")
                       ->orWhere('APELLIDO2', 'like', "%{$q}%")
                       ->orWhere('CODIGO',    'like', "%{$q}%");
                });
            }

            if ($esDocente || strlen($q) >= 2) {
                $estudiantes = $query->orderBy('APELLIDO1')->orderBy('APELLIDO2')->orderBy('NOMBRE1')->get();
            }
        }

        $puedeImprimir = !$esDocente;

        // Período seleccionado (por defecto, el que tiene ventana B abierta; si ninguna, P1)
        $periodoSel = (int) $request->input('periodo', 0);
        if (!in_array($periodoSel, [1,2,3,4])) {
            $ventanaActiva = DB::table('FECHAS')
                ->where('CODIGO_FECHA', 'like', 'B%')
                ->where('INICIO', '<=', now())
                ->where('FIN',    '>=', now())
                ->orderBy('CODIGO_FECHA')
                ->value('CODIGO_FECHA');
            $periodoSel = $ventanaActiva ? (int) substr($ventanaActiva, 1) : 1;
        }

        return view('informes.boletin', compact('estudiantes', 'q', 'esDocente', 'esOrientador', 'cursoDir', 'puedeImprimir', 'periodoSel'));
    }

    public function ver(int $codigo, Request $request)
    {
        $profile      = auth()->user()->PROFILE;
        $user         = auth()->user()->USER;
        $esCoordAcad  = $profile === 'COR001';
        $esDocente    = (str_starts_with($profile, 'DOC') || str_starts_with($profile, 'COR')) && !$esCoordAcad;
        $esOrientador = str_starts_with($profile, 'Ori');

        if ($esDocente) {
            $doc = DB::table('CODIGOS_DOC')->where('CODIGO_EMP', $profile)->first();
            if (!$doc || !$doc->DIR_GRUPO) abort(403, 'No tienes dirección de grupo asignada.');

            $estudiante = DB::table('ESTUDIANTES')->where('CODIGO', $codigo)->first();
            if (!$estudiante || $estudiante->CURSO !== $doc->DIR_GRUPO) {
                abort(403, 'Este estudiante no pertenece a tu curso.');
            }
        }

        if ($esOrientador) {
            $enPiar = DB::table('PIAR_DIAG')->where('CODIGO_ALUM', $codigo)->exists();
            if (!$enPiar) abort(403, 'Este estudiante no tiene PIAR registrado.');
        }

        // Período: toma ?periodo=N si viene en la URL; si no, el período cuya ventana B está activa.
        $periodo = $request->input('periodo');
        $periodo = in_array((int) $periodo, [1,2,3,4]) ? (int) $periodo : null;

        if ($periodo === null) {
            $ventanaActiva = DB::table('FECHAS')
                ->where('CODIGO_FECHA', 'like', 'B%')
                ->where('INICIO', '<=', now())
                ->where('FIN',    '>=', now())
                ->orderBy('CODIGO_FECHA')
                ->value('CODIGO_FECHA');
            $periodo = $ventanaActiva ? (int) substr($ventanaActiva, 1) : null;
        }

        $datos = self::datos($codigo, $periodo);
        if (empty($datos)) abort(404);

        $origen        = 'interno';
        $puedeImprimir = !$esDocente;

        return view('boletines.ver', array_merge($datos, compact('origen', 'puedeImprimir')));
    }
}
