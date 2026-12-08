@extends('layouts.app')
@section('title', 'SoundCrafted — Виды инструментов')
@push('styles')
    @vite('resources/css/typesTools.css')
@endpush
@push('scripts')
    @vite('resources/js/types-tools.js')
@endpush
@section('content')
<div class="wrapper">
    <section class="instrument-types">
        <h2>Виды музыкальных инструментов</h2>
        <div class="slider">
            <button class="arrow-btn left">
                <img src="{{ asset('img/strelka1.png') }}" alt="Влево">
            </button>
            <div class="cards-row">
                <a href="{{ route('catalog', ['category' => 1]) }}" class="type-card small text-small">
                    <img src="{{ asset('img/instruments/piano.png') }}" alt="Электронные">
                    <span>Электронные</span>
                </a>

                <a href="{{ route('catalog', ['category' => 2]) }}" class="type-card medium text-medium">
                    <img src="{{ asset('img/instruments/baraban.jpg') }}" alt="Ударные">
                    <span>Ударные</span>
                </a>

                <a href="{{ route('catalog', ['category' => 3]) }}" class="type-card big text-big">
                    <img src="{{ asset('img/instruments/violinchel.jpg') }}" alt="Струнные">
                    <span>Струнные</span>
                </a>

                <a href="{{ route('catalog', ['category' => 4]) }}" class="type-card medium text-medium">
                    <img src="{{ asset('img/instruments/dudka.jpg') }}" alt="Духовые">
                    <span>Духовые</span>
                </a>

                <a href="{{ route('catalog', ['category' => 5]) }}" class="type-card small text-small">
                    <img src="{{ asset('img/instruments/akkordeon.jpg') }}" alt="Язычковые">
                    <span>Язычковые</span>
                </a>
            </div>
            <button class="arrow-btn right">
                <img src="{{ asset('img/strelka2.png') }}" alt="Вправо">
            </button>
        </div>
    </section>
</div>
@endsection