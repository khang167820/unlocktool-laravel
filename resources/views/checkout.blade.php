@extends('layouts.app')

@section('title', 'Xác nhận đơn hàng - UnlockTool.us')
@section('robots_meta', 'noindex, nofollow, noarchive')

@section('head')
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<style>
.grecaptcha-badge { visibility: hidden !important; }

.co-shell {
    max-width: 820px;
    margin: 0 auto;
}

.co-grid {
    display: grid;
    grid-template-columns: 1fr 250px;
    gap: 18px;
    align-items: start;
}

.co-card {
    background: var(--surface);
    border-radius: var(--radius-xl);
    border: 1px solid #CBD5E1;
    border-top: 3px solid var(--primary);
    box-shadow: 0 12px 28px -10px rgba(30, 58, 138, 0.14);
    overflow: hidden;
}

.co-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--gray-200);
    background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 55%, #FFF7ED 100%);
}

.co-card-head-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.co-card-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    background: linear-gradient(135deg, #1E40AF, #2563EB);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
}

.co-card-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--gray-900);
    margin: 0;
}

.co-card-desc {
    font-size: 12.5px;
    color: var(--gray-500);
    margin-top: 2px;
}

.co-body {
    padding: 18px 22px 22px;
}

.co-summary-box {
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 16px;
}

.co-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid var(--gray-200);
    font-size: 13.5px;
}

.co-detail-row:last-child {
    border-bottom: none;
    padding-bottom: 2px;
    padding-top: 12px;
}

.co-detail-label {
    color: var(--gray-500);
    font-weight: 600;
}

.co-detail-value {
    color: var(--gray-900);
    font-weight: 700;
}

.co-total-value {
    font-size: 1.28rem;
    font-weight: 800;
    color: var(--cta);
    font-family: var(--font-mono);
}

.co-alert-error {
    margin-bottom: 16px;
    padding: 13px 15px;
    border-radius: 12px;
    background: var(--danger-50);
    border: 1px solid var(--danger-200);
    color: #991B1B;
    font-size: 13px;
    line-height: 1.5;
}

/* Bank Selector */
.co-bank-section {
    margin-bottom: 16px;
}

.co-bank-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--gray-700);
    margin-bottom: 8px;
}

.co-bank-hint {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--gray-500);
}

.co-bank-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
}

.co-bank-option {
    position: relative;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 10px;
    border: 1.5px solid var(--gray-200);
    border-radius: 11px;
    background: var(--white);
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
}

.co-bank-option:hover {
    border-color: var(--primary-200);
    background: var(--gray-50);
}

.co-bank-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.co-bank-option.is-selected,
.co-bank-option:has(input:checked) {
    border-color: var(--primary);
    background: var(--primary-50);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.co-bank-logo {
    width: 40px;
    height: 22px;
    object-fit: contain;
    background: var(--white);
    border-radius: 6px;
    padding: 2px 4px;
    border: 1px solid var(--gray-200);
    flex-shrink: 0;
}

.co-bank-meta {
    display: flex;
    flex-direction: column;
    min-width: 0;
    line-height: 1.25;
}

.co-bank-code {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--gray-900);
    display: flex;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
}

.co-bank-name {
    font-size: 11px;
    color: var(--gray-500);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.co-bank-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 999px;
    background: var(--success-50);
    color: var(--success);
}

.co-bank-badge--slow {
    background: var(--warning-50);
    color: var(--warning);
}

.co-bank-single {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 11px;
    margin-bottom: 16px;
    font-size: 13px;
    color: var(--gray-600);
}

.co-bank-single-info {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    color: var(--gray-900);
}

/* Email Field */
.co-field {
    margin-bottom: 16px;
}

.co-field label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.co-field label span {
    font-weight: 400;
    color: var(--gray-400);
}

.co-input {
    width: 100%;
    height: 42px;
    padding: 0 14px;
    border-radius: 11px;
    border: 1px solid var(--gray-300);
    background: var(--white);
    color: var(--gray-900);
    font-size: 13.5px;
    outline: none;
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
}

.co-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.co-btn-pay {
    width: 100%;
    height: 46px;
    border: none;
    border-radius: 12px;
    background: var(--cta);
    color: var(--white);
    font-size: 14.5px;
    font-weight: 800;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 6px 18px rgba(234, 88, 12, 0.28);
    transition: all 0.16s ease;
}

.co-btn-pay:hover:not(:disabled) {
    background: var(--cta-dark);
    transform: translateY(-1px);
}

.co-btn-pay:disabled {
    background: var(--gray-400);
    box-shadow: none;
    cursor: not-allowed;
}

.co-back-link {
    display: block;
    text-align: center;
    margin-top: 12px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--gray-500);
}

.co-back-link:hover {
    color: var(--primary);
}

/* Sidebar Trust Cards */
.co-sidebar {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.co-trust-card {
    background: var(--surface);
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 14px 15px;
    display: flex;
    align-items: flex-start;
    gap: 11px;
    box-shadow: var(--shadow-xs);
}

.co-trust-ico {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.co-trust-ico.blue { background: var(--primary-50); color: var(--primary); }
.co-trust-ico.green { background: var(--success-50); color: var(--success); }
.co-trust-ico.orange { background: var(--cta-50); color: var(--cta); }

.co-trust-title { font-size: 13px; font-weight: 800; color: var(--gray-900); }
.co-trust-desc { font-size: 11.8px; color: var(--gray-500); line-height: 1.45; margin-top: 2px; }

@media (max-width: 760px) {
    .co-grid { grid-template-columns: 1fr; }
    .co-bank-grid { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('content')
<div class="ut-flow-wrap">
    {{-- Unified 3-Step Flow Stepper --}}
    <div class="ut-stepper">
        <div class="ut-step active">
            <span class="ut-step-num">1</span>
            <span>Xác nhận đơn</span>
        </div>
        <div class="ut-step-sep"></div>
        <div class="ut-step">
            <span class="ut-step-num">2</span>
            <span>Quét mã VietQR</span>
        </div>
        <div class="ut-step-sep"></div>
        <div class="ut-step">
            <span class="ut-step-num">3</span>
            <span>Nhận tài khoản</span>
        </div>
    </div>

    <div class="co-shell">
        <div class="co-grid">
            <div class="co-card">
                <div class="co-card-header">
                    <div class="co-card-head-left">
                        <div class="co-card-icon"><i class="fas fa-file-invoice"></i></div>
                        <div>
                            <h1 class="co-card-title">Xác Nhận Tạo Đơn Thuê</h1>
                            <p class="co-card-desc">Kiểm tra gói thời gian và tạo mã VietQR tự động</p>
                        </div>
                    </div>
                    <span class="badge {{ $accountsAvailable ? 'badge-success' : 'badge-warning' }}">
                        {{ $accountsAvailable ? 'Còn tài khoản' : 'Tạm hết slot' }}
                    </span>
                </div>

                <div class="co-body">
                    @if(!$accountsAvailable)
                        <div class="co-alert-error">
                            <strong>Tạm hết tài khoản trống:</strong> Hiện tất cả tài khoản đang được thuê. Vui lòng liên hệ
                            <a href="https://zalo.me/0777333763" target="_blank" rel="noopener" style="font-weight:700;text-decoration:underline;">Zalo 0777 333 763</a>
                            để được cấp thêm tài khoản ngay.
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="co-alert-error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="co-alert-error">{{ session('error') }}</div>
                    @endif

                    <div class="co-summary-box">
                        <div class="co-detail-row">
                            <span class="co-detail-label">Phần mềm</span>
                            <span class="co-detail-value">UnlockTool Official</span>
                        </div>
                        <div class="co-detail-row">
                            <span class="co-detail-label">Thời lượng gói</span>
                            <span class="co-detail-value">{{ $packageName }} ({{ $price->hours }} giờ)</span>
                        </div>
                        <div class="co-detail-row">
                            <span class="co-detail-label">Tổng thanh toán</span>
                            <span class="co-total-value">{{ $formattedPrice }}</span>
                        </div>
                    </div>

                    @if($accountsAvailable && ($availableBanks ?? []) !== [])
                        @php
                            $selectedBankCode = strtoupper((string) old('bank', $selectedBank['bank_code'] ?? ''));
                        @endphp
                        <form method="post" action="{{ route('checkout.create') }}" id="checkoutForm">
                            @csrf
                            <input type="hidden" name="price_id" value="{{ $price->id }}">
                            <input type="hidden" name="recaptcha_token" id="recaptcha_token">

                            @if(count($availableBanks) > 1)
                                <div class="co-bank-section" aria-label="Chọn ngân hàng nhận chuyển khoản">
                                    <div class="co-bank-label">
                                        <span>Chọn ngân hàng nhận chuyển khoản</span>
                                        <span class="co-bank-hint">Hỗ trợ quét từ mọi App ngân hàng</span>
                                    </div>
                                    <div class="co-bank-grid">
                                        @foreach($availableBanks as $code => $bank)
                                            @php $isSelected = $selectedBankCode === $code; @endphp
                                            <label class="co-bank-option {{ $isSelected ? 'is-selected' : '' }}">
                                                <input type="radio" name="bank" value="{{ $code }}" {{ $isSelected ? 'checked' : '' }}>
                                                <img src="{{ asset(ltrim($bank['logo'], '/')) }}" alt="{{ $bank['name'] }}" class="co-bank-logo" width="40" height="22">
                                                <span class="co-bank-meta">
                                                    <span class="co-bank-code">
                                                        <span>{{ $code }}</span>
                                                        @if(!empty($bank['checkout_badge']))
                                                            <span class="co-bank-badge {{ str_contains($bank['checkout_badge'], 'chậm') ? 'co-bank-badge--slow' : '' }}">{{ $bank['checkout_badge'] }}</span>
                                                        @endif
                                                    </span>
                                                    <span class="co-bank-name">{{ $bank['name'] }}</span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif($selectedBank)
                                <input type="hidden" name="bank" value="{{ $selectedBank['bank_code'] }}">
                                <div class="co-bank-single">
                                    <span>Ngân hàng nhận VietQR</span>
                                    <span class="co-bank-single-info">
                                        <img src="{{ asset(ltrim($selectedBank['logo'], '/')) }}" alt="{{ $selectedBank['name'] }}" class="co-bank-logo" width="40" height="22">
                                        <span>{{ $selectedBank['name'] }}</span>
                                    </span>
                                </div>
                            @endif

                            <div class="co-field">
                                <label for="customer_email">Email nhận bản sao tài khoản <span>(không bắt buộc)</span></label>
                                <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" class="co-input" placeholder="Nhập Gmail nếu muốn lưu thêm thông tin qua email">
                            </div>

                            <button type="submit" class="co-btn-pay" id="submitBtn">
                                <span>Tạo mã QR &amp; Thanh toán ngay</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </form>
                    @elseif(!$accountsAvailable)
                        <button class="co-btn-pay" disabled>Tạm hết tài khoản — Vui lòng liên hệ Zalo</button>
                    @else
                        <button class="co-btn-pay" disabled>Tạm bảo trì cổng ngân hàng — Liên hệ Admin</button>
                    @endif

                    <a href="{{ route('home') }}" class="co-back-link">← Quay lại chọn gói khác</a>
                </div>
            </div>

            <aside class="co-sidebar">
                <div class="co-trust-card">
                    <div class="co-trust-ico green"><i class="fas fa-bolt"></i></div>
                    <div>
                        <div class="co-trust-title">Cấp tài khoản 10 giây</div>
                        <div class="co-trust-desc">Tự động hiện Username &amp; Password ngay trên màn hình sau khi quét QR.</div>
                    </div>
                </div>
                <div class="co-trust-card">
                    <div class="co-trust-ico blue"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <div class="co-trust-title">Bảo hành đổi Slot lỗi</div>
                        <div class="co-trust-desc">Tự động lọc tài khoản đã nghỉ đủ thời gian, hỗ trợ đổi ngay nếu kẹt PC.</div>
                    </div>
                </div>
                <div class="co-trust-card">
                    <div class="co-trust-ico orange"><i class="fas fa-headset"></i></div>
                    <div>
                        <div class="co-trust-title">Hỗ trợ Zalo trực tiếp</div>
                        <div class="co-trust-desc">Cần hỗ trợ gấp vui lòng nhắn Zalo <strong class="mono-num">0777 333 763</strong>.</div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.querySelectorAll('input[name="bank"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.querySelectorAll('.co-bank-option').forEach(function (card) {
            card.classList.remove('is-selected');
        });
        var selectedCard = radio.closest('.co-bank-option');
        if (selectedCard) {
            selectedCard.classList.add('is-selected');
        }
    });
});

var form = document.getElementById('checkoutForm');
if (form) {
    var origBtnHtml = document.getElementById('submitBtn') ? document.getElementById('submitBtn').innerHTML : '';
    function resetSubmitBtn(msg) {
        var btn = document.getElementById('submitBtn');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = origBtnHtml;
        }
        if (msg) alert(msg);
    }

    form.addEventListener('submit', function (e) {
        if (form.dataset.submitting === '1') return;
        e.preventDefault();
        var btn = document.getElementById('submitBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'Đang khởi tạo mã VietQR...';
        }

        if (typeof grecaptcha === 'undefined' || typeof grecaptcha.ready !== 'function') {
            resetSubmitBtn('Không thể tải xác thực bảo mật Google reCAPTCHA. Vui lòng kiểm tra kết nối mạng hoặc tắt trình chặn quảng cáo rồi thử lại.');
            return;
        }

        try {
            grecaptcha.ready(function () {
                grecaptcha.execute('{{ config("services.recaptcha.site_key") }}', { action: 'create_order' })
                    .then(function (token) {
                        document.getElementById('recaptcha_token').value = token;
                        form.dataset.submitting = '1';
                        form.submit();
                    })
                    .catch(function () {
                        resetSubmitBtn('Xác thực bảo mật thất bại. Vui lòng nhấn thử lại.');
                    });
            });
        } catch (err) {
            resetSubmitBtn('Xác thực bảo mật gián đoạn. Vui lòng tải lại trang và thử lại.');
        }
    });
}
</script>
@endsection
