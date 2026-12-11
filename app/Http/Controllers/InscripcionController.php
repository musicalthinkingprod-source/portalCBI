<?php

namespace App\Http\Controllers;

use App\Models\AdmisionEntrevista;
use App\Models\AdmisionEvaluacion;
use App\Mail\FirmaMatriculaMail;
use App\Mail\OrdenMatriculaMail;
use App\Models\MatCosto;
use App\Models\MatDocumento;
use App\Models\MatInscripcion;
use App\Support\AvanceMatricula;
use App\Support\Inscripciones;
use App\Support\MatriculaDrive;
use App\Support\MatriculaOficial;
use App\Support\OrdenesAntiguos;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Bandeja y ficha de inscripciones: el expediente de cada aspirante desde que
 * se inscribe (examen, entrevista, decisión) hasta que firma la matrícula.
 */
class InscripcionController extends Controller
{
    const PESTANAS = ['orden', 'datos', 'examen', 'entrevista', 'documentos', 'contrato', 'historial'];

    /** Estados del proceso de admisión (antes de la orden de matrícula). */
    const ESTADOS_ADMISION = ['inscrito', 'aplazado', 'admitido', 'no_admitido', 'desistio'];

    /** Aspirantes: nuevos en el proceso de admisión, con contadores por estado. */
    public function index(Request $request)
    {
        $anio = (int) $request->input('anio', Inscripciones::anioActual());
        $base = fn () => MatInscripcion::query()->where('anio', $anio)->where('tipo', 'nuevo')->whereIn('estado', self::ESTADOS_ADMISION);

        $q = $base()->withCount(['evaluaciones', 'entrevistas']);

        if ($estado = $request->input('estado')) {
            $q->where('estado', $estado);
        }
        if ($request->filled('grado')) {
            $q->where('grado', (int) $request->input('grado'));
        }
        if ($buscar = trim((string) $request->input('buscar', ''))) {
            $q->where(function ($w) use ($buscar) {
                $w->where('nombre_completo', 'like', "%$buscar%")
                  ->orWhere('documento', 'like', "%$buscar%")
                  ->orWhere('formulario', 'like', "$buscar%")
                  ->orWhere('CODIGO', $buscar);
                if (preg_match('/^INS-?0*(\d+)$/i', $buscar, $m)) {
                    $w->orWhere('id', (int) $m[1]);
                }
            });
        }

        $inscripciones = $q->orderByRaw('CODIGO IS NULL, CODIGO')->orderBy('nombre_completo')
            ->paginate(30)->withQueryString();

        $conteos = $base()->select('estado', DB::raw('COUNT(*) n'))->groupBy('estado')->pluck('n', 'estado');

        $sinInscripcion = AdmisionEvaluacion::whereNull('inscripcion_id')->count()
                        + AdmisionEntrevista::whereNull('inscripcion_id')->count();

        return view('inscripciones.index', [
            'inscripciones'  => $inscripciones,
            'conteos'        => $conteos,
            'anio'           => $anio,
            'sinInscripcion' => $sinInscripcion,
            'enMatricula'    => MatInscripcion::where('anio', $anio)->where('tipo', 'nuevo')->whereIn('estado', AvanceMatricula::ESTADOS_MATRICULA)->count(),
            'grados'         => Inscripciones::grados(),
            'puedeEditar'    => $this->puedeEditar($request),
        ]);
    }

    /** Órdenes de matrícula: quién puede recibirla, quién no y por qué (antiguos y nuevos admitidos). */
    public function antiguos(Request $request)
    {
        $anio = Inscripciones::anioActual();
        $pestana = $request->input('tab') === 'nuevos' ? 'nuevos' : 'antiguos';
        $todos = $pestana === 'nuevos' ? OrdenesAntiguos::listadoNuevos($anio) : OrdenesAntiguos::listado($anio);

        $filas = $todos
            ->when($request->input('situacion'), fn ($c, $s) => $c->where('situacion', $s))
            ->when($request->input('curso'), fn ($c, $cu) => $c->where('curso', $cu))
            ->when($request->filled('grado'), fn ($c) => $c->where('grado_siguiente', (int) $request->input('grado')))
            ->when($request->input('correo') === 'con', fn ($c) => $c->filter(fn ($f) => (bool) $f['correos']))
            ->when($request->input('correo') === 'sin', fn ($c) => $c->filter(fn ($f) => !$f['correos']))
            ->when(trim((string) $request->input('buscar')), function ($c, $b) {
                $b = mb_strtoupper($b);
                return $c->filter(fn ($f) => str_contains(mb_strtoupper($f['nombre']), $b) || str_contains((string) ($f['CODIGO'] ?? $f['etiqueta'] ?? ''), $b));
            });

        // Ordenar por columna (?orden=codigo|nombre|curso|grado|situacion&dir=asc|desc)
        $orden = in_array($request->input('orden'), ['codigo', 'nombre', 'curso', 'grado', 'situacion'], true) ? $request->input('orden') : 'codigo';
        $desc = $request->input('dir') === 'desc';
        $posSituacion = array_flip(array_keys(OrdenesAntiguos::SITUACIONES));
        $clave = match ($orden) {
            'nombre'    => fn ($f) => $f['nombre'],
            'curso'     => fn ($f) => sprintf('%03d|%s', (int) preg_replace('/\D/', '', $f['curso'] ?: '999'), $f['curso']),
            'grado'     => fn ($f) => sprintf('%03d|%s', ($f['grado_siguiente'] ?? 99) + 10, $f['nombre']),
            'situacion' => fn ($f) => sprintf('%02d|%s', $posSituacion[$f['situacion']] ?? 99, $f['nombre']),
            default     => fn ($f) => sprintf('%012s', $f['CODIGO'] ?? $f['etiqueta'] ?? ''),
        };
        $filas = $filas->sortBy($clave, SORT_NATURAL, $desc);

        return view('inscripciones.ordenes', [
            'anio'     => $anio,
            'pestana'  => $pestana,
            'totales'  => [
                'antiguos' => $pestana === 'antiguos' ? $todos->count() : OrdenesAntiguos::listado($anio)->count(),
                'nuevos'   => $pestana === 'nuevos' ? $todos->count() : OrdenesAntiguos::listadoNuevos($anio)->count(),
            ],
            'filas'    => $filas->values(),
            'conteos'  => $todos->countBy('situacion'),
            'cursos'   => $todos->pluck('curso')->filter()->unique()->sort(SORT_NATURAL)->values(),
            'grados'   => Inscripciones::grados(),
            'orden'    => $orden,
            'desc'     => $desc,
            'correoOk' => $this->correoConfigurado(),
        ]);
    }

    /** Seguimiento de las matrículas que ya tienen orden, agrupadas por lo que hay que hacer. */
    public function seguimiento(Request $request)
    {
        $anio = Inscripciones::anioActual();
        $todas = MatInscripcion::where('anio', $anio)->whereIn('estado', AvanceMatricula::ESTADOS_MATRICULA)
            ->when(in_array($request->input('tipo'), ['nuevo', 'antiguo'], true), fn ($q) => $q->where('tipo', $request->input('tipo')))
            ->when($request->filled('grado'), fn ($q) => $q->where('grado', (int) $request->input('grado')))
            ->with('documentos')->get()
            ->map(function (MatInscripcion $ins) {
                $av = $ins->avance();

                return ['ins' => $ins, 'av' => $av, 'etapa' => $av->etapaSeguimiento()];
            });

        $conteos = $todas->countBy('etapa');
        $orden = array_flip(array_keys(AvanceMatricula::ETAPAS_SEGUIMIENTO));
        $filas = $todas
            ->when($request->input('etapa'), fn ($c, $e) => $c->where('etapa', $e))
            ->when(trim((string) $request->input('buscar')), function ($c, $b) {
                $b = mb_strtoupper($b);
                return $c->filter(fn ($f) => str_contains($f['ins']->nombre_completo, $b) || str_contains($f['ins']->etiquetaCodigo(), $b)
                    || str_contains((string) $f['ins']->documento, $b));
            })
            ->sortBy(fn ($f) => sprintf('%02d|%s', $orden[$f['etapa']] ?? 99, $f['ins']->nombre_completo))
            ->values();

        return view('inscripciones.seguimiento', [
            'anio'    => $anio,
            'filas'   => $filas,
            'conteos' => $conteos,
            'grados'  => Inscripciones::grados(),
        ]);
    }

    public function create()
    {
        return view('inscripciones.crear', [
            'anio'   => Inscripciones::anioActual(),
            'grados' => Inscripciones::grados(),
        ]);
    }

    /** Inscripción hecha directamente por secretaría (sin pasar antes por examen). */
    public function store(Request $request)
    {
        $anio = Inscripciones::anioActual();
        $request->merge(['documento' => Inscripciones::limpiarDocumento($request->input('documento'))]);

        $v = $request->validate([
            'documento_tipo'  => ['required', Rule::in(array_keys(Inscripciones::TIPOS_DOCUMENTO))],
            'documento'       => ['required', 'string', 'max:20',
                                  Rule::unique('mat_inscripciones', 'documento')->where('anio', $anio)],
            'FECH_NACIMIENTO' => 'required|date',
            'APELLIDO1'       => 'required|string|max:50',
            'APELLIDO2'       => 'nullable|string|max:50',
            'NOMBRE1'         => 'required|string|max:50',
            'NOMBRE2'         => 'nullable|string|max:50',
            'grado'           => ['required', 'integer', Rule::in(array_keys(Inscripciones::grados()))],
        ], [
            'documento.unique' => 'Ya hay una inscripción ' . $anio . ' con ese documento.',
        ]);

        $usuario = optional($request->user())->USER;
        $datos = collect($v)->only(['FECH_NACIMIENTO', 'APELLIDO1', 'APELLIDO2', 'NOMBRE1', 'NOMBRE2'])
            ->map(fn ($x) => is_string($x) ? mb_strtoupper(trim($x)) : $x)->filter()->all();

        $ins = new MatInscripcion([
            'anio'           => $anio,
            'tipo'           => 'nuevo',
            'documento_tipo' => $v['documento_tipo'],
            'documento'      => $v['documento'],
            'grado'          => (int) $v['grado'],
            'estado'         => 'inscrito',
            'datos'          => $datos,
            'creado_por'     => $usuario,
        ]);
        $ins->sincronizarResumen();
        $ins->save();
        $ins->registrar('creada', 'Inscripción creada por secretaría.', null, $usuario);

        return redirect()->route('inscripciones.show', $ins)->with('success', 'Inscripción creada.');
    }

    /** Ficha del aspirante con pestañas. */
    public function show(Request $request, MatInscripcion $inscripcion)
    {
        $tab = in_array($request->input('tab'), self::PESTANAS, true) ? $request->input('tab') : 'datos';
        $inscripcion->load(['evaluaciones', 'entrevistas.evaluacion', 'eventos', 'documentos']);

        // Para vincular a mano: exámenes y entrevistas que aún no tienen inscripción
        $examenesLibres = AdmisionEvaluacion::whereNull('inscripcion_id')->latest()->limit(100)
            ->get(['id', 'aspirante_nombre', 'aspirante_documento', 'grado_nombre', 'created_at']);
        $entrevistasLibres = AdmisionEntrevista::whereNull('inscripcion_id')->latest()->limit(100)
            ->get(['id', 'aspirante_nombre', 'aspirante_documento', 'grado_nombre', 'created_at']);

        return view('inscripciones.ficha', [
            'ins'               => $inscripcion,
            'tab'               => $tab,
            'pasos'             => config('matriculas.pasos', []),
            'orden'             => array_values(array_diff(config('matriculas.orden', []), ['historial', 'documentos'])),
            'catalogos'         => config('matriculas.catalogos', []),
            'grados'            => Inscripciones::grados(),
            'examenesLibres'    => $examenesLibres,
            'entrevistasLibres' => $entrevistasLibres,
            'puedeEditar'       => $this->puedeEditar($request),
            'avance'            => $inscripcion->avance(),
            'indicios'          => $tab === 'orden' ? OrdenesAntiguos::indicios($inscripcion) : [],
            'oficial'           => $tab === 'contrato' ? MatriculaOficial::vistaPrevia($inscripcion) : null,
            'cursoSede'         => $tab === 'contrato' ? MatriculaOficial::opcionesCursoSede($inscripcion->grado) : null,
        ]);
    }

    /**
     * Habilita a la familia para diligenciar la matrícula en el subdominio.
     * (La carpeta de Drive se creará aquí cuando se conecte Drive.)
     */
    public function emitirOrden(Request $request, MatInscripcion $inscripcion)
    {
        if ($inscripcion->estado !== 'admitido') {
            return back()->with('error', 'Solo se emite la orden de matrícula a aspirantes admitidos por rectoría.');
        }
        $conRetencion = [];
        if ($inscripcion->tipo === 'antiguo') {
            $fila = OrdenesAntiguos::listado($inscripcion->anio)->firstWhere('CODIGO', $inscripcion->CODIGO);
            if ($fila && $fila['situacion'] === 'retenido' && !$this->esSuperAd($request)) {
                return back()->with('error', 'No se puede emitir la orden: el estudiante tiene retención por ' . implode(', ', $fila['retenciones']) . '. Solo SuperAd puede autorizarla.');
            }
            $conRetencion = $fila && $fila['situacion'] === 'retenido' ? $fila['retenciones'] : [];
            if (!$inscripcion->promocion) {
                return back()->with('error', 'Antes de emitir la orden indique si el estudiante aprobó o no aprobó el año.');
            }
            if ($fila && $fila['situacion'] === 'egresa' && $inscripcion->promocion !== 'no_aprobo') {
                return back()->with('error', 'Un estudiante de once que aprobó egresa: solo recibe orden si no aprobó y debe repetir.');
            }
        }
        if (!$inscripcion->documento) {
            return back()->with('error', 'Para que la familia pueda ingresar, la inscripción necesita el número de documento del estudiante (pestaña Datos).');
        }

        $usuario = optional($request->user())->USER;
        $inscripcion->fill(['orden_at' => now(), 'orden_por' => $usuario,
            'codigo_orden' => $inscripcion->codigo_orden ?: Inscripciones::nuevoCodigoOrden()]);
        $inscripcion->cambiarEstado('orden_matricula', "Orden de matrícula emitida. Código de orden: {$inscripcion->codigo_orden}."
            . (!empty($conRetencion) ? ' Emitida por SuperAd con retención vigente (' . implode(', ', $conRetencion) . ').' : ''), $usuario, 'orden');

        // Carpeta de Drive donde la familia subirá sus documentos
        try {
            MatriculaDrive::make()->carpeta($inscripcion);
        } catch (\Throwable $e) {
            Log::error('Matrículas: no se pudo crear la carpeta de Drive', ['inscripcion' => $inscripcion->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'La orden quedó emitida, pero no se pudo crear la carpeta en Google Drive. Se creará al subir el primer documento.');
        }

        return back()->with('success', "Orden de matrícula emitida. Código de orden: {$inscripcion->codigo_orden}. Ya puede enviarla por correo.");
    }

    /**
     * Secretaría sube un documento en nombre de la familia (p. ej. lo trajeron en
     * papel). Como lo tiene a la vista, queda aprobado de una vez.
     */
    public function subirDocumento(Request $request, MatInscripcion $inscripcion)
    {
        $requeridos = $inscripcion->avance()->documentos();
        $formatos = $requeridos[$request->input('clave')]['formatos'] ?? config('matriculas.formatos_documento', ['pdf', 'jpg', 'jpeg', 'png']);
        $v = $request->validate([
            'clave'   => ['required', Rule::in(array_keys($requeridos))],
            'archivo' => 'required|file|mimes:' . implode(',', $formatos)
                       . '|max:' . (config('matriculas.max_mb_documento', 5) * 1024),
        ], [
            'archivo.mimes' => 'Formato no permitido para este documento. Use: ' . strtoupper(implode(', ', $formatos)) . '.',
            'archivo.max'   => 'El archivo no puede superar ' . config('matriculas.max_mb_documento', 5) . ' MB.',
        ]);

        $usuario = optional($request->user())->USER;
        $archivo = $request->file('archivo');
        $nombre  = $requeridos[$v['clave']]['nombre'];

        try {
            $doc = MatriculaDrive::make()->subirDocumento($inscripcion, $v['clave'], $nombre,
                $archivo->getContent(), $archivo->getClientOriginalName(),
                $archivo->getMimeType() ?: 'application/octet-stream', $usuario);
        } catch (\Throwable $e) {
            Log::error('Matrículas: fallo al subir documento a Drive', ['inscripcion' => $inscripcion->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'No fue posible subir el archivo a Google Drive. Intente de nuevo.');
        }

        $doc->update(['estado' => 'aprobado', 'revisado_por' => $usuario, 'revisado_at' => now()]);
        $inscripcion->registrar('documento', "Subió y aprobó «{$nombre}» ({$archivo->getClientOriginalName()}).", null, $usuario);

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'documentos'])->with('success', "«{$nombre}» subido a Drive.");
    }

    /** Muestra el documento dentro del portal (se trae de Drive; nadie necesita permisos en Drive). */
    public function verDocumento(MatInscripcion $inscripcion, \App\Models\MatDocumento $documento)
    {
        abort_unless($documento->inscripcion_id === $inscripcion->id && $documento->drive_file_id, 404);

        try {
            $contenido = MatriculaDrive::make()->contenido($documento);
        } catch (\Throwable $e) {
            Log::error('Matrículas: fallo al descargar documento de Drive', ['documento' => $documento->id, 'error' => $e->getMessage()]);
            abort(502, 'No fue posible obtener el archivo desde Google Drive.');
        }

        return response($contenido, 200, [
            'Content-Type'        => $documento->mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . addslashes($documento->nombre_archivo ?: $documento->clave) . '"',
        ]);
    }

    /**
     * Autoriza la matrícula: con el formulario completo y todos los documentos
     * aprobados, reserva el código (AA000…), renombra la carpeta de Drive y la
     * deja lista para que la familia venga a firmar.
     */
    public function autorizar(Request $request, MatInscripcion $inscripcion)
    {
        if (!in_array($inscripcion->estado, ['enviada', 'en_revision'], true)) {
            return back()->with('error', 'Solo se autorizan matrículas enviadas por la familia.');
        }
        $avance = $inscripcion->avance();
        $form = $avance->formulario();
        $docs = $avance->resumenDocumentos();
        if (!$form['completo'] || !$docs['completo']) {
            return back()->with('error', 'Para autorizar, el formulario debe estar completo y todos los documentos obligatorios aprobados '
                . "(formulario {$form['porcentaje']}%, documentos {$docs['aprobado']}/{$docs['requeridos']}).");
        }

        $usuario = optional($request->user())->USER;

        // El bloqueo evita que dos secretarías reserven el mismo código a la vez
        $codigo = DB::transaction(function () use ($inscripcion, $usuario) {
            DB::table('mat_inscripciones')->where('anio', $inscripcion->anio)->lockForUpdate()->get(['id']);
            $codigo = $inscripcion->CODIGO ?: ($inscripcion->creado_por === 'prueba'
                ? Inscripciones::siguienteCodigoPrueba()
                : Inscripciones::siguienteCodigo($inscripcion->anio));
            $inscripcion->fill(['CODIGO' => $codigo, 'autorizado_por' => $usuario, 'autorizado_at' => now()]);
            $inscripcion->cambiarEstado('lista_firma', "Matrícula autorizada. Código asignado: {$codigo}.", $usuario, 'autorizar');

            return $codigo;
        });

        try {
            MatriculaDrive::make()->renombrarCarpeta($inscripcion);
        } catch (\Throwable $e) {
            Log::warning('Matrículas: no se pudo renombrar la carpeta de Drive', ['inscripcion' => $inscripcion->id, 'error' => $e->getMessage()]);
        }

        [$enviado, $aviso] = $this->avisarFirma($inscripcion, $usuario);

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'contrato'])
            ->with($enviado ? 'success' : 'error', "Matrícula autorizada. Código {$codigo}. {$aviso}");
    }

    /** Vuelve a enviar a la familia el aviso de que ya puede venir a firmar. */
    public function reenviarAvisoFirma(Request $request, MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->estado === 'lista_firma', 404);
        [$enviado, $aviso] = $this->avisarFirma($inscripcion, optional($request->user())->USER);

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'contrato'])->with($enviado ? 'success' : 'error', $aviso);
    }

    /**
     * Correo a la familia: matrícula autorizada, fechas y horario para venir a firmar
     * y quién debe asistir. Si falla, la autorización sigue en pie y se puede reenviar.
     */
    private function avisarFirma(MatInscripcion $ins, ?string $usuario): array
    {
        $correos = OrdenesAntiguos::correos([$ins->dato('EMAIL_MADRE'), $ins->dato('EMAIL_PADRE'), $ins->dato('EMAIL_ACUD')]);
        if (!$correos) {
            return [false, 'La familia no tiene correo registrado: hay que avisarle por teléfono que ya puede venir a firmar.'];
        }
        if (!$this->correoConfigurado()) {
            return [false, 'El envío de correos no está configurado: hay que avisarle a la familia por teléfono.'];
        }

        try {
            Mail::to($correos)->send(new FirmaMatriculaMail($ins));
        } catch (\Throwable $e) {
            report($e);

            return [false, 'No se pudo enviar el aviso de firma por correo (' . OrdenesAntiguos::motivoFallo($e) . '). Puede reenviarlo desde la pestaña Contrato.'];
        }

        $ins->registrar('firma_correo', 'Aviso de firma enviado por correo a ' . implode(', ', $correos) . '.', null, $usuario);

        return [true, 'Se avisó a la familia por correo (' . implode(', ', $correos) . ') que ya puede venir a firmar.'];
    }

    /** Hoja de matrícula imprimible: datos completos y espacio para firmas. */
    public function hoja(MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->CODIGO && $inscripcion->autorizado_at, 404);

        return view('inscripciones.hoja', [
            'ins'    => $inscripcion,
            'pasos'  => config('matriculas.pasos', []),
            'docs'   => $inscripcion->avance()->documentos(),
        ]);
    }

    /**
     * Ficha de matrícula: la misma de la consulta de estudiantes (alumnos.print),
     * armada con los datos tal como quedarán en las tablas oficiales, más la foto
     * tipo documento que la familia subió a Drive.
     */
    public function ficha(MatInscripcion $inscripcion)
    {
        $filas = MatriculaOficial::vistaPrevia($inscripcion)['filas'];
        $estudiante = (object) $filas['ESTUDIANTES'];
        $estudiante->CODIGO = $inscripcion->etiquetaCodigo();

        $foto = '';   // '' = recuadro vacío para pegar la foto
        $doc = $inscripcion->documentos()->where('clave', 'foto')->whereNotNull('drive_file_id')->first();
        if ($doc && str_starts_with((string) $doc->mime, 'image/')) {
            try {
                $foto = 'data:' . $doc->mime . ';base64,' . base64_encode(MatriculaDrive::make()->contenido($doc));
            } catch (\Throwable $e) {
                Log::warning('Matrículas: no se pudo traer la foto de Drive', ['documento' => $doc->id, 'error' => $e->getMessage()]);
            }
        }

        return view('alumnos.print', [
            'estudiante' => $estudiante,
            'infoPadres' => (object) $filas['INFO_PADRES'],
            'infoAcadem' => (object) $filas['INFO_ACADEM'],
            'edad'       => $inscripcion->fecha_nacimiento?->age,
            'foto'       => $foto,
            'volver'     => route('inscripciones.show', [$inscripcion, 'tab' => 'contrato']),
        ]);
    }

    /**
     * Carta de instrucciones + pagaré en blanco (tamaño oficio). Solo se
     * prellenan nombre y cédula de quien firma; montos y fechas van en blanco.
     */
    public function pagare(MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->CODIGO && $inscripcion->autorizado_at, 404);

        return view('inscripciones.pagare', ['ins' => $inscripcion]);
    }

    /**
     * Contrato de matrícula imprimible (tamaño oficio). La fecha y las firmas se
     * llenan a mano el día de la firma.
     */
    public function contrato(MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->CODIGO && $inscripcion->autorizado_at, 404);

        // Condicionamientos: los compromisos registrados al preparar la orden
        $condicionamientos = collect($inscripcion->compromisos ?? [])
            ->map(fn ($c) => ['texto' => $c['texto'], 'tiempo' => $c['tiempo'] ?? ''])->all();

        // [costo anual, mensual]: null = espacio en blanco para llenar; false = no aplica.
        // Los valores salen de mat_costos (Excel de tesorería); sin costos cargados va en blanco.
        // Extemporánea y nivelación de inglés se llenan a mano cuando apliquen.
        $c = MatCosto::de($inscripcion);
        $pensionAnual = $c?->pension !== null ? $c->pension * 10 : null;   // diez pensiones (cláusula quinta)
        $costos = [
            'MATRÍCULA'            => [$c?->matricula, false],
            'BIBLIOBANCO'          => [$c ? ($c->bibliobanco ?? false) : null, false],
            'EXTEMPORÁNEA'         => [null, false],
            'PENSIÓN'              => [$pensionAnual, $c?->pension],
            'NIVELACIÓN DE INGLÉS' => [null, false],
            'VALOR TOTAL CONTRATO' => [$c && $c->matricula !== null && $pensionAnual !== null
                ? $c->matricula + $pensionAnual + ($c->bibliobanco ?? 0) : null, false],
        ];

        return view('inscripciones.contrato', [
            'ins'               => $inscripcion,
            'condicionamientos' => $condicionamientos,
            'costos'            => $costos,
        ]);
    }

    /**
     * La familia firmó en el colegio. Queda matriculada con su curso y sede.
     * (La copia a ESTUDIANTES / INFO_PADRES / INFO_ACADEM va aparte.)
     */
    public function firmar(Request $request, MatInscripcion $inscripcion)
    {
        if ($inscripcion->estado !== 'lista_firma') {
            return back()->with('error', 'Solo se formaliza la firma de matrículas autorizadas.');
        }
        [$cursos, $sedes] = MatriculaOficial::opcionesCursoSede($inscripcion->grado);
        $v = $request->validate([
            'fecha_firma' => 'required|date|before_or_equal:today',
            'CURSO'       => ['required', Rule::in($cursos)],
            'SEDE'        => ['required', Rule::in($sedes)],
        ]);

        $usuario = optional($request->user())->USER;
        $datos = $inscripcion->datos ?? [];
        $datos['CURSO'] = $v['CURSO'];
        $datos['SEDE']  = $v['SEDE'];
        $inscripcion->fill(['datos' => $datos, 'firmado_por' => $usuario, 'firmado_at' => $v['fecha_firma']]);
        $inscripcion->cambiarEstado('matriculado', "Firma formalizada el " . \Carbon\Carbon::parse($v['fecha_firma'])->format('d/m/Y')
            . " · curso {$v['CURSO']} · sede {$v['SEDE']}.", $usuario, 'firmar');

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'contrato'])
            ->with('success', "Matrícula formalizada: {$inscripcion->CODIGO} · {$inscripcion->nombre_completo}.");
    }

    /**
     * Guarda los datos de la orden de matrícula: promoción (antiguos), compromisos,
     * bibliobanco y saldo de cartera. Van en el correo de la orden y en el contrato.
     */
    public function compromisos(Request $request, MatInscripcion $inscripcion)
    {
        $v = $request->validate([
            'promocion'            => 'nullable|in:aprobo,no_aprobo',
            'bibliobanco'          => 'nullable|string|max:150',
            'saldo_cartera'        => 'nullable|string|max:150',
            'compromisos'          => 'array|max:15',
            'compromisos.*.texto'  => 'nullable|string|max:500',
            'compromisos.*.tiempo' => 'nullable|string|max:120',
        ]);
        $usuario = optional($request->user())->USER;

        // Promoción del antiguo: define el grado de la matrícula
        if ($inscripcion->tipo === 'antiguo' && ($v['promocion'] ?? null) !== $inscripcion->promocion) {
            $antes = $inscripcion->gradoTexto();
            $inscripcion->promocion = $v['promocion'] ?? null;
            $inscripcion->grado = OrdenesAntiguos::gradoSegunPromocion($inscripcion, $inscripcion->promocion);
            $inscripcion->save();
            $inscripcion->registrar('promocion', ($inscripcion->promocion === 'no_aprobo' ? 'No aprobó: debe cursar de nuevo' : 'Aprobó: es promovido(a)')
                . " · grado de matrícula {$antes} → {$inscripcion->gradoTexto()}.", null, $usuario);
        }
        $extra = [
            'bibliobanco'   => mb_strtoupper(trim((string) ($v['bibliobanco'] ?? ''))) ?: null,
            'saldo_cartera' => mb_strtoupper(trim((string) ($v['saldo_cartera'] ?? ''))) ?: null,
        ];
        if ($extra['bibliobanco'] !== $inscripcion->bibliobanco || $extra['saldo_cartera'] !== $inscripcion->saldo_cartera) {
            $inscripcion->update($extra);
            $inscripcion->registrar('condicionamientos', 'Bibliobanco: ' . ($extra['bibliobanco'] ?? '—') . ' · Saldo cartera: ' . ($extra['saldo_cartera'] ?? '—') . '.', null, $usuario);
        }

        $lista = collect($v['compromisos'] ?? [])
            ->map(fn ($c) => ['texto' => trim((string) ($c['texto'] ?? '')), 'tiempo' => trim((string) ($c['tiempo'] ?? ''))])
            ->filter(fn ($c) => $c['texto'] !== '')
            ->map(fn ($c) => ['texto' => mb_strtoupper($c['texto']), 'tiempo' => mb_strtoupper($c['tiempo'])])
            ->values()->all();

        if ($lista !== ($inscripcion->compromisos ?? [])) {
            $inscripcion->update(['compromisos' => $lista ?: null]);
            $inscripcion->registrar('compromisos', $lista
                ? 'Compromisos de la matrícula: ' . implode(' · ', array_map(fn ($c) => $c['texto'] . ($c['tiempo'] ? " ({$c['tiempo']})" : ''), $lista)) . '.'
                : 'Quitó los compromisos de la matrícula.', null, $usuario);
        }

        $aviso = $inscripcion->orden_enviada_at ? ' La orden ya se había enviado: si algo cambió, reenvíela para que la familia lo conozca.' : '';

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'orden'])->with('success', 'Datos de la orden guardados.' . $aviso);
    }

    /** Perfil de orden de un antiguo: crea su inscripción del año (con sus datos) y abre la pestaña Orden. */
    public function perfilAntiguo(Request $request, int $codigo)
    {
        $anio = Inscripciones::anioActual();
        $ins = MatInscripcion::where('anio', $anio)->where('CODIGO', $codigo)->first();
        if (!$ins) {
            $fila = OrdenesAntiguos::listado($anio)->firstWhere('CODIGO', $codigo);
            if (!$fila) {
                return back()->with('error', "El código {$codigo} no es un estudiante matriculado.");
            }
            $bloqueado = $fila['situacion'] === 'sin_datos' || ($fila['situacion'] === 'retenido' && !$this->esSuperAd($request));
            if ($bloqueado) {
                return back()->with('error', "{$codigo} {$fila['nombre']}: no puede recibir orden (" . OrdenesAntiguos::SITUACIONES[$fila['situacion']][0]
                    . ($fila['retenciones'] ? ': ' . implode(', ', $fila['retenciones']) : '') . ($fila['faltan'] ? ': falta ' . implode(', ', $fila['faltan']) : '') . ').');
            }
            $ins = OrdenesAntiguos::crearInscripcion($codigo, $anio, optional($request->user())->USER);
        }

        return redirect()->route('inscripciones.show', [$ins, 'tab' => 'orden']);
    }

    /** Vista previa de la orden de matrícula, tal como le llega a la familia por correo. */
    public function verOrden(MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->codigo_orden, 404);

        return view('emails.orden-matricula', ['ins' => $inscripcion]);
    }

    /** Envía la orden de matrícula a los correos registrados de la familia. */
    public function enviarOrden(Request $request, MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->codigo_orden, 404);

        $v = $request->validate([
            'correos'   => 'array',
            'correos.*' => 'email',
            'otro'      => 'nullable|email|max:120',
        ], ['otro.email' => 'El correo adicional no es válido.']);
        $destinos = collect($v['correos'] ?? [])->push($v['otro'] ?? null)->filter()->map(fn ($c) => mb_strtolower($c))->unique()->values();
        if ($destinos->isEmpty()) {
            return back()->with('error', 'Seleccione o escriba al menos un correo.');
        }
        if (!$this->correoConfigurado()) {
            return back()->with('error', 'El envío de correos del portal aún no está configurado. Mientras tanto puede abrir la orden y compartirla con la familia.');
        }

        try {
            Mail::to($destinos->all())->send(new OrdenMatriculaMail($inscripcion));
        } catch (\Throwable $e) {
            Log::error('Matrículas: fallo al enviar la orden por correo', ['inscripcion' => $inscripcion->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'No se pudo enviar el correo: ' . OrdenesAntiguos::motivoFallo($e) . '.');
        }

        $usuario = optional($request->user())->USER;
        $inscripcion->update(['orden_enviada_at' => now(), 'orden_enviada_a' => $destinos->implode(', ')]);
        $inscripcion->registrar('orden_correo', 'Orden de matrícula enviada por correo a ' . $destinos->implode(', ') . '.', null, $usuario);

        return back()->with('success', 'Orden enviada a ' . $destinos->implode(', ') . '.');
    }

    /** Genera un código nuevo (si la familia lo perdió o se compartió por error). El anterior deja de servir. */
    public function regenerarCodigo(Request $request, MatInscripcion $inscripcion)
    {
        abort_unless($inscripcion->codigo_orden, 404);

        $anterior = $inscripcion->codigo_orden;
        $inscripcion->update(['codigo_orden' => Inscripciones::nuevoCodigoOrden(), 'orden_enviada_at' => null, 'orden_enviada_a' => null]);
        $inscripcion->registrar('codigo_orden', "Código de orden cambiado ({$anterior} → {$inscripcion->codigo_orden}). El anterior ya no sirve.", null, optional($request->user())->USER);

        return back()->with('success', "Nuevo código de orden: {$inscripcion->codigo_orden}. Recuerde enviar la orden de nuevo.");
    }

    private function esSuperAd(Request $request): bool
    {
        return optional($request->user())->PROFILE === 'SuperAd';
    }

    /** ¿El portal tiene un servidor de correo real? (en local apunta a un buzón de pruebas) */
    private function correoConfigurado(): bool
    {
        if (config('mail.default') === 'gmail') {
            return (bool) env('GOOGLE_DRIVE_IMPERSONATE');
        }
        $host = (string) config('mail.mailers.' . config('mail.default') . '.host');

        return !in_array(config('mail.default'), ['log', 'array'], true)
            && !in_array($host, ['mailpit', 'localhost', '127.0.0.1', ''], true)
            && !str_ends_with((string) config('mail.from.address'), '@example.com');
    }

    /** Aprueba o rechaza un documento subido por la familia. */
    public function revisarDocumento(Request $request, MatInscripcion $inscripcion, MatDocumento $documento)
    {
        abort_unless($documento->inscripcion_id === $inscripcion->id, 404);

        $v = $request->validate([
            'estado' => 'required|in:aprobado,rechazado',
            'motivo' => 'required_if:estado,rechazado|nullable|string|max:500',
        ], ['motivo.required_if' => 'Escriba el motivo del rechazo: la familia lo verá para corregir.']);

        $usuario = optional($request->user())->USER;
        $documento->update([
            'estado'         => $v['estado'],
            'motivo_rechazo' => $v['estado'] === 'rechazado' ? $v['motivo'] : null,
            'revisado_por'   => $usuario,
            'revisado_at'    => now(),
        ]);

        $nombre = $inscripcion->avance()->documentos()[$documento->clave]['nombre'] ?? $documento->clave;
        $inscripcion->registrar('documento', ($v['estado'] === 'aprobado' ? 'Aprobó' : 'Rechazó') . " «{$nombre}»"
            . ($v['estado'] === 'rechazado' ? ": {$v['motivo']}" : '') . '.', null, $usuario);

        if ($inscripcion->estado === 'enviada') {
            $inscripcion->cambiarEstado('en_revision', 'Secretaría empezó a revisar los documentos.', $usuario);
        }

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'documentos'])
            ->with('success', "Documento {$v['estado']}.");
    }

    /** Guarda la pestaña Datos (identificación + campos del formulario de matrícula). */
    public function updateDatos(Request $request, MatInscripcion $inscripcion)
    {
        $reglas = [
            'grado' => ['nullable', 'integer', Rule::in(array_keys(Inscripciones::grados()))],
        ];
        $campos = $this->camposFormulario();
        foreach ($campos as $campo => $def) {
            $reglas["datos.$campo"] = $this->reglaCampo($def);
        }
        $v = $request->validate($reglas, [], $this->etiquetas($campos));

        // El número de documento es con el que entra la familia: no puede repetirse en el año
        $numero = Inscripciones::limpiarDocumento($v['datos']['NUM_DOC'] ?? null);
        if ($numero && MatInscripcion::where('anio', $inscripcion->anio)->where('documento', $numero)->where('id', '<>', $inscripcion->id)->exists()) {
            return back()->withInput()->withErrors(['datos.NUM_DOC' => "Ya hay otra inscripción {$inscripcion->anio} con el documento {$numero}."]);
        }

        // En el portal nada es obligatorio: secretaría llena lo que sepa y la familia completa.
        $antes = $inscripcion->datos ?? [];
        $datos = $antes;
        foreach (array_keys($campos) as $campo) {
            $valor = trim((string) ($v['datos'][$campo] ?? ''));
            $tipo  = $campos[$campo]['tipo'] ?? 'text';
            if ($valor !== '' && !in_array($tipo, ['email', 'date'], true)) {
                $valor = mb_strtoupper($valor);
            }
            if ($valor === '') {
                unset($datos[$campo]);
            } else {
                $datos[$campo] = $valor;
            }
        }

        $cambios = collect(array_keys($campos))
            ->filter(fn ($c) => ($antes[$c] ?? '') !== ($datos[$c] ?? ''))
            ->map(fn ($c) => $campos[$c]['label'])->values();

        $inscripcion->fill(['grado' => isset($v['grado']) ? (int) $v['grado'] : null]);
        foreach (['grado' => 'Grado'] as $col => $label) {
            if ($inscripcion->isDirty($col)) {
                $cambios->push($label);
            }
        }

        $inscripcion->datos = $datos;
        $inscripcion->sincronizarResumen();
        $inscripcion->save();

        if ($cambios->isNotEmpty()) {
            $inscripcion->registrar('datos', 'Actualizó: ' . $cambios->take(12)->implode(', ')
                . ($cambios->count() > 12 ? ' y ' . ($cambios->count() - 12) . ' más' : '') . '.', null, optional($request->user())->USER);
        }

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => 'datos'])
            ->with('success', $cambios->isNotEmpty() ? 'Datos guardados.' : 'No había cambios.');
    }

    /** Nota de seguimiento de secretaría (citaciones, novedades con la familia). */
    public function observaciones(Request $request, MatInscripcion $inscripcion)
    {
        $v = $request->validate(['observaciones' => 'nullable|string|max:3000']);
        $nueva = trim((string) ($v['observaciones'] ?? '')) ?: null;

        if ($nueva !== $inscripcion->observaciones) {
            $inscripcion->update(['observaciones' => $nueva]);
            $inscripcion->registrar('observaciones', 'Actualizó las observaciones.', null, optional($request->user())->USER);
        }

        return back()->with('success', 'Observaciones guardadas.');
    }

    /** Vincula un examen o una entrevista que quedó suelta. */
    public function vincular(Request $request, MatInscripcion $inscripcion)
    {
        $v = $request->validate([
            'evaluacion_id' => 'nullable|integer|exists:admision_evaluaciones,id',
            'entrevista_id' => 'nullable|integer|exists:admision_entrevistas,id',
        ]);
        $usuario = optional($request->user())->USER;

        if (!empty($v['evaluacion_id'])) {
            $ev = AdmisionEvaluacion::find($v['evaluacion_id']);
            $ev->update(['inscripcion_id' => $inscripcion->id]);
            $inscripcion->registrar('vincular', "Vinculó el examen de admisión #{$ev->id} ({$ev->grado_nombre}).", null, $usuario);
            $tab = 'examen';
        } elseif (!empty($v['entrevista_id'])) {
            $en = AdmisionEntrevista::with('evaluacion')->find($v['entrevista_id']);
            $en->update(['inscripcion_id' => $inscripcion->id]);
            if ($en->evaluacion && !$en->evaluacion->inscripcion_id) {
                $en->evaluacion->update(['inscripcion_id' => $inscripcion->id]);
            }
            $inscripcion->datos = Inscripciones::datosDesdeAdmision(null, $en, $inscripcion->datos ?? []);
            $inscripcion->sincronizarResumen();
            $inscripcion->save();
            $inscripcion->registrar('vincular', "Vinculó la entrevista de admisión #{$en->id}.", null, $usuario);
            Inscripciones::aplicarDecision($inscripcion, $en->rectoria_decision, $usuario);
            $tab = 'entrevista';
        } else {
            return back()->with('error', 'Selecciona qué vincular.');
        }

        return redirect()->route('inscripciones.show', [$inscripcion, 'tab' => $tab])->with('success', 'Vinculado a la inscripción.');
    }

    /** La familia desiste del proceso (o se reactiva en el estado en que iba). */
    public function desistir(Request $request, MatInscripcion $inscripcion)
    {
        $usuario = optional($request->user())->USER;

        if ($inscripcion->estado === 'desistio') {
            $previo = $inscripcion->eventos()->where('estado_nuevo', 'desistio')->value('estado_anterior') ?: 'inscrito';
            $inscripcion->cambiarEstado($previo, 'Reactivada.', $usuario, 'reactivar');

            return back()->with('success', 'Inscripción reactivada.');
        }

        if (in_array($inscripcion->estado, ['matriculado'], true)) {
            return back()->with('error', 'Un estudiante matriculado no puede marcarse como desistido.');
        }

        $v = $request->validate(['motivo' => 'required|string|max:500']);
        $inscripcion->cambiarEstado('desistio', $v['motivo'], $usuario, 'desistir');

        return back()->with('success', 'Inscripción marcada como desistida.');
    }

    /** Crea las inscripciones de los exámenes y entrevistas que existían antes de este módulo. */
    public function importarAdmision(Request $request)
    {
        $usuario = optional($request->user())->USER;
        $creadas = MatInscripcion::count();
        $vinculados = 0;

        DB::transaction(function () use ($usuario, &$vinculados) {
            foreach (AdmisionEntrevista::whereNull('inscripcion_id')->with('evaluacion')->oldest()->get() as $en) {
                $ins = $en->evaluacion?->inscripcion_id
                    ? MatInscripcion::find($en->evaluacion->inscripcion_id)
                    : null;
                if ($ins) {
                    $ins->datos = Inscripciones::datosDesdeAdmision(null, $en, $ins->datos ?? []);
                    $ins->sincronizarResumen();
                    $ins->save();
                } else {
                    $ins = Inscripciones::paraAspirante($en->evaluacion, $en, $usuario);
                }
                $en->update(['inscripcion_id' => $ins->id]);
                if ($en->evaluacion && !$en->evaluacion->inscripcion_id) {
                    $en->evaluacion->update(['inscripcion_id' => $ins->id]);
                    $vinculados++;
                }
                Inscripciones::aplicarDecision($ins, $en->rectoria_decision, $usuario);
                $vinculados++;
            }

            foreach (AdmisionEvaluacion::whereNull('inscripcion_id')->oldest()->get() as $ev) {
                $ins = Inscripciones::paraAspirante($ev, null, $usuario);
                $ev->update(['inscripcion_id' => $ins->id]);
                $vinculados++;
            }
        });

        $creadas = MatInscripcion::count() - $creadas;

        return redirect()->route('inscripciones.index')
            ->with('success', "Se vincularon {$vinculados} registros de admisión y se crearon {$creadas} inscripciones.");
    }

    // ─── Apoyo ───────────────────────────────────────────────────────────────

    /** Campos editables en el portal: todos los pasos del formulario de matrícula. */
    protected function camposFormulario(): array
    {
        $campos = [];
        foreach (config('matriculas.pasos', []) as $paso) {
            $campos += $paso['campos'] ?? [];
        }

        return $campos;
    }

    protected function reglaCampo(array $def): array
    {
        $r = ['nullable'];
        switch ($def['tipo'] ?? 'text') {
            case 'date':   $r[] = 'date'; break;
            case 'email':  $r[] = 'email'; break;
            case 'digits': $r[] = 'regex:/^\d+$/'; break;
            case 'select':
                $r[] = Rule::in(config('matriculas.catalogos.' . $def['opciones'], []));
                break;
        }
        if (!empty($def['max'])) {
            $r[] = 'max:' . $def['max'];
        }

        return $r;
    }

    protected function etiquetas(array $campos): array
    {
        $out = [];
        foreach ($campos as $c => $def) {
            $out["datos.$c"] = $def['label'];
        }

        return $out;
    }

    /** Orientación consulta; secretarías, Admin y SuperAd editan. */
    protected function puedeEditar(Request $request): bool
    {
        $p = (string) optional($request->user())->PROFILE;

        return in_array($p, ['SuperAd', 'Admin'], true) || str_starts_with($p, 'Sec');
    }
}
