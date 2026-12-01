@extends('layouts.app-sidebar')

@section('header', 'Nuevo aspirante ' . $anio)

@section('slot')

@if($errors->any())
<div class="mb-5 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<div class="mb-4">
    <a href="{{ route('inscripciones.index') }}" class="text-sm text-blue-700 hover:underline">← Volver a aspirantes</a>
</div>

<form method="POST" action="{{ route('inscripciones.store') }}" class="bg-white rounded-xl shadow p-5 max-w-3xl">
    @csrf
    <h2 class="text-base font-semibold text-gray-800 mb-1">Datos básicos del aspirante</h2>
    <p class="text-xs text-gray-500 mb-5">
        Con esto se abre el expediente. El resto (padres, salud, historial) se completa en la ficha o lo diligencia la familia.
        Los aspirantes que presentan examen o entrevista quedan inscritos solos: esta pantalla es para los que llegan por otra vía.
    </p>

    @php $in = 'w-full border border-gray-300 rounded-lg px-3 py-2 text-sm'; @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Primer apellido *</label>
            <input type="text" name="APELLIDO1" value="{{ old('APELLIDO1') }}" required maxlength="50" class="{{ $in }} uppercase">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Segundo apellido</label>
            <input type="text" name="APELLIDO2" value="{{ old('APELLIDO2') }}" maxlength="50" class="{{ $in }} uppercase">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Primer nombre *</label>
            <input type="text" name="NOMBRE1" value="{{ old('NOMBRE1') }}" required maxlength="50" class="{{ $in }} uppercase">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Segundo nombre</label>
            <input type="text" name="NOMBRE2" value="{{ old('NOMBRE2') }}" maxlength="50" class="{{ $in }} uppercase">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Tipo de documento *</label>
            <select name="documento_tipo" required class="{{ $in }}">
                @foreach(\App\Support\Inscripciones::TIPOS_DOCUMENTO as $k => $t)
                    <option value="{{ $k }}" @selected(old('documento_tipo', 'RC') === $k)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Número de documento *</label>
            <input type="text" name="documento" value="{{ old('documento') }}" required maxlength="20" class="{{ $in }}">
            <p class="text-[11px] text-gray-400 mt-1">Con este documento y la fecha de nacimiento entra la familia a matrículas.</p>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Fecha de nacimiento *</label>
            <input type="date" name="FECH_NACIMIENTO" value="{{ old('FECH_NACIMIENTO') }}" required class="{{ $in }}">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Grado al que aspira *</label>
            <select name="grado" required class="{{ $in }}">
                <option value="">— Seleccione —</option>
                @foreach($grados as $num => $nombre)
                    <option value="{{ $num }}" @selected(old('grado') !== null && (int) old('grado') === $num)>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        <button class="bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg">Crear inscripción</button>
    </div>
</form>

@endsection
