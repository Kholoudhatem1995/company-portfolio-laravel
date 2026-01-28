@extends('admin.layouts.app')
@section('title','من نحن')
@section('page_title','من نحن')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.about.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $about->title) }}">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mt-3">
                <label>المحتوى</label>
                <textarea name="content" rows="8" class="form-control">{{ old('content', $about->content) }}</textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-success mt-3">حفظ التعديلات</button>
        </form>
    </div>
</div>

@endsection
