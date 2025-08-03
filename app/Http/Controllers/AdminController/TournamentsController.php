<?php


namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentsController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::all();
        return view('Admin.tournaments', compact('tournaments'));
    }

    public function create()
    {
        return view('Admin.tournaments');
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|integer',
            'nama_turnamen' => 'required|string|max:255',
            'game' => 'required|string|max:255',
            'tipe' => 'required|string|max:255',
            'peraturan' => 'nullable|string',
        ]);

        Tournament::create($request->all());
        return redirect()->route('admin.tournaments')->with('success', 'Tournament created successfully.');
    }

    public function edit(Tournament $tournament)
    {
        return view('Admin.tournaments', compact('tournament'));
    }

    public function update(Request $request, Tournament $tournament)
    {
        $request->validate([
            'event_id' => 'required|integer',
            'nama_turnamen' => 'required|string|max:255',
            'game' => 'required|string|max:255',
            'tipe' => 'required|string|max:255',
            'peraturan' => 'nullable|string',
        ]);

        $tournament->update($request->all());
        return redirect()->route('admin.tournaments')->with('success', 'Tournament updated successfully.');
    }

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();
        return redirect()->route('admin.tournaments')->with('success', 'Tournament deleted successfully.');
    }
}
