<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Game::latest()->paginate(10);
        return view('admin.games.index', compact('games'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.games.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|string',
            'status_color' => 'nullable|string',
            'mode' => 'required|string',
            'reward' => 'required|string',
            'game_file' => 'nullable|file|mimes:zip,rar,html,xm|max:51200', // Max 50MB
        ]);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('games', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        if ($request->hasFile('game_file')) {
            // Save to public disk under game_files
            // Note: User requested it to be in public folder. Storage::disk('public') links to public/storage.
            // If we want it directly in public/, we use move(). But using storage link is cleaner.
            // Requirement: "tersimpan di file public laravel ... menuju sesuai folder game"
            // We'll store it in storage/app/public/game_files and assumes storage link exists.

            $file = $request->file('game_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('game_files', $fileName, 'public');
            $validated['game_path'] = 'storage/' . $path;
        }

        Game::create($validated);

        return redirect()->route('admin.games.index')->with('success', 'Game created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|string',
            'status_color' => 'nullable|string',
            'mode' => 'required|string',
            'reward' => 'required|string',
            'game_file' => 'nullable|file|mimes:zip,rar,html,xm|max:51200',
        ]);

        if ($request->hasFile('thumbnail')) {
            // Delete old image
            if ($game->thumbnail) {
                $oldPath = str_replace('storage/', '', $game->thumbnail);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('thumbnail')->store('games', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        if ($request->hasFile('game_file')) {
            // Delete old file
            if ($game->game_path) {
                $oldPath = str_replace('storage/', '', $game->game_path);
                Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('game_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('game_files', $fileName, 'public');
            $validated['game_path'] = 'storage/' . $path;
        }

        $game->update($validated);

        return redirect()->route('admin.games.index')->with('success', 'Game updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        if ($game->thumbnail) {
            $oldPath = str_replace('storage/', '', $game->thumbnail);
            Storage::disk('public')->delete($oldPath);
        }
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game deleted successfully.');
    }
}
