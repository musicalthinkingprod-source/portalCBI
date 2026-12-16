<?php

namespace App\Http\Controllers;

use App\Support\Manual;

/** Manual del portal: portada, capítulos y novedades (ver App\Support\Manual). */
class ManualController extends Controller
{
    public function index()
    {
        $grupos    = Manual::porGrupo();
        $novedades = array_slice(Manual::novedades(), 0, 6);
        $nombre    = $this->nombre();

        return view('manual.index', compact('grupos', 'novedades', 'nombre'));
    }

    public function capitulo(string $slug)
    {
        $capitulo = Manual::capitulo($slug);
        abort_unless($capitulo && view()->exists("manual.capitulos.$slug"), 404);

        [$anterior, $siguiente] = Manual::vecinos($slug);
        $grupo     = Manual::GRUPOS[$capitulo['grupo']];
        $grupos    = Manual::porGrupo();
        $novedades = Manual::novedadesDe($slug);

        return view('manual.capitulo', compact('capitulo', 'grupo', 'grupos', 'anterior', 'siguiente', 'novedades'));
    }

    public function novedades()
    {
        $novedades = Manual::novedades();

        return view('manual.novedades', compact('novedades'));
    }

    private function nombre(): string
    {
        return Manual::SALUDOS[auth()->user()->USER ?? ''] ?? '';
    }
}
