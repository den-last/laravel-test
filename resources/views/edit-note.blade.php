@extends('layouts.app')

@section('title', 'Изменить запись')

@section('content')
    <div class="_container">

        <h1>Изменить запись #{{ $note->id }}</h1>
        <div class="app-wrap _flex-col">
            @if (session('success'))
                <div class="alert alert-success">
                    <h4>{{ session('success') }}</h4>
                </div>
            @endif
            <div class="workspace">

                <form action="{{ route('note.update', $note->id) }}" method="POST" class="_flex-col form">
                    @csrf
                    @method('PUT')
                    <div>
                        <label>Содержание</label>
                        <textarea name="content">{{ old('content', $note->content) }}</textarea>
                        @error('content')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Теги</label>

                        @foreach ($tags as $tag)
                            <label class="_flex-x">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    {{ $note->tags->contains('id', $tag->id) ? 'checked' : '' }}>
                                {{ $tag->tag_name }}
                            </label>
                        @endforeach

                        @error('tags')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Источник</label>
                        <input type="text" name="source" value="{{ old('source', $note->source) }}">
                        @error('source')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Книга</label>
                        <input type="text" name="book" value="{{ old('book', $note->book) }}">
                        @error('book')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Глава</label>
                        <input type="text" name="chapter" value="{{ old('chapter', $note->chapter) }}">
                        @error('chapter')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Стих</label>
                        <input type="text" name="verse" value="{{ old('verse', $note->verse) }}">
                        @error('verse')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>


                    <button type="submit" class="change">Изменить</button>
                </form>

            </div>
        </div>
    </div>
@endsection
