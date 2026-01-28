@extends('admin.layouts.app')
@section('title','رسائل التواصل')
@section('page_title','رسائل التواصل')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
            <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الإيميل</th>
                <th>الجوال</th>
                <th>الرسالة</th>
                <th>التاريخ</th>
                <th>إجراء</th>
            </tr>
            </thead>
            <tbody>
            @forelse($messages as $msg)
                <tr>
                    <td>{{ $messages->firstItem() + $loop->index }}</td>
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->phone ?? '—' }}</td>
                    <td style="max-width: 420px; white-space: normal;">
                        {{ $msg->message }}
                    </td>
                    <td>{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.contact_messages.destroy', $msg) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('حذف الرسالة؟')">
                                حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">لا توجد رسائل</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $messages->links() }}
        </div>
    </div>
</div>

@endsection
