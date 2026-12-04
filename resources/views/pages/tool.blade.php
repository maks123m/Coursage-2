@extends('layouts.app')

@section('title', $instrument->Name ?? 'Инструмент')

@push('styles')
    @vite('resources/css/tool.css')
@endpush
@push('scripts')
    @vite('resources/js/audio-player.js')
@endpush


@section('content')
<div class="back">
    <a href="{{ route('catalog') }}" class="back-btn">Вернуться</a>
</div>

<div class="wrapper">
    <div class="instrument-page">
        <h2 class="instrument-title">{{ $instrument->Name ?? 'Инструмент' }}</h2>
        <div class="instrument-header">
            <div class="category left">
                {{ $instrument->Name }}
            </div>
            <img class="instrument-image" src="{{ asset('img/' . ($instrument->photo->Photo ?? 'GUITAR.png')) }}" alt="{{ $instrument->Name }}">
            <div class="category right">
                Категория: {{ $instrument->category->Category ?? 'Не указана' }}
            </div>
        </div>


        @if($instrument->Description)
            <p style="color: #F6F6F6; text-align: center; max-width: 650px; margin: 20px auto 0; font-size: 18px; line-height: 1.5;">
                {{ $instrument->Description }}
            </p>
        @endif

        <div class="audio-section">
            @if($instrument->sound || $instrument->sound2)
                <div class="audio-players-row">
                    @if($instrument->sound)
                        <div class="custom-audio-player" data-src="{{ asset($instrument->sound->Sound) }}">
                            <button type="button" class="audio-play-btn" aria-label="Воспроизвести звук 1">
                                <img src="{{ asset('img/Nota.png') }}" alt="Play">
                            </button>
                            <div class="audio-waveform"></div>
                        </div>
                    @endif

                    @if($instrument->sound2)
                        <div class="custom-audio-player" data-src="{{ asset($instrument->sound2->Sound) }}">
                            <button type="button" class="audio-play-btn" aria-label="Воспроизвести звук 2">
                                <img src="{{ asset('img/Nota.png') }}" alt="Play">
                            </button>
                            <div class="audio-waveform"></div>
                        </div>
                    @endif
                </div>
            @else
                <p style="color: #F6F6F6; text-align: center;">Аудио для этого инструмента пока нет.</p>
            @endif
        </div>



        @if($similarInstruments->isNotEmpty())
            <div>
                <h3 class="section-title">Похожие инструменты</h3>
                <section class="tools-grid">
                    @foreach($similarInstruments as $similar)
                        @php
                            $isFavorite = in_array($similar->Instrument_ID, $favoriteInstrumentIds);
                        @endphp
                        <div class="tool-card">
                            <a href="{{ route('tool', $similar->Instrument_ID) }}">
                                <img src="{{ asset('img/' . ($similar->photo->Photo ?? 'GUITAR.png')) }}" alt="{{ $similar->Name }}">
                            </a>
                            <div class="tool-info">
                                <a href="{{ route('tool', $similar->Instrument_ID) }}" style="text-decoration: none; color: inherit;">
                                    <span>{{ $similar->Name }}</span>
                                </a>
                                <button type="button"
                                        class="heart-btn"
                                        data-id="{{ $similar->Instrument_ID }}"
                                        data-type="instrument">
                                    <img class="heart"
                                         src="{{ asset($isFavorite ? 'img/heart_filled.png' : 'img/heart.png') }}"
                                         alt="В избранное">
                                </button>
                            </div>
                        </div>
                    @endforeach
                </section>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/favorites.js')
@endpush
