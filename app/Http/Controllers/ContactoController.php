<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Entidade;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactoController extends Controller
{
    public function index()
    {
        return Inertia::render('Contactos/Index', [
            'contactos' => Contacto::with('entidades')
                ->latest()
                ->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Contactos/Create', [
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'funcao' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:50',
            'telemovel' => 'nullable|string|max:50',
            'notas_internas' => 'nullable|string',
            'entidades' => 'nullable|array',
            'entidades.*' => 'exists:entidades,id',
        ]);

        $entidades = $validated['entidades'] ?? [];
        unset($validated['entidades']);

        $contacto = Contacto::create($validated);
        $contacto->entidades()->sync($entidades);

        return redirect()->route('contactos.show', $contacto);
    }

    public function show(Contacto $contacto)
    {
        $contacto->load(['entidades', 'tickets.status', 'tickets.inbox']);

        return Inertia::render('Contactos/Show', [
            'contacto' => $contacto,
        ]);
    }
}
