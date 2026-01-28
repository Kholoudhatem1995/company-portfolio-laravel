@extends('admin.layouts.app')
@section('title','الخدمات')
@section('page_title','الخدمات')

@section('content')

<a href="{{ route('admin.services.create')}}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> إضافة خدمة
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered text-center">
            <thead>
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>الأيقونة</th>
                <th>الإجراءات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($services as $service)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $service->title }}</td>
                    <td><i class="{{ $service->icon }}"></i></td>
                    <td>
                        <a href="{{ route('admin.services.edit',$service) }}" class="btn btn-sm btn-warning">تعديل</a>

                        <form action="{{ route('admin.services.destroy',$service) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('حذف الخدمة؟')"
                                    class="btn btn-sm btn-danger">
                                حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">لا توجد خدمات</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
