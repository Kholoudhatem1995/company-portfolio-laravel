@extends('layouts.app')
@section('title','الأخبار')

@section('content')
<section class="page-section mt-5 pt-5">
    <div class="container">
        <h2 class="text-center text-uppercase text-secondary mb-4">كل الأخبار</h2>

        <div class="row">
            @foreach($news as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>{{ $item->title }}</h5>
                            <p class="text-muted small">{{ $item->published_at }}</p>
                            <p>{{ $item->summary }}</p>
                            <a href="{{ route('news.show', $item->slug) }}" class="btn btn-primary">التفاصيل</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $news->links() }}</div>
    </div>
</section>
@endsection
