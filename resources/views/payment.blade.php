@extends('layouts.app')

@section('title', 'Thanh toán đơn hàng ' . $order->tracking_code . ' - UnlockTool.us')
@section('robots_meta', 'noindex, nofollow, noarchive')

@section('head')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@600;700;800&display=swap" rel="stylesheet">
<style>
.pay-page {
    min-height: 90vh;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0f172a 100%);
    padding: 28px 14px 44px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    position: relative;
    overflow: hidden;
}
.pay-container {
    max-width: 540px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Progress Steps */
.pay-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
}
.pay-step {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.pay-step-dot {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    font-weight: 800;
}
.pay-step-dot.done {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    box-shadow: 0 0 16px rgba(16, 185, 129, 0.35);
}
.pay-step-dot.active {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #fff;
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
    animation: pay-pulse 2s ease-in-out infinite;
}
.pay-step-dot.waiting {
    background: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.35);
    border: 1.5px solid rgba(255, 255, 255, 0.12);
}
@keyframes pay-pulse {
    0%, 100% { box-shadow: 0 0 18px rgba(59, 130, 246, 0.45); }
    50% { box-shadow: 0 0 28px rgba(59, 130, 246, 0.75); }
}
.pay-step-label {
    font-size: 0.68rem;
    font-weight: 700;
    margin-top: 7px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.pay-step-label.done { color: #34d399; }
.pay-step-label.active { color: #93c5fd; }
.pay-step-label.waiting { color: rgba(255, 255, 255, 0.3); }
.pay-step-line {
    width: 48px;
    height: 3px;
    border-radius: 4px;
    margin: 0 8px 22px;
    background: rgba(255, 255, 255, 0.1);
}
.pay-step-line.done {
    background: linear-gradient(90deg, #10b981, #3b82f6);
}

/* Main Card */
.pay-card {
    background: rgba(255, 255, 255, 0.055);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 20px;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.35);
    overflow: hidden;
}
.pay-header {
    padding: 18px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
.pay-order-meta {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.pay-order-title {
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.55);
    font-weight: 600;
}
.pay-order-code {
    font-size: 1.05rem;
    font-weight: 800;
    color: #fff;
    font-family: 'JetBrains Mono', monospace;
}
.pay-pkg-pill {
    padding: 6px 12px;
    border-radius: 999px;
    background: rgba(59, 130, 246, 0.16);
    border: 1px solid rgba(96, 165, 250, 0.35);
    color: #93c5fd;
    font-size: 0.78rem;
    font-weight: 700;
}

/* Bank Switcher */
.pay-banks {
    padding: 14px 20px 0;
}
.pay-banks-label {
    font-size: 0.74rem;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.55);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.pay-banks-row {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.pay-bank-tab {
    flex: 1;
    min-width: 100px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 8px 10px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.05);
    border: 1.5px solid rgba(255, 255, 255, 0.1);
    color: #cbd5e1 !important;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s;
}
.pay-bank-tab:hover {
    background: rgba(255, 255, 255, 0.1);
    color: #fff !important;
}
.pay-bank-tab.active {
    background: rgba(37, 99, 235, 0.22);
    border-color: #60a5fa;
    color: #fff !important;
    box-shadow: 0 0 14px rgba(59, 130, 246, 0.25);
}
.pay-bank-tab img {
    width: 34px;
    height: 19px;
    object-fit: contain;
    background: #fff;
    border-radius: 4px;
    padding: 1px 3px;
}

/* QR Frame */
.pay-qr-section {
    padding: 18px 20px 14px;
    text-align: center;
}
.pay-qr-title {
    font-size: 0.92rem;
    font-weight: 700;
    color: #e2e8f0;
    margin-bottom: 12px;
}
.pay-qr-box {
    display: inline-block;
    background: #ffffff;
    padding: 12px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    position: relative;
}
.pay-qr-img {
    width: 230px;
    height: auto;
    max-width: 100%;
    display: block;
    border-radius: 8px;
}
.pay-qr-actions {
    margin-top: 12px;
    display: flex;
    justify-content: center;
    gap: 10px;
}
.pay-download-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 16px;
    border-radius: 10px;
    border: 1px solid rgba(52, 211, 153, 0.35);
    background: rgba(16, 185, 129, 0.14);
    color: #6ee7b7;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
}
.pay-download-btn:hover {
    background: rgba(16, 185, 129, 0.24);
    color: #fff;
}

/* Bank Transfer Details Table */
.pay-details {
    margin: 4px 18px 14px;
    background: rgba(15, 23, 42, 0.55);
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 14px;
    overflow: hidden;
}
.pay-row {
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.pay-row:last-child { border-bottom: none; }
.pay-row-label {
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.52);
    font-weight: 600;
    flex-shrink: 0;
}
.pay-row-right {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    justify-content: flex-end;
}
.pay-row-val {
    font-size: 0.94rem;
    font-weight: 700;
    color: #f8fafc;
    text-align: right;
    word-break: break-all;
}
.pay-row-val.mono {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.98rem;
}
.pay-row-val.amount {
    color: #34d399;
    font-size: 1.08rem;
    font-weight: 800;
}
.pay-row-val.memo {
    color: #fbbf24;
    background: rgba(245, 158, 11, 0.14);
    border: 1px solid rgba(245, 158, 11, 0.35);
    padding: 3px 10px;
    border-radius: 8px;
    font-size: 0.98rem;
    font-weight: 800;
}
.pay-copy-btn {
    padding: 5px 10px;
    border-radius: 8px;
    border: 1px solid rgba(148, 163, 184, 0.28);
    background: rgba(255, 255, 255, 0.07);
    color: #e2e8f0;
    font-size: 0.74rem;
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.2s;
}
.pay-copy-btn:hover {
    background: rgba(59, 130, 246, 0.25);
    border-color: #60a5fa;
    color: #fff;
}
.pay-copy-btn.copied {
    background: #059669;
    border-color: #10b981;
    color: #fff;
}

.pay-memo-note {
    margin: 0 18px 14px;
    padding: 10px 14px;
    border-radius: 11px;
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid rgba(245, 158, 11, 0.24);
    color: #fde68a;
    font-size: 0.78rem;
    line-height: 1.5;
    text-align: center;
}

/* Live Auto-Detection Banner */
.pay-live-box {
    margin: 0 18px 16px;
    padding: 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.14), rgba(99, 102, 241, 0.08));
    border: 1px solid rgba(96, 165, 250, 0.28);
    text-align: center;
    transition: all 0.3s;
}
.pay-live-box.is-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.22), rgba(5, 150, 105, 0.14));
    border-color: rgba(52, 211, 153, 0.55);
}
.pay-live-top {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 6px;
}
.pay-spinner {
    width: 18px;
    height: 18px;
    border: 2.5px solid rgba(147, 197, 253, 0.25);
    border-top-color: #60a5fa;
    border-radius: 50%;
    animation: pay-spin 0.8s linear infinite;
    flex-shrink: 0;
}
@keyframes pay-spin { to { transform: rotate(360deg); } }
.pay-live-title {
    font-size: 0.9rem;
    font-weight: 800;
    color: #93c5fd;
}
.pay-live-box.is-success .pay-live-title {
    color: #6ee7b7;
}
.pay-live-sub {
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.62);
    line-height: 1.5;
    margin-bottom: 12px;
}
.pay-live-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}
.pay-check-now-btn {
    padding: 9px 16px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    transition: all 0.2s;
}
.pay-check-now-btn:hover {
    transform: translateY(-1px);
}
.pay-timer-pill {
    font-size: 0.78rem;
    font-weight: 700;
    color: #fbbf24;
    font-family: 'JetBrains Mono', monospace;
    padding: 7px 12px;
    border-radius: 10px;
    background: rgba(245, 158, 11, 0.12);
    border: 1px solid rgba(245, 158, 11, 0.25);
}

.pay-footer-links {
    padding: 0 18px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 0.8rem;
}
.pay-footer-links a {
    color: rgba(255, 255, 255, 0.55);
    text-decoration: none;
    font-weight: 600;
}
.pay-footer-links a:hover {
    color: #fff;
}

@media (max-width: 480px) {
    .pay-page { padding: 18px 10px 36px; }
    .pay-qr-img { width: 205px; }
    .pay-row { padding: 11px 13px; }
    .pay-row-val { font-size: 0.88rem; }
}
</style>
@endsection

@section('content')
<div class="pay-page">
    <div class="pay-container">
        {{-- 3-Step Progress --}}
        <div class="pay-steps">
            <div class="pay-step">
                <div class="pay-step-dot done"><i class="fas fa-check"></i></div>
                <div class="pay-step-label done">Đặt hàng</div>
            </div>
            <div class="pay-step-line done"></div>
            <div class="pay-step">
                <div class="pay-step-dot active">2</div>
                <div class="pay-step-label active">Thanh toán</div>
            </div>
            <div class="pay-step-line"></div>
            <div class="pay-step">
                <div class="pay-step-dot waiting"><i class="fas fa-key"></i></div>
                <div class="pay-step-label waiting">Nhận TK</div>
            </div>
        </div>

        <div class="pay-card">
            <div class="pay-header">
                <div class="pay-order-meta">
                    <span class="pay-order-title">Mã đơn hàng</span>
                    <span class="pay-order-code">{{ $order->tracking_code }}</span>
                </div>
                <span class="pay-pkg-pill">UnlockTool • {{ $packageName }}</span>
            </div>

            @if(count($availableBanks) > 1)
            <div class="pay-banks">
                <div class="pay-banks-label">Đổi ngân hàng nhận QR (nếu cần):</div>
                <div class="pay-banks-row">
                    @foreach($availableBanks as $code => $bank)
                        <a href="{{ route('checkout.payment', ['code' => $order->tracking_code, 'bank' => $code]) }}"
                           class="pay-bank-tab {{ $bankInfo['bank_code'] === $code ? 'active' : '' }}">
                            <img src="{{ asset(ltrim($bank['logo'], '/')) }}" alt="{{ $bank['name'] }}" width="34" height="19">
                            <span>{{ $code }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="pay-qr-section">
                <div class="pay-qr-title">Quét mã VietQR bằng mọi ứng dụng Ngân hàng / MoMo</div>
                <div class="pay-qr-box">
                    <img id="payQrImg"
                         src="{{ $qrImage }}"
                         data-fallback="{{ $vietQrFallback }}"
                         alt="Mã QR thanh toán {{ $order->tracking_code }}"
                         class="pay-qr-img"
                         onerror="if(this.dataset.fallback && this.src !== this.dataset.fallback){this.src = this.dataset.fallback;}">
                </div>
                <div class="pay-qr-actions">
                    <button type="button" class="pay-download-btn" onclick="downloadQrImage()">
                        <i class="fas fa-download"></i> Tải về mã QR
                    </button>
                </div>
            </div>

            <div class="pay-details">
                <div class="pay-row">
                    <span class="pay-row-label">Ngân hàng</span>
                    <div class="pay-row-right">
                        <span class="pay-row-val">{{ $bankInfo['name'] }}</span>
                    </div>
                </div>
                <div class="pay-row">
                    <span class="pay-row-label">Chủ tài khoản</span>
                    <div class="pay-row-right">
                        <span class="pay-row-val">{{ $bankInfo['owner'] }}</span>
                    </div>
                </div>
                <div class="pay-row">
                    <span class="pay-row-label">Số tài khoản</span>
                    <div class="pay-row-right">
                        <span class="pay-row-val mono">{{ $bankInfo['account'] }}</span>
                        <button type="button" class="pay-copy-btn" onclick="copyField(@json($bankInfo['account']), this)">Sao chép</button>
                    </div>
                </div>
                <div class="pay-row">
                    <span class="pay-row-label">Số tiền</span>
                    <div class="pay-row-right">
                        <span class="pay-row-val mono amount">{{ $formattedAmount }}</span>
                        <button type="button" class="pay-copy-btn" onclick="copyField(@json((string) $order->amount), this)">Sao chép</button>
                    </div>
                </div>
                <div class="pay-row">
                    <span class="pay-row-label">Nội dung CK</span>
                    <div class="pay-row-right">
                        <span class="pay-row-val mono memo">{{ $order->tracking_code }}</span>
                        <button type="button" class="pay-copy-btn" onclick="copyField(@json($order->tracking_code), this)">Sao chép</button>
                    </div>
                </div>
            </div>

            <div class="pay-memo-note">
                ⚠️ Giữ đúng nội dung chuyển khoản <strong>{{ $order->tracking_code }}</strong> và đúng số tiền <strong>{{ $formattedAmount }}</strong>. Sau khi chuyển xong, <strong>giữ màn hình này</strong> — hệ thống tự mở tài khoản ngay sau 5–15 giây!
            </div>

            <div class="pay-live-box" id="payLiveBox">
                <div class="pay-live-top">
                    <div class="pay-spinner" id="paySpinner"></div>
                    <div class="pay-live-title" id="payLiveTitle">Đang chờ nhận thanh toán tự động...</div>
                </div>
                <div class="pay-live-sub" id="payLiveSub">
                    Trang tự động kiểm tra mỗi 2 giây và tự nhảy sang trang giao tài khoản ngay khi tiền vào.
                </div>
                <div class="pay-live-actions">
                    <button type="button" class="pay-check-now-btn" id="payCheckBtn" onclick="manualCheckPayment()">
                        <i class="fas fa-sync-alt"></i> Tôi đã chuyển khoản — Kiểm tra ngay
                    </button>
                    <span class="pay-timer-pill" id="payExpireCountdown" data-expire="{{ $expiresTimestamp }}">⏳ 15:00</span>
                </div>
            </div>

            <div class="pay-footer-links">
                <a href="{{ route('home') }}">← Hủy & Về trang chủ</a>
                <a href="https://zalo.me/0777333763" target="_blank" rel="noopener">💬 Hỗ trợ Zalo 24/7</a>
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
        if (title) title.textContent = '✅ Thanh toán thành công! Đang giao tài khoản...';
        if (sub) sub.textContent = 'Hệ thống đang mở thông tin tài khoản UnlockTool của bạn...';

        window.location.replace(statusBasePath + '?orderCode=' + encodeURIComponent(trackingCode) + '&_t=' + Date.now());
    }

    function checkOrderNow(isManual) {
        if (isRedirecting || isChecking) return;
        isChecking = true;

        var btn = document.getElementById('payCheckBtn');
        if (isManual && btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kiểm tra giao dịch...';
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
                        sub.textContent = 'Chưa ghi nhận giao dịch mới — hệ thống vẫn đang tự động kiểm tra mỗi 2 giây...';
                    }
                }
            })
            .catch(function () {})
            .finally(function () {
                isChecking = false;
                if (isManual && btn && !isRedirecting) {
                    setTimeout(function () {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-sync-alt"></i> Tôi đã chuyển khoản — Kiểm tra ngay';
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
