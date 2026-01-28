@extends('admin.layouts.app')
@section('title','تعديل خدمة')
@section('page_title','تعديل خدمة')

@section('content')

<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('services.update',$service) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>عنوان الخدمة</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title',$service->title) }}">
            </div>

            <div class="form-group">
                <label>الوصف</label>
                <textarea name="description"
                          class="form-control">{{ old('description',$service->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>الأيقونة</label>
                <input type="text" name="icon" class="form-control"
                       value="{{ old('icon',$service->icon) }}">
            </div>

            <button class="btn btn-success mt-3">تحديث</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary mt-3">رجوع</a>
        </form>

    </div>
</div>

@endsection
