<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }

        $projects = $user->role === 'klien'
            ? $user->projects()->withCount('bids')->latest()->get()
            : collect();

        $bids = $user->role === 'developer'
            ? $user->bids()->with('project')->latest()->get()
            : collect();

        return view('dashboard', compact('projects', 'bids'));
    }
}
