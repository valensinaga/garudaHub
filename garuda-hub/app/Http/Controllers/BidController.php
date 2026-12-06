<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if (! $project->isBiddingOpen()) {
            return back()->withErrors(['proposal' => 'Lelang sudah ditutup.']);
        }

        if ($project->bids()->where('developer_id', $request->user()->id)->exists()) {
            return back()->withErrors(['proposal' => 'Kamu sudah mengajukan penawaran.']);
        }

        $data = $request->validate([
            'harga'    => ['required', 'integer', 'min:1'],
            'durasi'   => ['required', 'integer', 'min:1'],
            'proposal' => ['required', 'string'],
        ]);

        $project->bids()->create($data + ['developer_id' => $request->user()->id]);

        return back()->with('status', 'Penawaran terkirim.');
    }

    public function award(Request $request, Project $project, Bid $bid)
    {
        abort_unless($project->client_id === $request->user()->id, 403);
        abort_unless($bid->project_id === $project->id, 404);
        abort_unless($project->status === 'terbuka', 403);

        DB::transaction(function () use ($project, $bid) {
            $bid->update(['is_winner' => true]);
            $project->update(['status' => 'ditutup']);
        });

        return back()->with('status', 'Pemenang sudah dipilih.');
    }
}
