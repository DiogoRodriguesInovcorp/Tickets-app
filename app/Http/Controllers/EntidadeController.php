<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use Inertia\Inertia;
use Illuminate\Http\Request;

class EntidadeController extends Controller
{
    public function index()
    {
        return Inertia::render('Entidades/Index', [
            'entidades' => Entidade::withCount('tickets')
                ->latest()
                ->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Entidades/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nif' => 'nullable|string|max:50',
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:50',
            'telemovel' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'notas_internas' => 'nullable|string',
        ]);

        $entidade = Entidade::create($validated);

        return redirect()->route('entidades.show', $entidade);
    }

    public function show(Entidade $entidade)
    {
        $entidade->load(['contactos', 'tickets.status', 'tickets.inbox']);

        return Inertia::render('Entidades/Show', [
            'entidade' => $entidade,
        ]);
    }
}
