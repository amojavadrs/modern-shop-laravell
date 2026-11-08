@extends('layouts.app')

@section('title', 'محصول همکار - فروشگاه مدرن')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">خانه</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['tab' => 'partner']) }}">محصولات همکار</a></li>
            <li class="breadcrumb-item active">محصول همکار</li>
        </ol>
    </nav>

    <div id="partnerDetail">
        <div class="text-center py-5">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">در حال بارگذاری...</span>
            </div>
            <p class="text-muted mt-3 fw-bold mb-0">در حال دریافت اطلاعات محصول از فروشگاه همکار...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.PARTNER_SETTINGS = @json($partnerSettings);
    window.PARTNER_ID = {{ $partnerId }};
</script>
@endpush