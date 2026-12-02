<?php

namespace App\Http\Controllers;

use App\Models\CentroDeportivo;
use App\Models\Municipio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function homes(): View
    {
        $centrosDeportivos = CentroDeportivo::with('municipio')
            ->where('activo', true)
            ->orderBy('nombre')
            ->limit(4)
            ->get();

        return view('welcome', compact('centrosDeportivos'));
    }

    public function nowelcome(): View
    {
        return view('nosowelcome');
    }

    public function seservicios(): View
    {
        return view('serwelcome');
    }

    public function home(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isAdministrador()) {
            return redirect()->route('admin.dashboard');
        }

        $centrosDeportivos = CentroDeportivo::with('municipio.departamento')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $ciudades = Municipio::whereHas('centroDeportivo', fn ($q) => $q->where('activo', true))
            ->orderBy('nombre')
            ->pluck('nombre')
            ->unique()
            ->values();

        return view('onclick.index', compact('centrosDeportivos', 'ciudades'));
    }

    public function Nosotros(): View
    {
        return view('onclick.nosotros.nosotros');
    }

    public function Servicios(): View
    {
        return view('onclick.nosotros.servicios');
    }
}
