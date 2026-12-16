<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Promedios — {{ $estudiante->APELLIDO1 }} {{ $estudiante->APELLIDO2 }} {{ $estudiante->NOMBRE1 }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Figtree', sans-serif; }

        /* Marca de agua (escudo). Posición fija → se repite en cada página impresa. */
        .marca-agua {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            opacity: 0.05;
            z-index: 0;
        }
        .marca-agua img { width: 50%; max-width: 420px; height: auto; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; margin: 0; }
            .pagina {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 16px !important;
                background: transparent !important;
            }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
            .area-header { page-break-after: avoid; }
            /* Forzar impresión de la marca de agua */
            .marca-agua { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        @page {
            size: A4;
            margin: 1.5cm 1.5cm 2cm 1.5cm;
        }
    </style>
</head>
<body class="bg-gray-200 min-h-screen py-6 print:bg-white print:py-0">

{{-- Marca de agua (fija, se repite en cada página al imprimir) --}}
<div class="marca-agua" aria-hidden="true">
    <img src="{{ asset('images/escudoCBI.png') }}" alt="">
</div>

{{-- Barra de acciones (solo pantalla) --}}
<div class="no-print max-w-4xl mx-auto mb-4 flex justify-between items-center px-2">
    @if(isset($origen) && $origen === 'padres')
        <a href="{{ route('padres.portal') }}"
           class="bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
            ← Portal
        </a>
    @else
        <a href="{{ url()->previous() }}"
           class="bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
            ← Volver
        </a>
    @endif
    <button onclick="window.print()"
        class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition">
        🖨️ Imprimir / Guardar PDF
    </button>
</div>

{{-- Página del informe --}}
<div class="pagina relative z-10 max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8 print:shadow-none print:rounded-none">

    @include('promedios._hoja')

</div>

</body>
</html>
