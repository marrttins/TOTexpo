<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConferenceSession;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        $sessions = ConferenceSession::orderBy('sort_order')->get();
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        return view('admin.sessions.form', ['session' => new ConferenceSession()]);
    }

    public function store(Request $request)
    {
        ConferenceSession::create($this->validated($request));
        return redirect()->route('admin.sessions.index')->with('success', 'Agenda session added.');
    }

    public function edit(ConferenceSession $session)
    {
        return view('admin.sessions.form', compact('session'));
    }

    public function update(Request $request, ConferenceSession $session)
    {
        $session->update($this->validated($request));
        return redirect()->route('admin.sessions.index')->with('success', 'Agenda session updated.');
    }

    public function destroy(ConferenceSession $session)
    {
        $session->delete();
        return redirect()->route('admin.sessions.index')->with('success', 'Agenda session deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'track' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'string', 'max:40'],
            'end_time' => ['required', 'string', 'max:40'],
            'speaker_name' => ['nullable', 'string', 'max:255'],
            'speaker_role' => ['nullable', 'string', 'max:255'],
            'stage' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
