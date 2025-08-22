@extends('layout')

@section('main')
<section class="best-films">
    <div class="title-label">
        <div class="content">best films</div>
    </div>
    <ul class="movie-list">
        {{-- @foreach ($movies->take(6) as $movie)
        <li>
            <div class="movie-top">
                <div class="movie-index">{{ $movie->id }}</div>
                <div class="movie-title">{{ $movie->title }}</div>
            </div>
            <div class="movie-center">
                <img src="{{ $movie->image_path }}" alt="">
            </div>
            <div class="movie-bottom">
                <div class="movie-price">₩{{ number_format($movie->price) }}</div>
                <div class="flex-group">
                    <div class="movie-add"><img src="img/icon/plus.svg" alt=""></div>
                    <div class="movie-detail"><img src="img/icon/detail.svg" alt=""></div>
                </div>
            </div>
        </li>
        @endforeach --}}
    </ul>
</section>
<div class="separate-void">
    <div class="content"></div>
</div>
<section>
    <div class="event-list">
        <div class="event">
            <div class="content">
                <div class="event-title">title</div>
                <div class="event-body">body</div>
            </div>
            <div class="event-button"><img src="{{ asset('img/icon/detail.svg') }}" alt=""></div>
        </div>
        <div class="event">
            <div class="content">
                <div class="event-title">title</div>
                <div class="event-body">body</div>
            </div>
            <div class="event-button"><img src="{{ asset('img/icon/detail.svg') }}" alt=""></div>
        </div>
    </div>
    <div class="event-list">
        <div class="event">
            <div class="content">
                <div class="event-title">title</div>
                <div class="event-body">body</div>
            </div>
            <div class="event-button"><img src="{{ asset('img/icon/detail.svg') }}" alt=""></div>
        </div>
        <div class="event">
            <div class="content">
                <div class="event-title">title</div>
                <div class="event-body">body</div>
            </div>
            <div class="event-button"><img src="{{ asset('img/icon/detail.svg') }}" alt=""></div>
        </div>
    </div>
</section>
<div class="separate-void">
    <div class="content"></div>
</div>
<section class="new-films">
    <div class="title-label">
        <div class="content">new films</div>
    </div>
    <ul class="movie-list">
        {{-- @foreach ($movies->take(6) as $movie)
        <li>
            <div class="movie-top">
                <div class="movie-index">{{ $movie->id }}</div>
                <div class="movie-title">{{ $movie->title }}</div>
            </div>
            <div class="movie-center">
                <img src="{{ $movie->image_path }}" alt="">
            </div>
            <div class="movie-bottom">
                <div class="movie-price">₩{{ number_format($movie->price) }}</div>
                <div class="flex-group">
                    <div class="movie-add"><img src="img/icon/plus.svg" alt=""></div>
                    <div class="movie-detail"><img src="img/icon/detail.svg" alt=""></div>
                </div>
            </div>
        </li>
        @endforeach --}}
    </ul>
</section>
@endsection