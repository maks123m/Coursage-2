@extends('layouts.app')

@section('title', 'SoundCrafted — Доступ запрещён')

@push('styles')
    @vite('resources/css/mistake.css')
@endpush
@section('content')
<div class="error-wrapper">
    <div class="error-block">
        <h1 class="error-title">403</h1>
        <p class="error-text">Доступ запрещён</p>
        <div class="error-desc">
           У вас нет прав для просмотра этой страницы
        </div>
        <a href="{{ route('home') }}" class="error-btn">Вернуться на главную</a>
    </div>
</div>
@endsection

