@extends('admin.layouts.app')
@section('title','تعديل خبر')
@section('page_title','تعديل خبر')

@section('content')

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.update',$news) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>ملخص (اختياري)</label>
                <textarea name="summary" class="form-control" maxlength="500">{{ old('summary', $news->summary) }}</textarea>
                @error('summary') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>المحتوى</label>
                <textarea name="content" rows="8" class="form-control">{{ old('content', $news->content) }}</textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>تاريخ النشر</label>
                <input type="date" name="published_at" class="form-control" value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}">
                @error('published_at') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>صورة (اختياري)</label>
                <input type="file" name="image" class="form-control">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror

                @if($news->image)
                    <div class="mt-3">
                        <img src="{{ asset('storage/'.$news->image) }}" style="width:140px;height:90px;object-fit:cover" class="rounded">
                    </div>
                @endif
            </div>

            <button class="btn btn-success mt-4">تحديث</button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary mt-4">رجوع</a>
        </form>
    </div>
</div>

@endsection
