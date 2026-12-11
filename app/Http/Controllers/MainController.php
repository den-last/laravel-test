<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Note;
use App\Models\Tag;

class MainController extends Controller
{
    public function index()
    {
        // $notes = DB::table('notes')->get();
        // $tags = DB::table('tags')->get()->keyBy('id');
        // $note_tags = DB::table('note_tag')->get();

        // return view('main', compact('notes', 'tags', 'note_tags'));
        $notes = Note::with('tags')->get();
        $tags = Tag::get();
        return view('main', compact('notes', 'tags'));
    }
    // public function show($id)
    // {
    //     $note = DB::table('notes')->find($id);
    //     // $note_tags = DB::table('note_tag')
    //     //     ->where('note_id', $id)
    //     //     ->get();

    //     // $tags = DB::table('tags')
    //     //     ->whereIn('id', $note_tags->pluck('tag_id'))
    //     //     ->get();
    //     $tags = DB::table('tags')
    //     ->join('note_tag', 'tags.id', '=', 'note_tag.tag_id')
    //     ->where('note_tag.note_id', $id)
    //     ->select('tags.*')
    //     ->get();

    //     return view('note', compact('note', 'tags'));
    // }
    public function show($id)
    {
        $note = Note::with('tags')->findOrFail($id);

        return view('note', compact('note'));
    }
    public function edit($id)
    {
        $note = Note::with('tags')->findOrFail($id);
        $tags = Tag::all();

        return view('edit-note', compact('note', 'tags'));
    }
    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|string',
            'source' => 'nullable|string',
            'book' => 'nullable|string',
            'chapter' => 'nullable|string',
            'verse' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $note->update([
            'content' => $validated['content'],
            'source' => $validated['source'] ?? null,
            'book' => $validated['book'] ?? null,
            'chapter' => $validated['chapter'] ?? null,
            'verse' => $validated['verse'] ?? null,
        ]);

        $note->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('note.show', $note->id);
    }
    public function destroy($id)
    {
        $note = Note::findOrFail($id);

        $note->tags()->detach();

        $note->delete();

        return redirect()->route('notes.index');
    }
}
