<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Matche;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function create(Matche $matche)
    {
        $teams = Team::whereIn('id', [$matche->team_home_id, $matche->team_away_id])->get();
        $players = Player::whereIn('team_id', [$matche->team_home_id, $matche->team_away_id])->get();
        return view('goals.create', compact('match', 'teams', 'players'));
    }

    public function store(Request $request, Matche $matche)
    {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'team_id' => 'required|exists:teams,id',
            'minute' => 'required|integer|min:1|max:120',
            'is_penalty' => 'boolean',
            'is_own_goal' => 'boolean',
        ]);

        Goal::create([
            'match_id' => $matche->id,
            'player_id' => $request->player_id,
            'team_id' => $request->team_id,
            'minute' => $request->minute,
            'is_penalty' => $request->is_penalty ?? false,
            'is_own_goal' => $request->is_own_goal ?? false,
        ]);

        // Update player's goal count
        $player = Player::find($request->player_id);
        $player->increment('goals');

        // Update team's goals_for
        $team = Team::find($request->team_id);
        $team->increment('goals_for');

        // Update match score
        if ($matche->team_home_id == $request->team_id) {
            $matche->increment('team_home_score');
        } else {
            $matche->increment('team_away_score');
        }

        return redirect()->route('matches.show', $matche)->with('success', 'Goal added successfully.');
    }

    public function destroy(Goal $goal)
    {
        $matche = $goal->matche;
        $player = $goal->player;
        $team = $goal->team;

        // Decrement player's goal count
        $player->decrement('goals');

        // Decrement team's goals_for
        $team->decrement('goals_for');

        // Update match score
        if ($matche->team_home_id == $team->id) {
            $matche->decrement('team_home_score');
        } else {
            $matche->decrement('team_away_score');
        }

        $goal->delete();

        return redirect()->route('matches.show', $matche)->with('success', 'Goal removed successfully.');
    }
}