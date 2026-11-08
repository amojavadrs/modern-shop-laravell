@extends('layouts.admin')
@section('title', 'مدیریت کاربران')

@section('content')
<h2 class="mb-4 fw-bold"><i class="bi bi-people me-2"></i>مدیریت کاربران</h2>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="row g-3">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" placeholder="جستجو با نام، ایمیل یا موبایل..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">جستجو</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>نام</th>
                        <th>ایمیل</th>
                        <th>موبایل</th>
                        <th>نقش</th>
                        <th>عضویت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ \App\Helpers\UserHelper::avatar($user, 40) }}" 
                                         alt="{{ $user->name }}"
                                         class="rounded-circle"
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                    <span class="fw-bold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->phone)
                                    <a href="tel:{{ $user->phone }}" class="text-decoration-none">
                                        <i class="bi bi-telephone me-1"></i>{{ $user->phone }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger">مدیر</span>
                                @else
                                    <span class="badge bg-primary">کاربر</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ verta($user->created_at)->format('Y/m/d') }}</small>
                            </td>
                            <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="ویرایش">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            {{-- ✅ اگر کاربر مدیر اصلی (id=1) یا خود شخص لاگین‌شده بود، دکمه حذف نمایش داده نشود --}}
                            @if($user->id !== 1 && $user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا از حذف این کاربر مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-secondary ms-1" title="این کاربر قابل حذف نیست">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                            @endif
                        </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">کاربری یافت نشد</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($users->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection