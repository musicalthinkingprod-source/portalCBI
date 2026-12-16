@extends('layouts.app-sidebar')

@section('header', '📘 Manual · Qué ha cambiado')

@section('slot')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('manual.index') }}" class="text-sm text-blue-700 hover:underline">← Volver al manual</a>
    <div class="mt-4 rounded-3xl bg-gradient-to-br from-amber-400 to-orange-500 text-white p-8 shadow-lg mb-8">
        <h1 class="text-3xl font-bold">🆕 Historial de cambios</h1>
        <p class="mt-2 text-amber-50 text-lg">Cada vez que el portal cambia, queda anotado aquí con un enlace al capítulo que lo explica.</p>
    </div>
    <div class="bg-white rounded-3xl shadow p-6 sm:p-8">
        @include('manual._novedades', ['lista' => $novedades])
    </div>
</div>
@endsection
