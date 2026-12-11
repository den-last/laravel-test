<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
</head>

<body class="flex-col">
    <header class="header">
        <div class="_container _flex-x">
            <a href="{{ route('notes.index') }}" class="logo">Notes</a>
            <div class="menu _flex-x">
                <a href="{{ route('notes.create') }}" class="menu-item">Добавить новую запись</a>
                <a href="{{ route('tags.create') }}" class="menu-item">Добавить новый тег</a>
            </div>
        </div>
    </header>
    <main>
