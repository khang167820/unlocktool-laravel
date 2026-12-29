@extends('layouts.app')

@section('title', 'Thanh toán đơn hàng ' . $order->tracking_code . ' - UnlockTool.us')
@section('robots_meta', 'noindex, nofollow, noarchive')

@section('head')
<style>
.pay-shell {
    max-width: 820px;
    margin: 0 auto;
}

.pay-card {
    background: var(--surface);
    border: 1px solid #CBD5E1;
    border-top: 3px solid var(--primary);
    border-radius: var(--radius-xl);
    box-shadow: 0 12px 28px -10px rgba(30, 58, 138, 0.14);
    overflow: hidden;
}

.pay-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 55%, #FFF7ED 100%);
}

.pay-order-meta {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.pay-order-title {
    font-size: 12px;
    color: var(--gray-500);
    font-weight: 600;
}

.pay-order-code {
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--gray-900);
    font-family: var(--font-mono);
}

.pay-pkg-pill {
    padding: 6px 13px;
    border-radius: var(--radius-full);
    background: var(--primary-50);
    border: 1px solid var(--primary-100);
    color: var(--primary-dark);
    font-size: 12.5px;
    font-weight: 700;
}

/* Bank Switcher */
.pay-banks {
    padding: 14px 22px 0;
}

.pay-banks-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--gray-600);
    margin-bottom: 8px;
}

.pay-banks-row {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.pay-bank-tab {
    flex: 1;
    min-width: 110px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 10px;
    background: var(--gray-50);
    border: 1.5px solid var(--gray-200);
    color: var(--gray-700) !important;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.15s ease;
}

.pay-bank-tab:hover {
    border-color: var(--primary-200);
    background: var(--white);
}

.pay-bank-tab.active {
    background: var(--primary-50);
    border-color: var(--primary);
    color: var(--primary-dark) !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.pay-bank-tab img {
    width: 34px;
    height: 19px;
    object-fit: contain;
    background: var(--white);
    border-radius: 4px;
    padding: 1px 3px;
    border: 1px solid var(--gray-200);
}

/* Two-column QR + Transfer Details */
.pay-main-grid {
    display: grid;
    grid-template-columns: 290px 1fr;
    gap: 20px;
    padding: 20px 22px;
    align-items: start;
}

.pay-qr-col {
    text-align: center;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 16px;
    padding: 16px;
}

.pay-qr-title {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--gray-700);
    margin-bottom: 10px;
}

.pay-qr-box {
    display: inline-block;
    background: var(--white);
    padding: 10px;
    border-radius: 14px;
    border: 2px solid var(--primary);
    box-shadow: var(--shadow-sm);
}

.pay-qr-img {
    width: 220px;
    height: auto;
    max-width: 100%;
    display: block;
    border-radius: 8px;
}

.pay-download-btn {
    margin-top: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 9px;
    border: 1px solid var(--gray-300);
    background: var(--white);
    color: var(--gray-700);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
}

.pay-download-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
}

/* Transfer Rows */
.pay-info-col {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.pay-details {
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    overflow: hidden;
}

.pay-row {
    padding: 11px 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    border-bottom: 1px solid var(--gray-200);
}

.pay-row:last-child {
    border-bottom: none;
}

.pay-row-label {
    font-size: 12.5px;
    color: var(--gray-500);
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
    font-size: 13.5px;
    font-weight: 700;
    color: var(--gray-900);
    text-align: right;
    word-break: break-all;
}

.pay-row-val.mono {
    font-family: var(--font-mono);
}

.pay-row-val.amount {
    color: var(--cta);
    font-size: 1.08rem;
    font-weight: 800;
}

.pay-row-val.memo {
    color: var(--cta-dark);
    background: var(--cta-50);
    border: 1px solid var(--cta-200);
    padding: 3px 10px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 800;
}

.pay-copy-btn {
    padding: 5px 10px;
    border-radius: 8px;
    border: 1px solid var(--gray-300);
    background: var(--white);
    color: var(--gray-700);
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.15s ease;
}

.pay-copy-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.pay-copy-btn.copied {
    background: var(--success);
    border-color: var(--success);
    color: var(--white);
}

.pay-memo-note {
    padding: 11px 14px;
    border-radius: 12px;
    background: var(--warning-50);
    border: 1px solid var(--warning-200);
    color: #92400E;
    font-size: 12.5px;
    line-height: 1.55;
}

/* Live Auto-Polling Box */
.pay-live-box {
    padding: 14px 16px;
    border-radius: 14px;
    background: var(--primary-50);
    border: 1px solid var(--primary-200);
    transition: all 0.25s ease;
}

.pay-live-box.is-success {
    background: var(--success-50);
    border-color: var(--success-200);
}

.pay-live-top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 5px;
}

.pay-spinner {
    width: 17px;
    height: 17px;
    border: 2.5px solid var(--primary-200);
    border-top-color: var(--primary);
    border-radius: 50%;
    animation: pay-spin 0.8s linear infinite;
    flex-shrink: 0;
}

@keyframes pay-spin { to { transform: rotate(360deg); } }

.pay-live-title {
    font-size: 13.5px;
    font-weight: 800;
    color: var(--primary-dark);
}

.pay-live-box.is-success .pay-live-title {
    color: var(--success);
}

.pay-live-sub {
    font-size: 12.5px;
    color: var(--gray-600);
    line-height: 1.5;
    margin-bottom: 12px;
}

.pay-live-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.pay-check-now-btn {
    padding: 8px 15px;
    border-radius: 10px;
    border: none;
    background: var(--primary);
    color: var(--white);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s ease;
}

.pay-check-now-btn:hover:not(:disabled) {
    background: var(--primary-dark);
}

.pay-timer-pill {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--warning);
    font-family: var(--font-mono);
    padding: 6px 11px;
    border-radius: 9px;
    background: var(--white);
    border: 1px solid var(--warning-200);
}

.pay-footer-links {
    padding: 14px 22px;
    border-top: 1px solid var(--gray-100);
    background: var(--gray-50);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 12.5px;
    font-weight: 600;
}

.pay-footer-links a {
    color: var(--gray-600);
}

.pay-footer-links a:hover {
    color: var(--primary);
}

@media (max-width: 720px) {
    .pay-main-grid {
        grid-template-columns: 1fr;
        padding: 16px;
    }
    .pay-qr-img { width: 205px; }
}
</style>
@endsection

@section('content')
<div class="ut-flow-wrap">
    {{-- Unified 3-Step Flow Stepper --}}
    <div class="ut-stepper">
        <div class="ut-step done">
            <span class="ut-step-num">✓</span>
            <span>Xác nhận đơn</span>
        </div>
        <div class="ut-step-sep done"></div>
        <div class="ut-step active">
            <span class="ut-step-num">2</span>
            <span>Quét mã VietQR</span>
        </div>
        <div class="ut-step-sep"></div>
        <div class="ut-step">
            <span class="ut-step-num">3</span>
            <span>Nhận tài khoản</span>
        </div>
    </div>

    <div class="pay-shell">
        <div class="pay-card">
            <div class="pay-header">
                <div class="pay-order-meta">
                    <span class="pay-order-title">Mã đơn hàng thanh toán tự động</span>
                    <span class="pay-order-code">{{ $order->tracking_code }}</span>
                </div>
                <span class="pay-pkg-pill">UnlockTool • {{ $packageName }}</span>
            </div>

            @if(count($availableBanks) > 1)
                <div class="pay-banks">
                    <div class="pay-banks-label">Đổi ngân hàng nhận mã QR (nếu cần):</div>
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

            <div class="pay-main-grid">
                <div class="pay-qr-col">
                    <div class="pay-qr-title">Quét mã VietQR bằng mọi App Ngân hàng / MoMo</div>
                    <div class="pay-qr-box">
                        <img id="payQrImg"
                             src="{{ $qrImage }}"
                             data-fallback="{{ $vietQrFallback }}"
                             alt="Mã QR thanh toán {{ $order->tracking_code }}"
                             class="pay-qr-img"
                             onerror="if(this.dataset.fallback && this.src !== this.dataset.fallback){this.src = this.dataset.fallback;}">
                    </div>
                    <div>
                        <button type="button" class="pay-download-btn" onclick="downloadQrImage()">
                            <i class="fas fa-download"></i> Tải ảnh mã QR
                        </button>
                    </div>
                </div>

                <div class="pay-info-col">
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
                        <strong>Lưu ý quan trọng:</strong> Giữ đúng nội dung chuyển khoản <strong class="mono-num">{{ $order->tracking_code }}</strong> và số tiền <strong class="mono-num">{{ $formattedAmount }}</strong>. Sau khi chuyển xong, hãy giữ màn hình này — hệ thống tự mở tài khoản sau 5–15 giây.
                    </div>

                    <div class="pay-live-box" id="payLiveBox">
                        <div class="pay-live-top">
                            <div class="pay-spinner" id="paySpinner"></div>
                            <div class="pay-live-title" id="payLiveTitle">Đang chờ nhận thanh toán tự động...</div>
                        </div>
                        <div class="pay-live-sub" id="payLiveSub">
                            Hệ thống tự động kiểm tra giao dịch mỗi 2 giây và tự chuyển sang trang nhận tài khoản ngay khi tiền vào.
                        </div>
                        <div class="pay-live-actions">
                            <button type="button" class="pay-check-now-btn" id="payCheckBtn" onclick="manualCheckPayment()">
                                Tôi đã chuyển khoản — Kiểm tra ngay
                            </button>
                            <span class="pay-timer-pill" id="payExpireCountdown" data-expire="{{ $expiresTimestamp }}">15:00</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pay-footer-links">
                <a href="{{ route('home') }}">← Hủy &amp; Về trang chủ</a>
                <a href="https://zalo.me/0777333763" target="_blank" rel="noopener" style="color:var(--primary);">Hỗ trợ Zalo 24/7 →</a>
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
    btn.textContent = 'Đã chép';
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
        if (isManual && btn) {
            btn.disabled = true;
            btn.textContent = 'Đang kiểm tra giao dịch...';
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
                        btn.textContent = 'Tôi đã chuyển khoản — Kiểm tra ngay';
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

    var timerEl = document.getElementById('payExpireCountdown');
    if (timerEl) {
        var expireSec = parseInt(timerEl.getAttribute('data-expire'), 10) || 0;
        function tickCountdown() {
            var remain = expireSec - Math.floor(Date.now() / 1000);
            if (remain <= 0) {
                timerEl.textContent = 'Hết giờ giữ mã';
                return;
            }
            var m = Math.floor(remain / 60);
            var s = remain % 60;
            timerEl.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }
        tickCountdown();
        setInterval(tickCountdown, 1000);
    }
})();
</script>
@endsection
