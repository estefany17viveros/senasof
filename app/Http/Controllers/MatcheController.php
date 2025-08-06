<?php

namespace App\Http\Controllers;

use App\Models\Matche;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class MatcheController extends Controller
{
    public function index()
    {
        $matches = Matche::with(['teamHome', 'teamAway', 'referee'])->get();
        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        $teams = Team::all();
        $referees = User::where('role_id', 2)->get(); // Only referees
        return view('matches.create', compact('teams', 'referees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_home_id' => 'required|exists:teams,id',
            'team_away_id' => 'required|exists:teams,id|different:team_home_id',
            'match_date' => 'required|date',
            'referee_id' => 'nullable|exists:users,id',
        ]);

        Matche::create($request->all());

        return redirect()->route('matches.index')->with('success', 'Match created successfully.');
    }

    public function show(Matche $matche)
    {
        $matche->load(['teamHome', 'teamAway', 'referee', 'goals.player']);
        return view('matches.show', compact('matche'));
    }

    public function edit(Matche $matche)
    {
        $teams = Team::all();
        $referees = User::where('role_id', 2)->get(); // Only referees
        return view('matches.edit', compact('matche', 'teams', 'referees'));
    }

    public function update(Request $request, Matche $matche)
    {
        $request->validate([
            'team_home_id' => 'required|exists:teams,id',
            'team_away_id' => 'required|exists:teams,id|different:team_home_id',
            'match_date' => 'required|date',
            'team_home_score' => 'nullable|integer|min:0',
            'team_away_score' => 'nullable|integer|min:0',
            'status' => 'required|in:scheduled,ongoing,completed',
            'referee_id' => 'nullable|exists:users,id',
        ]);

        $matche->update($request->all());

        return redirect()->route('matches.index')->with('success', 'Match updated successfully.');
    }

    public function destroy(Matche $matche)
    {
        $matche->delete();
        return redirect()->route('matches.index')->with('success', 'Match deleted successfully.');
    }

    public function updateScore(Request $request, Matche $matche)
    {
        $request->validate([
            'team_home_score' => 'required|integer|min:0',
            'team_away_score' => 'required|integer|min:0',
        ]);

        $matche->update([
            'team_home_score' => $request->team_home_score,
            'team_away_score' => $request->team_away_score,
            'status' => 'completed'
        ]);

        return redirect()->route('matches.show', $matche)->with('success', 'Score updated successfully.');
    }
}
