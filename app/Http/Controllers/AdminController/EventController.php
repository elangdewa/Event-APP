<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Events;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = Events::with('penyelenggara')->latest()->paginate(10);
        return view('admin.events', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
        ]);

        $validated['penyelenggara_id'] = Auth::id();

        Events::create($validated);

        return redirect()->route('admin.events')->with('success', 'Event created successfully');
    }

    public function edit(Events $event)
    {
        return response()->json($event);
    }

    public function update(Request $request, Events $event)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events')->with('success', 'Event updated successfully');
    }

    public function destroy(Events $event)
    {
        $event->delete();
        return redirect()->route('admin.events')->with('success', 'Event deleted successfully');
    }
}
