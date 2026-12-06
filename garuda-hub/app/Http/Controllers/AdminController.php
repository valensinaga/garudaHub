<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'users'    => User::latest()->get(),
            'projects' => Project::with('client')->withCount('bids')->latest()->get(),
            'bidCount' => Bid::count(),
        ]);
    }

    public function destroyProject(Project $project)
    {
        $project->delete();

        return back()->with('status', 'Proyek dihapus.');
    }
}
