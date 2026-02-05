<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // 1. TAMPILKAN DAFTAR EVENT
    public function index()
    {
        $events = Event::with('place')->latest()->get();
        return view('admin.events.index', compact('events'));
    }

    // 2. FORM TAMBAH EVENT
    public function create()
    {
        $places = Place::all();
        return view('admin.events.create', compact('places'));
    }

    // 3. PROSES SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'place_id'    => 'required|exists:places,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan!');
    }

    // 4. FORM EDIT EVENT
    public function edit(Event $event)
    {
        $places = Place::all();
        return view('admin.events.edit', compact('event', 'places'));
    }

    // 5. PROSES UPDATE DATA
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'place_id'    => 'required|exists:places,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui!');
    }

    // 6. HAPUS EVENT
    public function destroy(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
}