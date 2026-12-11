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
}
