<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Project $project, Bid $bid)
    {
        // Hanya klien pemilik proyek
        abort_unless($project->client_id === $request->user()->id, 403);

        // Bid harus milik proyek ini dan berstatus pemenang
        abort_unless($bid->project_id === $project->id && $bid->is_winner, 404);

        // Sekali saja per bid
        if ($bid->rating()->exists()) {
            return back()->withErrors(['score' => 'Developer ini sudah kamu beri rating.']);
        }

        $data = $request->validate([
            'score'   => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Rating::create([
            'bid_id'       => $bid->id,
            'project_id'   => $project->id,
            'client_id'    => $request->user()->id,
            'developer_id' => $bid->developer_id,
            'score'        => $data['score'],
            'comment'      => $data['comment'] ?? null,
        ]);

        return redirect()->route('projects.show', $project)
            ->with('status', 'Rating berhasil dikirim.');
    }
}
