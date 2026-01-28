@extends('admin.layouts.app')
@section('title','إضافة خبر')
@section('page_title','إضافة خبر')

@section('content')

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>ملخص (اختياري)</label>
                <textarea name="summary" class="form-control" maxlength="500">{{ old('summary') }}</textarea>
                @error('summary') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>المحتوى</label>
                <textarea name="content" rows="8" class="form-control">{{ old('content') }}</textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>تاريخ النشر (اختياري)</label>
                <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}">
                @error('published_at') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>صورة (اختياري)</label>
                <input type="file" name="image" class="form-control">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-success mt-4">حفظ</button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary mt-4">رجوع</a>
        </form>
    </div>
</div>

@endsection
