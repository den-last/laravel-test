@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="_container">

        <h1>Добавить новый тег</h1>
        <div class="app-wrap">
            @if (session('success'))
                <div class="alert alert-success">
                    <h4>{{ session('success') }}</h4>
                </div>
            @else
                <h4>{{ session('error') }}</h4>
            @endif
            <div class="all-tags _flex">
                @foreach ($tags as $tag)
                    <div class="tag">{{ $tag->tag_name }}</div>
                @endforeach
            </div>
            <div class="workspace">
                
                    <form action="{{ route('tags.store') }}" method="POST" class="_flex-col form">
                        @csrf
                        <div>
                            <label>Название</label>
                            <input type="text" name="tag_name" value="{{ old('tag_name') }}">
                            @error('tag_name')
                                <div>{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="watch">Создать</button>
                    </form>
                
            </div>
        </div>
    </div>
@endsection
