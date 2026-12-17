<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;


class TagController extends Controller
{
    public function index()
    {
        $tags = DB::table('tags')->get()->keyBy('id');
        return view('add-new-tag', compact('tags'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tag_name' => 'nullable|string|max:255'
        ]);

        Tag::create($validated);

        return redirect()->route('tags.create')
            ->with('success', 'Тег успешно создан!');
    }
    public function show($id)
    {
        $tag = Tag::with('notes')->findOrFail($id);

        return view('tag', compact('tag'));
    }
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        // $tags = Tag::all();

        return view('edit-tag', compact('tag'));
    }
    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $validated = $request->validate([
            'tag_name' => 'nullable|string|max:255'
        ]);

        $tag->update([
            'tag_name' => $validated['tag_name'],
        ]);

        // $tag->update($validated);

        return redirect()->route('tag.show', $tag->id);
    }
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);

        // $note->tags()->detach();
        $tag->notes()->detach();

        $tag->delete();

        return redirect()->route('notes.index');
    }
}
