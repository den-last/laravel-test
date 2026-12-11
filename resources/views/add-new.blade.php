@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="_container">

        <h1>Добавить новую запись</h1>
        <div class="app-wrap _flex-col">
            @if (session('success'))
                <div class="alert alert-success">
                    <h4>{{ session('success') }}</h4>
                </div>
            @endif
            <div class="workspace">

                <form action="{{ route('notes.store') }}" method="POST" class="_flex-col form">
                    @csrf
                    <div>
                        <label>Содержание</label>
                        <textarea name="content">{{ old('content') }}</textarea>
                        @error('content')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Теги</label>

                        {{-- <select name="tags[]" multiple>
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }}>
                                    {{ $tag->tag_name }}
                                </option>
                            @endforeach
                        </select> --}}
                        @foreach ($tags as $tag)
                            <label class="_flex-x">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"  {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                {{ $tag->tag_name }}
                            </label>
                        @endforeach

                        @error('tags')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Источник</label>
                        <input type="text" name="source" value="{{ old('source') }}">
                        @error('source')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Книга</label>
                        <input type="text" name="book" value="{{ old('book') }}">
                        @error('book')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Глава</label>
                        <input type="text" name="chapter" value="{{ old('chapter') }}">
                        @error('chapter')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label>Стих</label>
                        <input type="text" name="verse" value="{{ old('verse') }}">
                        @error('verse')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>


                    <button type="submit" class="watch">Создать</button>
                </form>

            </div>
        </div>
    </div>
@endsection
