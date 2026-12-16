<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Promedios {{ $anio ?? AnioAcademico::actual() }}{{ $curso !== '' ? ' — '.$curso : '' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Figtree', sans-serif; }

        .marca-agua {
            position: fixed; inset: 0;
            display: flex; align-items: center; justify-content: center;
            pointer-events: none; opacity: 0.05; z-index: 0;
        }
        .marca-agua img { width: 50%; max-width: 420px; height: auto; }

        .pagina + .pagina { margin-top: 1.5rem; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; margin: 0; }
            /* Cada hoja ocupa exactamente el alto útil de la página (A4 − márgenes):
               la tabla se estira para repartir el espacio y las firmas quedan al pie. */
            .pagina {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                max-width: none !important;
                height: 267mm;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                break-after: page;
                page-break-after: always;
            }
            .pagina:last-child { break-after: auto; page-break-after: auto; }
            .pagina > table { flex: 1 1 auto; }
            .pagina .firmas { margin-top: auto; break-inside: avoid; }
            .pagina .firmas > div:first-child { height: 2rem !important; }
            .pagina > p:last-child { margin-top: .3rem !important; }

            /* Encabezado más bajo para dejarle el espacio a la tabla */
            .pagina > div:first-child { padding-bottom: .5rem !important; margin-bottom: .6rem !important; }
            .pagina .h-20 { height: 3.2rem !important; }

            /* Tipografía de impresión más pequeña y uniforme */
            .pagina .text-sm  { font-size: 10.5px !important; line-height: 1.3 !important; }
            .pagina .text-xs  { font-size: 9px !important;   line-height: 1.3 !important; }
            .pagina .text-lg  { font-size: 13px !important; }
            .pagina .text-3xl { font-size: 24px !important; }
            .pagina .text-xl  { font-size: 17px !important; }
            .pagina table     { font-size: 10.5px; }
            .pagina td        { line-height: 1.2 !important; }
            .pagina td, .pagina th { padding-top: 1px !important; padding-bottom: 1px !important; }
            /* Docente en su propio renglón, pequeño, sin partirse en pedazos */
            .pagina td .text-xs.italic { font-size: 8.5px !important; line-height: 1.05 !important; margin-top: 0 !important; white-space: nowrap; }
            /* Preescolar: columnas de período más angostas para que la dimensión y su etiqueta quepan */
            .pagina th.w-36 { width: 16% !important; }
            .pagina .area-header .shrink-0 { white-space: nowrap; }
            .pagina .mb-5 { margin-bottom: .5rem !important; }
            .pagina .p-4 { padding: .4rem .75rem !important; }
            .marca-agua { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        @page { size: A4; margin: 1.2cm 1.4cm 1.2cm 1.4cm; }
    </style>
</head>
<body class="bg-gray-200 min-h-screen py-6 print:bg-white print:py-0">

<div class="marca-agua" aria-hidden="true">
    <img src="{{ asset('images/escudoCBI.png') }}" alt="">
</div>

{{-- Barra de acciones (solo pantalla) --}}
<form method="GET" class="no-print max-w-4xl mx-auto mb-2 flex flex-wrap items-center gap-3 px-2 text-sm">
    <select name="curso" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm">
        <option value="">Todos los cursos</option>
        @foreach($cursos as $c)
            <option value="{{ $c }}" @selected($c === $curso)>{{ $c }}</option>
        @endforeach
    </select>
    <label class="flex items-center gap-1.5 text-gray-700">
        <input type="checkbox" name="habilitaciones" value="1" onchange="this.form.submit()" @checked($habilitaciones)>
        Solo estudiantes del reporte de habilitaciones
    </label>
    @if(in_array(auth()->user()->PROFILE, ['SuperAd', 'Admin', 'COR001'], true))
        <a href="{{ route('informes.promedios.textos') }}" class="ml-auto text-blue-700 hover:underline">✏️ Observaciones finales</a>
    @endif
</form>
<div class="no-print max-w-4xl mx-auto mb-4 flex justify-between items-center gap-4 px-2">
    <div class="text-sm text-gray-700">
        <strong>{{ count($hojas) }}</strong> estudiantes{{ $curso !== '' ? ' del curso '.$curso : '' }}{{ $habilitaciones ? ' del reporte de habilitaciones' : '' }} ·
        @if($habilitaciones) sin filtro de cartera @else {{ $excluidos }} excluidos por saldo pendiente mayor a $100.000 @endif
    </div>
    <button onclick="window.print()"
        class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition">
        🖨️ Imprimir / Guardar PDF
    </button>
</div>

@forelse($hojas as $h)
<div class="pagina relative z-10 max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8 print:shadow-none print:rounded-none">
    @include('promedios._hoja', array_merge($h, compact('periodosVisibles', 'origen')))
</div>
@empty
<div class="max-w-4xl mx-auto bg-white rounded-lg p-8 text-center text-gray-500">No hay estudiantes para imprimir.</div>
@endforelse

</body>
</html>
