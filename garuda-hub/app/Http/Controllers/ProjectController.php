<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $projects = Project::with('client')
            ->withCount('bids')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('judul', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%")
                      ->orWhere('kategori', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load(['client', 'bids.developer', 'bids.rating']);

        $averages = Rating::selectRaw('developer_id, AVG(score) as avg_score, COUNT(*) as total')
            ->whereIn('developer_id', $project->bids->pluck('developer_id'))
            ->groupBy('developer_id')
            ->get()
            ->keyBy('developer_id');

        return view('projects.show', compact('project', 'averages'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'        => ['required', 'string', 'max:200'],
            'deskripsi'    => ['required', 'string'],
            'kategori'     => ['required', 'string', 'max:50'],
            'budget_min'   => ['required', 'integer', 'min:0'],
            'budget_max'   => ['required', 'integer', 'gte:budget_min'],
            'batas_lelang' => ['required', 'date', 'after:today'],
        ]);

        $project = $request->user()->projects()->create($data);

        return redirect()->route('projects.show', $project)
            ->with('status', 'Proyek berhasil dipasang.');
    }
}
