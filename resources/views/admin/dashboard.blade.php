@extends('admin.layouts.app')
@section('title', 'لوحة التحكم')
@section('page_title', 'لوحة التحكم')

@section('content')
    <div class="row">
        <div class="col-lg-4 col-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['services'] }}</h3>
                    <p>الخدمات</p>
                </div>
                <div class="icon"><i class="fas fa-cogs"></i></div>
                <a href="#" class="small-box-footer">إدارة <i class="fas fa-arrow-circle-left"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['news'] }}</h3>
                    <p>الأخبار والاعلانات</p>
                </div>
                <div class="icon"><i class="fas fa-newspaper"></i></div>
                <a href="#" class="small-box-footer">إدارة <i class="fas fa-arrow-circle-left"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['messages'] }}</h3>
                    <p>رسائل التواصل</p>
                </div>
                <div class="icon"><i class="fas fa-envelope"></i></div>
                <a href="{{ route('admin.contact_messages.index') }}" class="small-box-footer">
                    عرض <i class="fas fa-arrow-circle-left"></i>
                </a>
            </div>
        </div>

    </div>
    <div class="row">


        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">آخر 5 أخبار</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($latestNews as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $item->title }}</span>
                                <a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('admin.news.edit', $item) }}">تعديل</a>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">لا يوجد أخبار</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">آخر 5 رسائل تواصل</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($latestMessages as $msg)
                            <li class="list-group-item">
                                <div class="fw-bold">{{ $msg->name }} <span
                                        class="text-muted">({{ $msg->email }})</span></div>
                                <div class="text-muted" style="white-space: normal">
                                    {{ \Illuminate\Support\Str::limit($msg->message, 120) }}</div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">لا يوجد رسائل</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>

    @endsection
