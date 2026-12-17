@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')

    <div class="_container">
        <h1>Все записи</h1>
        <div class="all-tags _flex">
            @foreach ($tags as $tag)
                <a href="{{ route('tag.show', $tag->id) }}" class="tag">
                    {{ $tag->tag_name }}
                </a>
            @endforeach
        </div>
        <div class="app-wrap _flex">
            <div class="notes ">

                @forelse($notes as $note)
                    <div class="note">
                        <div class="note-txt">{{ $note->content }}</div>
                        <div class="note-tags _flex">
                            {{-- @foreach ($note_tags as $note_tag)
                                @if ($note_tag->note_id == $note->id)
                                    <div class="tag">{{ $tags[$note_tag->tag_id]->tag_name }}</div>
                                @endif
                            @endforeach --}}
                            @foreach ($note->tags as $tag)
                                <div class="tag">{{ $tag->tag_name }}</div>
                            @endforeach
                        </div>
                        <a href="{{ route('note.show', $note->id) }}" class="button watch">Открыть</a>
                    </div>
                    @empty

                    <p>У вас пока нет записей.</p>
        
                @endforelse

            </div>
        </div>
    </div>
@endsection
