<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
public function index()
{
    $players = Player::paginate(10); // puedes ajustar el número de ítems por página
    return view('players.index', compact('players'));
}


    public function create()
    {
        $teams = Team::all();
        return view('players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'number' => 'required|integer|min:1|max:99',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('public/players');
            $validated['photo'] = Storage::url($path);
        }

        Player::create($validated);

        return redirect()->route('players.index')->with('success', 'Jugador creado exitosamente.');
    }

    public function show($id)
    {
        $player = Player::with('team')->findOrFail($id);
        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        $teams = Team::all();
        return view('players.edit', compact('player', 'teams'));
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'number' => 'required|integer|min:1|max:99',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Eliminar foto anterior si existe
            if ($player->photo) {
                $oldPath = str_replace('/storage', 'public', $player->photo);
                if (Storage::exists($oldPath)) {
                    Storage::delete($oldPath);
                }
            }

            $path = $request->file('photo')->store('public/players');
            $validated['photo'] = Storage::url($path);
        }

        $player->update($validated);

        return redirect()->route('players.index')->with('success', 'Jugador actualizado correctamente.');
    }

    public function destroy(Player $player)
    {
        if ($player->photo) {
            $oldPath = str_replace('/storage', 'public', $player->photo);
            if (Storage::exists($oldPath)) {
                Storage::delete($oldPath);
            }
        }

        $player->delete();

        return redirect()->route('players.index')->with('success', 'Jugador eliminado correctamente.');
    }
}
