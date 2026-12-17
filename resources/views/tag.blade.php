@extends('layouts.app')

@section('title', 'Тег: ' . $tag->tag_name)
{{-- @section('title', 'Тег:'{{ $tag->tag_name }}) --}}
@section('content')

    <div class="_container">
        <h1>Тег: {{ $tag->tag_name }}</h1>
        
        <div class="button-wrap _flex">
                        <a href="{{ route('tag.edit', $tag->id) }}" class="button change">Изменить тег</a>
                        
                        
                        
                        
                         
                        <form action="{{ route('tag.destroy', $tag->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить этот тег?');">
                            @csrf
                            @method('DELETE')
                        
                            <button type="submit" class="button delete">Удалить тег {{ $tag->tag_name }}</button>
                        </form>
                    </div>
        <div class="app-wrap _flex">
            <div class="notes ">

                @forelse ($tag->notes as $note)
                    <div class="note">
                        <div class="note-txt">{{ $note->content }}</div>
                        <div class="note-tags _flex">
                            {{-- @foreach ($note_tags as $note_tag)
                                @if ($note_tag->note_id == $note->id)
                                    <div class="tag">{{ $tags[$note_tag->tag_id]->tag_name }}</div>
                                @endif
                            @endforeach --}}
                            {{-- @foreach ($note->tags as $tag)
                                <div class="tag">{{ $tag->tag_name }}</div>
                            @endforeach --}}
                        </div>
                        <a href="{{ route('note.show', $note->id) }}" class="button watch">Открыть</a>
                    </div>
                    @empty

                    <p>С этим тегом пока нет заметок.</p>
        
                @endforelse

            </div>
        </div>
    </div>
@endsection
