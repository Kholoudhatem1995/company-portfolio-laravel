@extends('layouts.app')
@section('title', $news->title)

@section('content')
<section class="page-section mt-5 pt-5">
    <div class="container">
        <h2 class="text-uppercase text-secondary">{{ $news->title }}</h2>
        <p class="text-muted">{{ $news->published_at }}</p>

        @if($news->image)
            <img class="img-fluid rounded mb-4" src="{{ asset('storage/'.$news->image) }}" alt="{{ $news->title }}">
        @endif

        <div class="lead">{!! nl2br(e($news->content)) !!}</div>

        <a class="btn btn-secondary mt-4" href="{{ route('news.index') }}">رجوع</a>
    </div>
</section>
@endsection
