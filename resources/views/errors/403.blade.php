@extends('layouts.app')

@section('title', 'دسترسی غیرمجاز')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <i class="bi bi-shield-lock text-danger" style="font-size: 6rem;"></i>
            <h1 class="fw-bold mt-4">۴۰۳ - دسترسی غیرمجاز</h1>
            <p class="text-muted fs-5 mb-4">شما اجازه دسترسی به این صفحه را ندارید.</p>
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-house me-2"></i>بازگشت به صفحه اصلی
            </a>
        </div>
    </div>
</div>
@endsection