<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InboxOperatorController extends Controller
{
    public function index(Inbox $inbox)
    {
        return Inertia::render('Inboxes/Operators', [
            'inbox' => $inbox->load('users'),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request, Inbox $inbox)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|string|in:operator,manager',
        ]);

        $inbox->users()->syncWithoutDetaching([
            $validated['user_id'] => [
                'role' => $validated['role'],
            ],
        ]);

        return redirect()->back();
    }

    public function destroy(Inbox $inbox, User $user)
    {
        $inbox->users()->detach($user->id);

        return redirect()->back();
    }
}
