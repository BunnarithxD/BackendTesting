<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display all notes for the logged-in user
     */
    public function index()
    {
        return Auth::user()->notes;
    }

    /**
     * Store a new note
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        return Auth::user()->notes()->create($data);
    }

    /**
     * Show a specific note (only if it belongs to the user)
     */
    public function show(Note $note)
    {
        $this->authorize('view', $note);
        return $note;
    }

    /**
     * Update a specific note
     */
    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $note->update($data);

        return response()->json([
            'message' => 'Note updated successfully',
            'note' => $note
        ]);
    }

    /**
     * Delete a note
     */
    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $note->delete();

        return response()->json(['message' => 'Note deleted successfully']);
    }
}
