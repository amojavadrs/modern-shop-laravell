@extends('layouts.app')

@section('title', 'گفتگو با ' . $user->name)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                        <div>
                            <h5 class="mb-1 fw-bold">{{ $user->name }}</h5>
                            <small class="text-muted d-block">{{ $user->email }}</small>
                            <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i>{{ $user->phone ?? 'ثبت نشده' }}</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary btn-sm">بازگشت</a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body overflow-auto" style="height: 400px; background: #f8f9fa;">
                    @forelse($messages as $m)
                        <div class="d-flex mb-2 {{ $m->sender_type === 'user' ? 'justify-content-start' : 'justify-content-end' }}">
                            <div class="p-2 rounded-3 shadow-sm" style="max-width: 75%; background: {{ $m->sender_type === 'user' ? '#fff' : '#0d6efd' }}; color: {{ $m->sender_type === 'user' ? '#333' : '#fff' }};">
                                <div>{{ $m->message }}</div>
                                <small class="d-block mt-1" style="font-size: 0.65rem;">{{ $m->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">پیامی وجود ندارد.</p>
                    @endforelse
                </div>
                <div class="card-footer bg-white">
                    <form action="{{ route('admin.support.reply', $user->id) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="message" class="form-control" placeholder="پاسخ خود را بنویسید..." required maxlength="1000">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>ارسال</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection