@extends('layouts.app')

@section('title', 'Изменить тег')

@section('content')
    <div class="_container">

        <h1>Изменить тег "{{ $tag->tag_name }}"</h1>
        <div class="app-wrap _flex-col">
            @if (session('success'))
                <div class="alert alert-success">
                    <h4>{{ session('success') }}</h4>
                </div>
            @endif


            <div class="workspace">

                <form action="{{ route('tag.update', $tag->id) }}" method="POST" class="_flex-col form">
                    @csrf
                    <div>
                        <label>Название</label>
                        <input type="text" name="tag_name" value="{{ old('tag_name',$tag->tag_name) }}">
                        @error('tag_name')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="change">Изменить</button>
                </form>

            </div>

        </div>
    </div>
@endsection
