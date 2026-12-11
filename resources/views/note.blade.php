@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="_container">

        <h1>Запись #{{ $note->id }}</h1>
        <div class="app-wrap _flex">

            <div class="workspace">
                <div class="single-note _flex-col">
                    <div class="single-note--txt">{{ $note->content }}</div>
                    <p class="single-note--source"><span class="title">Источник: </span>{{ $note->source }}</p>
                    {{-- <p class="single-note--link">Ссылка: 4444</p> --}}
                    <div class="single-note--tags _flex">
                        @foreach ($note->tags as $tag)
                            <div class="tag">{{ $tag->tag_name }}</div>
                        @endforeach
                        
                    </div>
                    <div class="single-note--book"><span class="title">Книга: </span>{{ $note->book }}</div>
                    <div class="single-note--chapter"><span class="title">Глава: </span>{{ $note->chapter }}</div>
                    <div class="single-note--verses"><span class="title">Стихи: </span>{{ $note->verse }}</div>
                    <p class="single-note--created"><span class="title">Дата создания: </span>{{ $note->created_at }}</p>
                    <div class="button-wrap _flex">
                        <a href="{{ route('note.edit', $note->id) }}" class="button change">Изменить</a>
                        
                        <form action="{{ route('note.destroy', $note->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить эту заметку?');">
                            @csrf
                            @method('DELETE')
                        
                            <button type="submit" class="button delete">Удалить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
