@extends('layouts.app')

@section('title', 'Thanh toán đơn hàng ' . $order->tracking_code . ' - UnlockTool.us')
@section('robots_meta', 'noindex, nofollow, noarchive')

@section('head')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700;800&display=swap" rel="stylesheet">
<style>
.vp-page {
    min-height: calc(100vh - 70px);
    background:
        radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08) 0%, transparent 40%),
        radial-gradient(circle at 88% 15%, rgba(16, 185, 129, 0.07) 0%, transparent 40%),
        linear-gradient(180deg, #EEF2F8 0%, #F4F6FA 100%);
    padding: 0 0 42px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    color: #0f172a;
}

/* Top Compact Order Strip */
.vp-OrderBar {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
    color: #fff;
    padding: 10px 16px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.14);
}

.vp-OrderBar-inner {
    max-width: 960px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.vp-OrderBar-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.vp-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #e2e8f0 !important;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.18s ease;
    white-space: nowrap;
}

.vp-back-btn:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #fff !important;
}

.vp-pkg-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(59, 130, 246, 0.25);
    border: 1px solid rgba(147, 197, 253, 0.35);
    color: #dbeafe;
    font-size: 12.5px;
    font-weight: 700;
    white-space: nowrap;
}

.vp-OrderBar-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.vp-code-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 12px;
    color: #cbd5e1;
}

.vp-code-chip strong {
    font-family: 'JetBrains Mono', monospace;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.4px;
}

.vp-timer-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 9px;
    background: rgba(245, 158, 11, 0.18);
    border: 1px solid rgba(251, 191, 36, 0.38);
    color: #fde68a;
    font-family: 'JetBrains Mono', monospace;
    font-size: 12.5px;
    font-weight: 700;
    white-space: nowrap;
}

/* Main Container */
.vp-container {
    max-width: 960px;
    margin: 0 auto;
    padding: 16px 16px 0;
}

/* Compact Horizontal 3-Step Indicator */
.vp-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.vp-step {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 13px;
    border-radius: 999px;
    background: #fff;
    border: 1px solid #e2e8f0;
    font-size: 12px;
    font-weight: 600;
    color: #94a3b8;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}

.vp-step-num {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    background: #f1f5f9;
    color: #94a3b8;
}

.vp-step.done {
    color: #059669;
    border-color: #a7f3d0;
    background: #ecfdf5;
}

.vp-step.done .vp-step-num {
    background: #10b981;
    color: #fff;
}

.vp-step.active {
    color: #1d4ed8;
    border-color: #93c5fd;
    background: #eff6ff;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
}

.vp-step.active .vp-step-num {
    background: #2563eb;
    color: #fff;
}

.vp-step-line {
    width: 24px;
    height: 2px;
    border-radius: 2px;
    background: #cbd5e1;
}

.vp-step-line.done {
    background: #34d399;
}

/* Balanced 2-Column Payment Grid (Fits 100% Above the Fold on Desktop!) */
.vp-grid {
    display: grid;
    grid-template-columns: 390px 1fr;
    gap: 18px;
    align-items: stretch;
}

.vp-card {
    background: #ffffff;
    border: 1px solid #dbe3ef;
    border-radius: 20px;
    box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
    overflow: hidden;
}

/* === LEFT CARD: VIETQR SCANNER === */
.vp-qr-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.vp-qr-head {
    padding: 16px 20px 14px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 12px;
}

.vp-qr-head-ico {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.vp-qr-head-title {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
}

.vp-qr-head-sub {
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
}

/* Bank Switcher Tabs */
.vp-banks {
    padding: 12px 18px 0;
}

.vp-banks-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 7px;
}

.vp-banks-row {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.vp-bank-tab {
    flex: 1;
    min-width: 88px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 10px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    color: #334155 !important;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.16s ease;
}

.vp-bank-tab:hover {
    border-color: #93c5fd;
    background: #fff;
    color: #1d4ed8 !important;
}

.vp-bank-tab.active {
    background: #eff6ff;
    border-color: #2563eb;
    color: #1d4ed8 !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.vp-bank-tab img {
    width: 30px;
    height: 17px;
    object-fit: contain;
    background: #fff;
    border-radius: 4px;
    padding: 1px 2px;
    border: 1px solid #e2e8f0;
}

/* Animated QR Scanner Stage */
.vp-qr-stage {
    padding: 18px 20px 14px;
    text-align: center;
}

.vp-qr-frame {
    position: relative;
    display: inline-block;
    padding: 14px;
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #dbeafe;
    box-shadow: 0 12px 28px -8px rgba(30, 64, 175, 0.16);
}

.vp-qr-corner {
    position: absolute;
    width: 22px;
    height: 22px;
    border-color: #2563eb;
    border-style: solid;
    border-width: 0;
    pointer-events: none;
}
.vp-qr-corner.tl { top: -2px; left: -2px; border-top-width: 3px; border-left-width: 3px; border-radius: 10px 0 0 0; }
.vp-qr-corner.tr { top: -2px; right: -2px; border-top-width: 3px; border-right-width: 3px; border-radius: 0 10px 0 0; }
.vp-qr-corner.bl { bottom: -2px; left: -2px; border-bottom-width: 3px; border-left-width: 3px; border-radius: 0 0 0 10px; }
.vp-qr-corner.br { bottom: -2px; right: -2px; border-bottom-width: 3px; border-right-width: 3px; border-radius: 0 0 10px 0; }

.vp-qr-img {
    width: 224px;
    height: auto;
    max-width: 100%;
    display: block;
    border-radius: 10px;
}

.vp-qr-laser {
    position: absolute;
    left: 16px;
    right: 16px;
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, #2563eb 50%, transparent 100%);
    box-shadow: 0 0 10px rgba(37, 99, 235, 0.7);
    border-radius: 2px;
    animation: vpLaserScan 2.6s ease-in-out infinite;
    pointer-events: none;
}

@keyframes vpLaserScan {
    0%, 100% { top: 18px; opacity: 0; }
    12%, 88% { opacity: 0.85; }
    50% { top: calc(100% - 18px); }
}

.vp-qr-trust-row {
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
}

.vp-trust-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    background: #f1f5f9;
    color: #334155;
}

.vp-trust-tag.vietqr {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}

.vp-trust-tag.napas {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.vp-qr-foot {
    padding: 12px 18px 16px;
    border-top: 1px solid #f1f5f9;
    background: #fafcff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.vp-qr-amount-mini {
    text-align: left;
}

.vp-qr-amount-mini span {
    display: block;
    font-size: 11px;
    color: #64748b;
    font-weight: 600;
}

.vp-qr-amount-mini strong {
    font-family: 'JetBrains Mono', monospace;
    font-size: 16px;
    font-weight: 800;
    color: #dc2626;
}

.vp-download-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #1e293b;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    transition: all 0.16s ease;
}

.vp-download-btn:hover {
    border-color: #2563eb;
    color: #1d4ed8;
    background: #eff6ff;
}

/* === RIGHT COLUMN: TRANSFER DETAILS + LIVE AUTO-POLLING === */
.vp-right-col {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.vp-details-head {
    padding: 15px 20px;
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.vp-details-head-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.vp-bank-logo-pill {
    background: #fff;
    padding: 3px 7px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.vp-bank-logo-pill img {
    width: 36px;
    height: 19px;
    object-fit: contain;
    display: block;
}

.vp-details-head-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #fff;
}

.vp-auto-pill {
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(16, 185, 129, 0.22);
    border: 1px solid rgba(110, 231, 183, 0.4);
    color: #a7f3d0;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.vp-rows {
    padding: 4px 20px;
}

.vp-row {
    padding: 11px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid #f1f5f9;
}

.vp-row:last-child {
    border-bottom: none;
}

.vp-row-label {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
}

.vp-row-label svg {
    width: 15px;
    height: 15px;
    color: #94a3b8;
}

.vp-row-right {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    justify-content: flex-end;
}

.vp-val {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    text-align: right;
    word-break: break-all;
}

.vp-val.mono {
    font-family: 'JetBrains Mono', monospace;
    font-size: 14.5px;
}

.vp-val.account {
    color: #1d4ed8;
}

.vp-val.amount {
    color: #dc2626;
    font-size: 16.5px;
    font-weight: 800;
}

.vp-val.memo {
    color: #b45309;
    background: #fffbeb;
    border: 1.5px solid #fcd34d;
    padding: 4px 11px;
    border-radius: 8px;
    font-size: 14.5px;
    font-weight: 800;
    letter-spacing: 0.4px;
}

.vp-copy-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 10px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.15s ease;
}

.vp-copy-btn:hover {
    border-color: #2563eb;
    background: #eff6ff;
    color: #1d4ed8;
}

.vp-copy-btn.copied {
    background: #059669;
    border-color: #059669;
    color: #fff;
}

.vp-memo-alert {
    margin: 2px 18px 16px;
    padding: 10px 14px;
    border-radius: 12px;
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
    font-size: 12.5px;
    line-height: 1.5;
    display: flex;
    align-items: flex-start;
    gap: 9px;
}

.vp-memo-alert svg {
    width: 17px;
    height: 17px;
    color: #d97706;
    flex-shrink: 0;
    margin-top: 1px;
}

/* Live Auto-Detection Card */
.vp-live-card {
    padding: 16px 20px;
    background: #ffffff;
    border: 1.5px solid #bfdbfe;
    border-radius: 20px;
    box-shadow: 0 8px 24px -10px rgba(37, 99, 235, 0.14);
    transition: all 0.25s ease;
}

.vp-live-card.is-success {
    background: #ecfdf5;
    border-color: #34d399;
}

.vp-live-row {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 12px;
}

.vp-radar-wrap {
    position: relative;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.vp-radar-ring {
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    border: 2px solid rgba(37, 99, 235, 0.28);
    animation: vpRadarPulse 2s ease-out infinite;
}

@keyframes vpRadarPulse {
    0% { transform: scale(0.82); opacity: 1; }
    100% { transform: scale(1.38); opacity: 0; }
}

.vp-spinner {
    width: 24px;
    height: 24px;
    border: 2.5px solid #dbeafe;
    border-top-color: #2563eb;
    border-radius: 50%;
    animation: vpSpin 0.85s linear infinite;
}

@keyframes vpSpin { to { transform: rotate(360deg); } }

.vp-live-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #1e3a8a;
}

.vp-live-card.is-success .vp-live-title {
    color: #065f46;
}

.vp-live-sub {
    font-size: 12.5px;
    color: #475569;
    margin-top: 2px;
    line-height: 1.45;
}

.vp-live-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.vp-check-btn {
    flex: 1;
    min-width: 220px;
    height: 42px;
    padding: 0 18px;
    border-radius: 11px;
    border: none;
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28);
    transition: all 0.18s ease;
}

.vp-check-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.36);
}

.vp-check-btn:disabled {
    opacity: 0.7;
    cursor: wait;
}

.vp-zalo-btn {
    height: 42px;
    padding: 0 15px;
    border-radius: 11px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #334155 !important;
    font-size: 12.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.vp-zalo-btn:hover {
    border-color: #93c5fd;
    background: #eff6ff;
    color: #1d4ed8 !important;
}

/* Quick 3-Bullet Micro Guide Strip */
.vp-micro-guide {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}

.vp-micro-step {
    background: rgba(255, 255, 255, 0.75);
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 12px;
    font-size: 12px;
    color: #475569;
    line-height: 1.4;
}

.vp-micro-step strong {
    display: block;
    color: #0f172a;
    font-weight: 700;
    margin-bottom: 2px;
}

@media (max-width: 860px) {
    .vp-grid {
        grid-template-columns: 1fr;
    }
    .vp-micro-guide {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 520px) {
    .vp-OrderBar-inner {
        justify-content: space-between;
    }
    .vp-code-chip {
        display: none;
    }
    .vp-steps {
        gap: 5px;
    }
    .vp-step {
        padding: 5px 10px;
        font-size: 11px;
    }
    .vp-step-line {
        width: 12px;
    }
    .vp-qr-img {
        width: 205px;
    }
    .vp-rows {
        padding: 4px 14px;
    }
    .vp-val {
        font-size: 13px;
    }
}
</style>
@endsection

@section('content')
<div class="vp-page">
    {{-- Top Compact Order Bar --}}
    <div class="vp-OrderBar">
        <div class="vp-OrderBar-inner">
            <div class="vp-OrderBar-left">
                <a href="{{ route('home') }}" class="vp-back-btn">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    <span>Trang chủ</span>
                </a>
                <span class="vp-pkg-badge">UnlockTool • {{ $packageName }}</span>
            </div>

            <div class="vp-OrderBar-right">
                <span class="vp-code-chip">Mã đơn: <strong>{{ $order->tracking_code }}</strong></span>
                <span class="vp-timer-chip" id="payExpireCountdown" data-expire="{{ $expiresTimestamp }}">⏳ 15:00</span>
            </div>
        </div>
    </div>

    <div class="vp-container">
        {{-- Compact Horizontal 3-Step Indicator --}}
        <div class="vp-steps">
            <div class="vp-step done">
                <span class="vp-step-num">✓</span>
                <span>1. Đặt đơn thuê</span>
            </div>
            <div class="vp-step-line done"></div>
            <div class="vp-step active">
                <span class="vp-step-num">2</span>
                <span>2. Quét mã VietQR</span>
            </div>
            <div class="vp-step-line"></div>
            <div class="vp-step">
                <span class="vp-step-num">3</span>
                <span>3. Nhận tài khoản</span>
            </div>
        </div>

        {{-- 2-Column Balanced Grid: Left QR Scanner | Right Transfer Details + Live Auto-Detection --}}
        <div class="vp-grid">
            {{-- LEFT COLUMN: VIETQR SCANNER --}}
            <div class="vp-card vp-qr-card">
                <div>
                    <div class="vp-qr-head">
                        <div class="vp-qr-head-ico">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="4" height="4" rx="1"/>
                                <path stroke-linecap="round" d="M21 14v7h-7"/>
                            </svg>
                        </div>
                        <div>
                            <div class="vp-qr-head-title">Quét mã VietQR thanh toán</div>
                            <div class="vp-qr-head-sub">Tự điền sẵn đúng số tiền &amp; nội dung đơn</div>
                        </div>
                    </div>

                    @if(count($availableBanks) > 1)
                    <div class="vp-banks">
                        <div class="vp-banks-label">Đổi ngân hàng nhận QR (nếu cần):</div>
                        <div class="vp-banks-row">
                            @foreach($availableBanks as $code => $bank)
                                <a href="{{ route('checkout.payment', ['code' => $order->tracking_code, 'bank' => $code]) }}"
                                   class="vp-bank-tab {{ $bankInfo['bank_code'] === $code ? 'active' : '' }}">
                                    <img src="{{ asset(ltrim($bank['logo'], '/')) }}" alt="{{ $bank['name'] }}" width="30" height="17">
                                    <span>{{ $code }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="vp-qr-stage">
                        <div class="vp-qr-frame">
                            <span class="vp-qr-corner tl"></span>
                            <span class="vp-qr-corner tr"></span>
                            <span class="vp-qr-corner bl"></span>
                            <span class="vp-qr-corner br"></span>
                            <img id="payQrImg"
                                 src="{{ $qrImage }}"
                                 data-fallback="{{ $vietQrFallback }}"
                                 alt="Mã QR thanh toán {{ $order->tracking_code }}"
                                 class="vp-qr-img"
                                 fetchpriority="high"
                                 onerror="if(this.dataset.fallback && this.src !== this.dataset.fallback){this.src = this.dataset.fallback;}">
                            <div class="vp-qr-laser"></div>
                        </div>

                        <div class="vp-qr-trust-row">
                            <span class="vp-trust-tag vietqr">VietQR Chính Thức</span>
                            <span class="vp-trust-tag napas">Napas 24/7</span>
                            <span class="vp-trust-tag">{{ $bankInfo['bank_code'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="vp-qr-foot">
                    <div class="vp-qr-amount-mini">
                        <span>Tổng thanh toán</span>
                        <strong>{{ $formattedAmount }}</strong>
                    </div>
                    <button type="button" class="vp-download-btn" onclick="downloadQrImage()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        <span>Tải ảnh QR</span>
                    </button>
                </div>
            </div>

            {{-- RIGHT COLUMN: TRANSFER DETAILS + LIVE 2S POLLING --}}
            <div class="vp-right-col">
                <div class="vp-card">
                    <div class="vp-details-head">
                        <div class="vp-details-head-left">
                            @if(!empty($bankInfo['logo']))
                            <span class="vp-bank-logo-pill">
                                <img src="{{ asset(ltrim($bankInfo['logo'], '/')) }}" alt="{{ $bankInfo['name'] }}" width="36" height="19">
                            </span>
                            @endif
                            <span class="vp-details-head-title">{{ $bankInfo['name'] }}</span>
                        </div>
                        <span class="vp-auto-pill">● Kích hoạt tự động 24/7</span>
                    </div>

                    <div class="vp-rows">
                        <div class="vp-row">
                            <span class="vp-row-label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Chủ tài khoản
                            </span>
                            <div class="vp-row-right">
                                <span class="vp-val">{{ $bankInfo['owner'] }}</span>
                            </div>
                        </div>

                        <div class="vp-row">
                            <span class="vp-row-label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path stroke-linecap="round" d="M2 10h20"/></svg>
                                Số tài khoản
                            </span>
                            <div class="vp-row-right">
                                <span class="vp-val mono account">{{ $bankInfo['account'] }}</span>
                                <button type="button" class="vp-copy-btn" onclick="copyField(@json($bankInfo['account']), this)">Sao chép</button>
                            </div>
                        </div>

                        <div class="vp-row">
                            <span class="vp-row-label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1"/><circle cx="12" cy="12" r="9"/></svg>
                                Số tiền chuyển
                            </span>
                            <div class="vp-row-right">
                                <span class="vp-val mono amount">{{ $formattedAmount }}</span>
                                <button type="button" class="vp-copy-btn" onclick="copyField(@json((string) $order->amount), this)">Sao chép</button>
                            </div>
                        </div>

                        <div class="vp-row">
                            <span class="vp-row-label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-8 8h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Nội dung CK
                            </span>
                            <div class="vp-row-right">
                                <span class="vp-val mono memo">{{ $order->tracking_code }}</span>
                                <button type="button" class="vp-copy-btn" onclick="copyField(@json($order->tracking_code), this)">Sao chép</button>
                            </div>
                        </div>
                    </div>

                    <div class="vp-memo-alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                        <div>
                            Giữ chính xác nội dung chuyển khoản <strong>{{ $order->tracking_code }}</strong> và số tiền <strong>{{ $formattedAmount }}</strong> để hệ thống tự động mở tài khoản sau <strong>5–15 giây</strong>.
                        </div>
                    </div>
                </div>

                {{-- Live 2-Second Auto-Verification Radar --}}
                <div class="vp-live-card" id="payLiveBox">
                    <div class="vp-live-row">
                        <div class="vp-radar-wrap" id="paySpinner">
                            <div class="vp-radar-ring"></div>
                            <div class="vp-spinner"></div>
                        </div>
                        <div>
                            <div class="vp-live-title" id="payLiveTitle">Đang chờ nhận thanh toán tự động...</div>
                            <div class="vp-live-sub" id="payLiveSub">
                                Hệ thống tự kiểm tra mỗi 2 giây — vui lòng giữ màn hình này, trang sẽ tự mở User/Pass ngay khi tiền vào.
                            </div>
                        </div>
                    </div>

                    <div class="vp-live-actions">
                        <button type="button" class="vp-check-btn" id="payCheckBtn" onclick="manualCheckPayment()">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Tôi đã chuyển khoản — Kiểm tra ngay</span>
                        </button>
                        <a href="https://zalo.me/0777333763" target="_blank" rel="noopener" class="vp-zalo-btn">
                            <span>Hỗ trợ Zalo</span>
                        </a>
                    </div>
                </div>

                {{-- Compact 3-Step Micro Guide --}}
                <div class="vp-micro-guide">
                    <div class="vp-micro-step">
                        <strong>1. Mở App Ngân hàng</strong>
                        Chọn tính năng Quét mã QR trên mọi ngân hàng hoặc MoMo.
                    </div>
                    <div class="vp-micro-step">
                        <strong>2. Kiểm tra nội dung</strong>
                        Đảm bảo mã <b>{{ $order->tracking_code }}</b> không bị sửa đổi.
                    </div>
                    <div class="vp-micro-step">
                        <strong>3. Tự nhận User/Pass</strong>
                        Không đóng tab — tài khoản tự hiển thị sau vài giây.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function copyField(text, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(String(text)).then(function () {
            showCopiedState(btn);
        }).catch(function () {
            fallbackCopy(String(text), btn);
        });
    } else {
        fallbackCopy(String(text), btn);
    }
}

function fallbackCopy(text, btn) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.focus();
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
    showCopiedState(btn);
}

function showCopiedState(btn) {
    if (!btn) return;
    var oldText = btn.getAttribute('data-orig') || btn.textContent;
    btn.setAttribute('data-orig', oldText);
    btn.classList.add('copied');
    btn.textContent = '✓ Đã chép';
    setTimeout(function () {
        btn.classList.remove('copied');
        btn.textContent = oldText;
    }, 1800);
}

function downloadQrImage() {
    var img = document.getElementById('payQrImg');
    if (!img || !img.src) return;
    var code = @json($order->tracking_code);

    fetch(img.src, { mode: 'cors' })
        .then(function (r) { return r.blob(); })
        .then(function (blob) {
            var blobUrl = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = blobUrl;
            a.download = 'VietQR-' + code + '.png';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(function () { URL.revokeObjectURL(blobUrl); }, 3000);
        })
        .catch(function () {
            window.open(img.src, '_blank');
        });
}

(function () {
    var trackingCode = @json($order->tracking_code);
    var prefix = window.location.pathname.indexOf('/public/') === 0 ? '/public' : '';
    var checkBasePath = prefix + '/api/check-payment/' + encodeURIComponent(trackingCode);
    var statusBasePath = prefix + '/order-status';
    var isRedirecting = false;
    var isChecking = false;

    function jumpToCompletedOrder() {
        if (isRedirecting) return;
        isRedirecting = true;
        clearInterval(pollTimer);

        var box = document.getElementById('payLiveBox');
        var title = document.getElementById('payLiveTitle');
        var sub = document.getElementById('payLiveSub');
        var spinner = document.getElementById('paySpinner');
        if (box) box.classList.add('is-success');
        if (spinner) spinner.style.display = 'none';
        if (title) title.textContent = 'Thanh toán thành công! Đang mở tài khoản...';
        if (sub) sub.textContent = 'Hệ thống đang chuyển bạn sang màn hình thông tin tài khoản UnlockTool...';

        window.location.replace(statusBasePath + '?orderCode=' + encodeURIComponent(trackingCode) + '&_t=' + Date.now());
    }

    function checkOrderNow(isManual) {
        if (isRedirecting || isChecking) return;
        isChecking = true;

        var btn = document.getElementById('payCheckBtn');
        var origBtnHtml = btn ? btn.innerHTML : '';
        if (isManual && btn) {
            btn.disabled = true;
            btn.innerHTML = '<span>Đang đối soát giao dịch...</span>';
        }

        fetch(checkBasePath + '?_t=' + Date.now(), {
            method: 'GET',
            cache: 'no-store',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.status === 'paid') {
                    jumpToCompletedOrder();
                    return;
                }
                if (isManual) {
                    var sub = document.getElementById('payLiveSub');
                    if (sub) {
                        sub.textContent = 'Chưa ghi nhận biến động mới — hệ thống vẫn đang tự động kiểm tra mỗi 2 giây...';
                    }
                }
            })
            .catch(function () {})
            .finally(function () {
                isChecking = false;
                if (isManual && btn && !isRedirecting) {
                    setTimeout(function () {
                        btn.disabled = false;
                        btn.innerHTML = origBtnHtml;
                    }, 900);
                }
            });
    }

    window.manualCheckPayment = function () {
        checkOrderNow(true);
    };

    var pollTimer = setInterval(function () {
        checkOrderNow(false);
    }, 2000);
    setTimeout(function () {
        checkOrderNow(false);
    }, 900);

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            checkOrderNow(false);
        }
    });
    window.addEventListener('pageshow', function () {
        checkOrderNow(false);
    });
    window.addEventListener('focus', function () {
        checkOrderNow(false);
    });

    // 15-minute payment countdown display
    var timerEl = document.getElementById('payExpireCountdown');
    if (timerEl) {
        var expireSec = parseInt(timerEl.getAttribute('data-expire'), 10) || 0;
        function tickCountdown() {
            var remain = expireSec - Math.floor(Date.now() / 1000);
            if (remain <= 0) {
                timerEl.textContent = '⏳ Hết giờ giữ mã';
                return;
            }
            var m = Math.floor(remain / 60);
            var s = remain % 60;
            timerEl.textContent = '⏳ ' + (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }
        tickCountdown();
        setInterval(tickCountdown, 1000);
    }
})();
</script>
@endsection
