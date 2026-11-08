@extends('layouts.admin')
@section('title', 'افزودن دسته‌بندی')
@section('content')
<h2 class="mb-4">افزودن دسته‌بندی جدید</h2>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">نام دسته‌بندی *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">توضیحات</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                <label class="form-check-label" for="is_active">فعال باشد</label>
            </div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">انصراف</a>
        </form>
    </div>
</div>
@endsection 