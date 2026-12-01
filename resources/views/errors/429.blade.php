@extends('layouts.app')

@section('title', 'SoundCrafted — Слишком много попыток')

@push('styles')
    @vite('resources/css/mistake.css')
@endpush

@section('content')
<div class="error-wrapper">
    <div class="error-block">
        <h1 class="error-title">429</h1>
        <p class="error-text">Слишком много попыток</p>
        <div class="error-desc">
            Вы отправили слишком много запросов. Подождите минуту и попробуйте снова.
        </div>
        <a href="{{ route('login') }}" class="error-btn">Назад к входу</a>
    </div>
</div>
@endsection
