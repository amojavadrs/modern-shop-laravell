@extends('layouts.admin')
@section('title', 'ویرایش دسته‌بندی')
@section('content')
<h2 class="mb-4">ویرایش دسته‌بندی: {{ $category->name }}</h2>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">نام دسته‌بندی *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">توضیحات</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">فعال باشد</label>
            </div>
            <button type="submit" class="btn btn-primary">به‌روزرسانی</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">انصراف</a>
        </form>
    </div>
</div>
@endsection