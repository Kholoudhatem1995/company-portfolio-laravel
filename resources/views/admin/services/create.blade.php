@extends('admin.layouts.app')
@section('title','إضافة خدمة')
@section('page_title','إضافة خدمة')

@section('content')

<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('services.store') }}">
            @csrf

            <div class="form-group">
                <label>عنوان الخدمة</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            </div>

            <div class="form-group">
                <label>الوصف</label>
                <textarea name="description" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>الأيقونة (FontAwesome)</label>
                <input type="text" name="icon" class="form-control"
                       placeholder="fa-solid fa-code">
            </div>

            <button class="btn btn-success mt-3">حفظ</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary mt-3">رجوع</a>
        </form>

    </div>
</div>

@endsection
