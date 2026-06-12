<?php

namespace App\Http\Controllers;

use App\Models\TicketStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TicketStatusController extends Controller
{
    public function index()
    {
        return Inertia::render('Settings/TicketStatuses', [
            'statuses' => TicketStatus::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
        ]);

        TicketStatus::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'color' => $validated['color'] ?? '#2563eb',
        ]);

        return redirect()->back();
    }

    public function destroy(TicketStatus $ticketStatus)
    {
        $ticketStatus->delete();

        return redirect()->back();
    }
}
