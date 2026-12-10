@extends('admin.layouts.app')
@section('title', 'Cài đặt')
@section('page-title', 'Cài đặt Hệ thống')

@section('content')
<style>
.bank-setup-intro {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 16px;
    line-height: 1.5;
}
.bank-setup-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 14px;
}
.bank-setup-card {
    border: 1px solid var(--border-color);
    border-radius: 14px;
    background: var(--bg-primary);
    padding: 16px;
    transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
}
.bank-setup-card.is-enabled {
    border-color: rgba(16, 185, 129, 0.5);
    background: rgba(16, 185, 129, 0.07);
}
.bank-setup-card.is-default {
    box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.35);
}
.bank-toggle-row {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    margin-bottom: 14px;
}
.bank-logo-pill {
    width: 66px;
    height: 32px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3px 6px;
    flex-shrink: 0;
}
.bank-logo-pill img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
}
.bank-title-col {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.bank-code-line {
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 700;
    font-size: 14px;
    color: var(--text-primary);
}
.bank-status-pill {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 999px;
}
.bank-status-pill.on {
    background: rgba(16, 185, 129, 0.18);
    color: #10b981;
}
.bank-status-pill.off {
    background: rgba(239, 68, 68, 0.16);
    color: #ef4444;
}
.bank-name-sub {
    font-size: 12px;
    color: var(--text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.bank-enable-checkbox {
    width: 20px;
    height: 20px;
    accent-color: #10b981;
    flex-shrink: 0;
    cursor: pointer;
}
.bank-fields {
    display: grid;
    gap: 10px;
    padding-top: 12px;
    border-top: 1px solid var(--border-color);
}
.bank-fields .form-group {
    margin-bottom: 0;
}
.bank-default-radio {
    display: flex;
    align-items: center;
    gap: 8px;
    padding-top: 4px;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-secondary);
    cursor: pointer;
}
.bank-default-radio input[type="radio"] {
    width: 16px;
    height: 16px;
    accent-color: #3b82f6;
    cursor: pointer;
}
.bank-setup-warning {
    margin-top: 14px;
    font-size: 12px;
    color: #f59e0b;
    display: flex;
    align-items: center;
    gap: 6px;
}
.bank-setup-footer {
    margin-top: 18px;
    display: flex;
    justify-content: flex-end;
}
</style>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

@php
    $bankAccounts = config('payment-banks.accounts', []);
    $defaultBank = strtoupper((string) old('payment_bank_default', $settings->get('payment_bank_default')?->value ?? config('payment-banks.default', 'MBB')));
@endphp

<form action="{{ route('admin.settings.save') }}" method="POST" id="paymentBankSettingsForm">
    @csrf
    <div class="admin-card">
        <div class="admin-card-title">💳 Cài đặt Thanh toán — Ngân hàng nhận tiền tự động (Pay2S)</div>
        <p class="bank-setup-intro">
            Tắt ngân hàng đang bảo trì (ví dụ ACB) hoặc đọc giao dịch không ổn định. Khách hàng chỉ nhìn thấy và thanh toán qua các ngân hàng đang bật.
        </p>

        <div class="bank-setup-grid">
            @foreach($bankAccounts as $code => $bank)
                @php
                    $lower = strtolower($code);
                    $enabledKey = "payment_bank_{$lower}_enabled";
                    $accountKey = "payment_bank_{$lower}_account";
                    $ownerKey = "payment_bank_{$lower}_owner";

                    $isEnabled = filter_var(
                        old($enabledKey, $settings->get($enabledKey)?->value ?? ($bank['enabled'] ?? false)),
                        FILTER_VALIDATE_BOOL
                    );
                    $accountNumber = old($accountKey, $settings->get($accountKey)?->value ?? ($bank['account'] ?? ''));
                    $ownerName = old($ownerKey, $settings->get($ownerKey)?->value ?? ($bank['owner'] ?? ''));
                    $isDefault = $defaultBank === strtoupper($code);
                @endphp
                <div class="bank-setup-card {{ $isEnabled ? 'is-enabled' : '' }} {{ $isDefault ? 'is-default' : '' }}" data-bank-card="{{ $code }}">
                    <label class="bank-toggle-row">
                        <span class="bank-logo-pill">
                            <img src="{{ asset(ltrim($bank['logo'], '/')) }}" alt="Logo {{ $bank['name'] }}" width="56" height="24">
                        </span>
                        <span class="bank-title-col">
                            <span class="bank-code-line">
                                <span>{{ $code }}</span>
                                <span class="bank-status-pill {{ $isEnabled ? 'on' : 'off' }}" data-status-pill>{{ $isEnabled ? 'Đang bật' : 'Đang tắt' }}</span>
                            </span>
                            <span class="bank-name-sub">{{ $bank['name'] }}</span>
                        </span>
                        <input type="hidden" name="{{ $enabledKey }}" value="0">
                        <input type="checkbox"
                               name="{{ $enabledKey }}"
                               value="1"
                               class="bank-enable-checkbox"
                               data-bank-toggle="{{ $code }}"
                               {{ $isEnabled ? 'checked' : '' }}>
                    </label>

                    <div class="bank-fields">
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input type="text" name="{{ $accountKey }}" class="form-input" value="{{ $accountNumber }}" placeholder="Nhập số tài khoản">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chủ tài khoản</label>
                            <input type="text" name="{{ $ownerKey }}" class="form-input" value="{{ $ownerName }}" placeholder="VD: MAI THI THU QUYEN">
                        </div>
                        <label class="bank-default-radio">
                            <input type="radio"
                                   name="payment_bank_default"
                                   value="{{ $code }}"
                                   {{ $isDefault ? 'checked' : '' }}>
                            <span>Ưu tiên mặc định khi tạo QR</span>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bank-setup-warning">
            <span>⚠️ Hệ thống luôn yêu cầu còn ít nhất một ngân hàng hoạt động. Các tài khoản ngân hàng cần được liên kết sẵn trên Pay2S.</span>
        </div>

        <div class="bank-setup-footer">
            <button type="submit" class="btn btn-success" style="padding: 10px 24px; font-size: 13px;">
                💾 Lưu cài đặt ngân hàng
            </button>
        </div>
    </div>
</form>

<div class="admin-card" style="max-width: 600px;">
    <div class="admin-card-title">⚙️ Thông tin hệ thống</div>
    <div class="form-group">
        <label class="form-label">App URL</label>
        <input type="text" class="form-input" value="{{ config('app.url') }}" disabled>
    </div>
    <div class="form-group">
        <label class="form-label">Môi trường</label>
        <input type="text" class="form-input" value="{{ config('app.env') }}" disabled>
    </div>
    <div class="form-group">
        <label class="form-label">Chế độ Debug</label>
        <input type="text" class="form-input" value="{{ config('app.debug') ? 'BẬT' : 'TẮT' }}" disabled>
    </div>
    <div class="form-group">
        <label class="form-label">PHP Version</label>
        <input type="text" class="form-input" value="{{ phpversion() }}" disabled>
    </div>
    <div class="form-group">
        <label class="form-label">Laravel Version</label>
        <input type="text" class="form-input" value="{{ app()->version() }}" disabled>
    </div>
    
    <div style="margin-top: 24px;">
        <a href="/fix-cache.php" target="_blank" class="btn btn-primary">🔄 Xóa Cache</a>
    </div>
</div>

<script>
document.querySelectorAll('[data-bank-toggle]').forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
        var card = checkbox.closest('[data-bank-card]');
        var pill = card ? card.querySelector('[data-status-pill]') : null;
        var enabled = checkbox.checked;

        if (card) {
            card.classList.toggle('is-enabled', enabled);
        }
        if (pill) {
            pill.textContent = enabled ? 'Đang bật' : 'Đang tắt';
            pill.classList.toggle('on', enabled);
            pill.classList.toggle('off', !enabled);
        }
    });
});

document.querySelectorAll('input[name="payment_bank_default"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.querySelectorAll('[data-bank-card]').forEach(function (card) {
            card.classList.toggle('is-default', card.dataset.bankCard === radio.value);
        });
    });
});
</script>
@endsection
