<?php

namespace App\Http\Controllers;

use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TicketTypeController extends Controller
{
    public function index()
    {
        return Inertia::render('Settings/TicketTypes', [
            'types' => TicketType::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        TicketType::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->back();
    }

    public function destroy(TicketType $ticketType)
    {
        $ticketType->delete();

        return redirect()->back();
    }
}
