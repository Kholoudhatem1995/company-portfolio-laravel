@extends('admin.layouts.app')
@section('title','الأخبار والإعلانات')
@section('page_title','الأخبار والإعلانات')

@section('content')

<a href="{{ route('admin.news.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> إضافة خبر
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
            <thead>
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>العنوان</th>
                <th>التاريخ</th>
                <th>Slug</th>
                <th>الإجراءات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($news as $item)
                <tr>
                    <td>{{ $news->firstItem() + $loop->index }}</td>
                    <td style="width:120px">
                        @if($item->image)
                            <img src="{{ asset('storage/'.$item->image) }}" style="width:80px;height:50px;object-fit:cover" class="rounded">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->published_at }}</td>
                    <td>{{ $item->slug }}</td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="{{ route('admin.news.edit',$item) }}">تعديل</a>

                        <form action="{{ route('admin.news.destroy',$item) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('حذف الخبر؟')" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">لا توجد أخبار</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $news->links() }}
        </div>
    </div>
</div>

@endsection
