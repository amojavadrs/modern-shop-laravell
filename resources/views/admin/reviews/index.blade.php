    @extends('layouts.admin')
    @section('title', 'مدیریت نظرات کاربران')
    @section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-chat-square-text text-primary me-2"></i>
            مدیریت نظرات
        </h2>
        <div class="btn-group">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm {{ !request('filter') ? 'btn-primary' : 'btn-outline-primary' }}">همه</a>
            <a href="{{ route('admin.reviews.index', ['filter'=>'pending']) }}" class="btn btn-sm {{ request('filter')=='pending' ? 'btn-warning' : 'btn-outline-warning' }}">در انتظار ({{ $pendingCount }})</a>
            <a href="{{ route('admin.reviews.index', ['filter'=>'approved']) }}" class="btn btn-sm {{ request('filter')=='approved' ? 'btn-success' : 'btn-outline-success' }}">تأییدشده</a>
            <a href="{{ route('admin.reviews.index', ['filter'=>'replied']) }}" class="btn btn-sm {{ request('filter')=='replied' ? 'btn-info' : 'btn-outline-info' }}">پاسخ‌داده‌شده</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>کاربر</th>
                            <th>محصول</th>
                            <th>امتیاز</th>
                            <th>متن</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $r)
                        <tr class="{{ !$r->is_approved ? 'table-warning' : '' }}">
                            <td class="fw-bold small">{{ $r->user->name ?? '—' }}</td>
                            <td class="small">
                                @if($r->product)
                                    <a href="{{ route('products.show', $r->product->slug) }}" class="text-decoration-none">
                                        {{ Str::limit($r->product->name, 30) }}
                                    </a>
                                @else — @endif
                            </td>
                            <td>
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi {{ $i <= $r->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                                @endfor
                            </td>
                            <td class="small" style="max-width:250px">
                                {{ Str::limit($r->comment ?? 'بدون متن', 80) }}
                                @if($r->admin_reply)
                                    <div class="mt-1">
                                        <span class="badge bg-info text-dark"><i class="bi bi-shop me-1"></i>پاسخ داده شده</span>
                                    </div>
                                @endif
                            </td>
                            <td class="small text-muted">{{ verta($r->created_at)->format('Y/m/d') }}</td>
                            <td>
                                @if($r->is_approved)
                                    <span class="badge bg-success">تأیید شده</span>
                                @else
                                    <span class="badge bg-warning text-dark">در انتظار</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-reply-open="{{ $r->id }}"
                                            data-reply-text="{{ $r->admin_reply ?? '' }}"
                                            data-reply-url="{{ url('admin/reviews') }}"
                                            title="پاسخ فروشگاه">
                                        <i class="bi bi-reply"></i>
                                    </button>

                                    @if(!$r->is_approved)
                                    <form method="POST" action="{{ route('admin.reviews.approve', $r->id) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-success" title="تأیید"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    @else
                                    <form method="POST" action="{{ route('admin.reviews.reject', $r->id) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-secondary" title="رد"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.reviews.destroy', $r->id) }}" onsubmit="return confirm('آیا از حذف این نظر اطمینان دارید؟')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="حذف"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-5 text-muted">نظری ثبت نشده است.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($reviews->hasPages())
        <div class="mt-4 d-flex justify-content-center">{{ $reviews->links() }}</div>
    @endif

    {{-- Modal پاسخ فروشگاه --}}
    <div class="modal fade" id="replyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="replyForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-shop me-2 text-primary"></i>پاسخ فروشگاه</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label fw-bold">متن پاسخ (اختیاری — خالی = حذف پاسخ)</label>
                        <textarea name="admin_reply" id="replyText" class="form-control" rows="5"
                                maxlength="2000" placeholder="پاسخ رسمی فروشگاه به این نظر..."></textarea>
                        <small class="text-muted">این پاسخ در صفحه محصول، زیر نظر کاربر نمایش داده می‌شود.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger me-auto" id="replyClearBtn">حذف پاسخ</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>ذخیره پاسخ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection

    @push('scripts')
    <script>
    (function () {
        var modalEl = document.getElementById('replyModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        var modal = new bootstrap.Modal(modalEl);
        var form = document.getElementById('replyForm');
        var text = document.getElementById('replyText');
        var clearBtn = document.getElementById('replyClearBtn');

        document.querySelectorAll('[data-reply-open]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.dataset.replyOpen;
                var base = btn.dataset.replyUrl;
                form.action = base + '/' + id + '/reply';
                text.value = btn.dataset.replyText || '';
                modal.show();
            });
        });

        clearBtn.addEventListener('click', function () {
            if (confirm('پاسخ فروشگاه حذف شود؟')) {
                text.value = '';
                form.submit();
            }
        });
    })();
    </script>
    @endpush