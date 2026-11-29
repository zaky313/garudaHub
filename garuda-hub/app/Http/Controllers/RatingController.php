<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $user = $request->user();

        if (! $user || $user->id !== $project->client_id) {
            abort(403, 'Hanya pemilik proyek yang dapat memberi rating.');
        }

        if ($project->rating) {
            return back()->with('error', 'Proyek ini sudah memiliki rating.');
        }

        $winningBid = $project->bids()->where('is_winner', true)->first();

        if (! $winningBid) {
            return back()->with('error', 'Rating hanya bisa diberikan setelah pemenang proyek dipilih.');
        }

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        Rating::create([
            'project_id' => $project->id,
            'developer_id' => $winningBid->developer_id,
            'client_id' => $user->id,
            'score' => $validated['score'],
            'review' => $validated['review'] ?? null,
        ]);

        return back()->with('success', 'Rating developer berhasil disimpan.');
    }
}