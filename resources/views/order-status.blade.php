@extends('layouts.app')

@section('title', 'Trạng thái đơn hàng - UnlockTool.us')
@section('robots_meta', 'noindex, nofollow, noarchive')

@section('head')
<style>
.os-shell {
    max-width: 600px;
    margin: 0 auto;
}

.os-card {
    background: var(--surface);
    border: 1px solid #CBD5E1;
    border-top: 3px solid var(--primary);
    border-radius: var(--radius-xl);
    box-shadow: 0 12px 28px -10px rgba(30, 58, 138, 0.14);
    overflow: hidden;
}

.os-card-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 55%, #FFF7ED 100%);
}

.os-order-code {
    font-size: 12.5px;
    color: var(--gray-500);
    font-weight: 600;
}

.os-order-code strong {
    display: block;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--gray-900);
    font-family: var(--font-mono);
    margin-top: 2px;
}

.os-info {
    padding: 16px 22px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.os-info-item {
    padding: 13px 15px;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
}

.os-info-label {
    font-size: 11.5px;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    font-weight: 700;
    margin-bottom: 4px;
}

.os-info-value {
    font-size: 1.08rem;
    color: var(--gray-900);
    font-weight: 800;
}

.os-rental-period {
    margin: 0 22px 16px;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 13px;
    overflow: hidden;
}

.os-rental-row {
    padding: 11px 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--gray-200);
    font-size: 13px;
}

.os-rental-row:last-child { border-bottom: none; }

.os-rental-label {
    color: var(--gray-600);
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.os-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}
.os-dot.start { background: var(--success-light); }
.os-dot.end { background: var(--danger); }

.os-rental-value {
    font-family: var(--font-mono);
    font-weight: 700;
    color: var(--gray-900);
}

/* Credentials Box */
.os-credentials {
    margin: 0 22px 16px;
    background: var(--success-50);
    border: 1.5px solid var(--success-200);
    border-radius: 14px;
    overflow: hidden;
}

.os-credentials.warn {
    background: var(--warning-50);
    border-color: var(--warning-200);
}

.os-credentials.expired {
    background: var(--danger-50);
    border-color: var(--danger-200);
}

.os-cred-header {
    padding: 12px 16px;
    border-bottom: 1px solid rgba(5, 150, 105, 0.16);
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--success);
}

.os-credentials.warn .os-cred-header {
    border-bottom-color: rgba(217, 119, 6, 0.2);
    color: var(--warning);
}

.os-credentials.expired .os-cred-header {
    border-bottom-color: rgba(220, 38, 38, 0.18);
    color: var(--danger);
}

.os-cred-row {
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    background: var(--white);
    border-bottom: 1px solid var(--gray-100);
}

.os-cred-row:last-child { border-bottom: none; }

.os-cred-label {
    font-size: 12.5px;
    color: var(--gray-500);
    font-weight: 600;
}

.os-cred-value {
    font-size: 15px;
    color: var(--gray-900);
    font-weight: 800;
    font-family: var(--font-mono);
    display: flex;
    align-items: center;
    gap: 8px;
}

.os-copy-btn {
    padding: 5px 11px;
    border-radius: 8px;
    border: 1px solid var(--gray-300);
    background: var(--gray-50);
    color: var(--gray-700);
    font-family: var(--font-sans);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
}

.os-copy-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.os-copy-btn.copied {
    background: var(--success);
    border-color: var(--success);
    color: var(--white);
}

/* Countdown */
.os-countdown {
    margin: 0 22px 16px;
    padding: 13px 16px;
    background: var(--primary-50);
    border: 1px solid var(--primary-100);
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.os-countdown-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--primary-dark);
}

.os-countdown-value {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--primary);
    font-family: var(--font-mono);
}

.os-countdown-expired {
    font-size: 13.5px;
    font-weight: 800;
    color: var(--danger);
}

/* Waiting / Pending States */
.os-state-box {
    margin: 0 22px 16px;
    padding: 24px 20px;
    text-align: center;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 14px;
}

.os-state-box h4 {
    font-size: 1rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 6px;
}

.os-state-box p {
    font-size: 13px;
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 14px;
}

.os-spinner {
    width: 30px;
    height: 30px;
    border: 3px solid var(--primary-100);
    border-top-color: var(--primary);
    border-radius: 50%;
    animation: os-spin 0.8s linear infinite;
    margin: 10px auto 14px;
}

@keyframes os-spin { to { transform: rotate(360deg); } }

.os-actions {
    padding: 14px 22px 20px;
    display: flex;
    gap: 10px;
}

.os-btn-home {
    flex: 1;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-radius: 11px;
    border: 1px solid var(--gray-300);
    background: var(--white);
    color: var(--gray-700) !important;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
}

.os-btn-home:hover {
    background: var(--gray-50);
    color: var(--primary) !important;
}

.os-btn-contact {
    flex: 1;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-radius: 11px;
    border: none;
    background: var(--primary);
    color: var(--white) !important;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
}

.os-btn-contact:hover {
    background: var(--primary-dark);
}

@media (max-width: 520px) {
    .os-info { grid-template-columns: 1fr; }
    .os-actions { flex-direction: column; }
}
</style>
@endsection

@section('content')
<div class="ut-flow-wrap">
    @if($order)
        @php
            $isPending = $order->status === 'pending';
            $isPaid = in_array($order->status, ['paid', 'completed']) && !$order->account;
            $isCompleted = in_array($order->status, ['paid', 'completed']) && $order->account;
        @endphp
        <div class="ut-stepper">
            <div class="ut-step done">
                <span class="ut-step-num">✓</span>
                <span>Xác nhận đơn</span>
            </div>
            <div class="ut-step-sep {{ $isPending ? '' : 'done' }}"></div>
            <div class="ut-step {{ $isPending ? 'active' : 'done' }}">
                <span class="ut-step-num">{{ $isPending ? '2' : '✓' }}</span>
                <span>Quét mã VietQR</span>
            </div>
            <div class="ut-step-sep {{ $isCompleted ? 'done' : '' }}"></div>
            <div class="ut-step {{ $isCompleted ? 'done' : ($isPaid ? 'active' : '') }}">
                <span class="ut-step-num">{{ $isCompleted ? '✓' : '3' }}</span>
                <span>Nhận tài khoản</span>
            </div>
        </div>
    @endif

    <div class="os-shell">
        @if(!$order)
            <div class="os-card" style="padding: 44px 20px; text-align: center;">
                <h1 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 8px;">Không tìm thấy đơn hàng</h1>
                <p style="font-size: 13.5px; color: var(--gray-500); margin-bottom: 18px;">Vui lòng kiểm tra lại mã đơn hoặc nội dung chuyển khoản.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">← Về trang chủ</a>
            </div>
        @else
            <div class="os-card">
                <div class="os-card-header">
                    <div class="os-order-code">
                        Mã đơn hàng
                        <strong>{{ $order->tracking_code }}</strong>
                    </div>
                    <span class="badge {{ $order->status === 'completed' ? 'badge-success' : ($order->status === 'paid' ? 'badge-info' : 'badge-warning') }}">
                        {{ $order->status === 'completed' ? 'Hoàn thành' : ($order->status === 'paid' ? 'Đã thanh toán' : 'Chờ thanh toán') }}
                    </span>
                </div>

                <div class="os-info">
                    <div class="os-info-item">
                        <div class="os-info-label">Gói thời gian</div>
                        <div class="os-info-value">UnlockTool • {{ $packageName }}</div>
                    </div>
                    <div class="os-info-item">
                        <div class="os-info-label">Số tiền thanh toán</div>
                        <div class="os-info-value mono-num" style="color:var(--cta);">{{ $formattedAmount }}</div>
                    </div>
                </div>

                @if($rentalStart && $rentalEnd)
                    <div class="os-rental-period">
                        <div class="os-rental-row">
                            <span class="os-rental-label"><span class="os-dot start"></span> Bắt đầu thuê</span>
                            <span class="os-rental-value">{{ $rentalStart }}</span>
                        </div>
                        <div class="os-rental-row">
                            <span class="os-rental-label"><span class="os-dot end"></span> Hết hạn lúc</span>
                            <span class="os-rental-value">{{ $rentalEnd }}</span>
                        </div>
                    </div>
                @endif

                @if(in_array($order->status, ['paid', 'completed']) && $order->account)
                    @php
                        $canShowCredentials = !$order->account->is_available && !$order->account->password_changed && (!$timeRemaining || !$timeRemaining['expired']);
                    @endphp

                    @if($canShowCredentials)
                        <div class="os-credentials">
                            <div class="os-cred-header">
                                <i class="fas fa-key"></i>
                                <span>Thông tin đăng nhập UnlockTool của bạn</span>
                            </div>
                            <div class="os-cred-row">
                                <span class="os-cred-label">Tài khoản (Username)</span>
                                <div class="os-cred-value">
                                    <span>{{ $order->account->username }}</span>
                                    <button type="button" class="os-copy-btn" onclick="copyText(@json($order->account->username), this)">Sao chép</button>
                                </div>
                            </div>
                            <div class="os-cred-row">
                                <span class="os-cred-label">Mật khẩu (Password)</span>
                                <div class="os-cred-value">
                                    <span>{{ $order->account->password }}</span>
                                    <button type="button" class="os-copy-btn" onclick="copyText(@json($order->account->password), this)">Sao chép</button>
                                </div>
                            </div>
                        </div>
                    @elseif($timeRemaining && !$timeRemaining['expired'])
                        <div class="os-credentials warn">
                            <div class="os-cred-header">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Mật khẩu đã được cập nhật bảo mật</span>
                            </div>
                            <div class="os-cred-row">
                                <span class="os-cred-label">Tài khoản (Username)</span>
                                <div class="os-cred-value">
                                    <span>{{ $order->account->username }}</span>
                                    <button type="button" class="os-copy-btn" onclick="copyText(@json($order->account->username), this)">Sao chép</button>
                                </div>
                            </div>
                            <div class="os-cred-row">
                                <span class="os-cred-label">Mật khẩu (Password)</span>
                                <div class="os-cred-value" style="color:var(--warning);">••••••••</div>
                            </div>
                            <div style="padding: 12px 16px; background: var(--white); font-size: 13px; color: var(--gray-600);">
                                Bạn vẫn còn thời hạn thuê — vui lòng nhắn <a href="https://zalo.me/0777333763" target="_blank" rel="noopener" style="font-weight:700;">Zalo 0777 333 763</a> để nhận mật khẩu mới ngay lập tức.
                            </div>
                        </div>
                    @else
                        <div class="os-credentials expired">
                            <div class="os-cred-header">
                                <i class="fas fa-lock"></i>
                                <span>Phiên thuê đã kết thúc</span>
                            </div>
                            <div class="os-cred-row">
                                <span class="os-cred-label">Tài khoản</span>
                                <div class="os-cred-value">{{ $order->account->username }}</div>
                            </div>
                            <div class="os-cred-row">
                                <span class="os-cred-label">Mật khẩu</span>
                                <div class="os-cred-value" style="color:var(--danger);">Đã thu hồi sau khi hết giờ</div>
                            </div>
                        </div>
                    @endif

                    @if($timeRemaining && !$timeRemaining['expired'])
                        <div class="os-countdown">
                            <div class="os-countdown-label">Thời gian sử dụng còn lại</div>
                            <div class="os-countdown-value" id="countdown" data-expire="{{ $timeRemaining['timestamp'] }}">{{ $timeRemaining['text'] }}</div>
                        </div>
                    @elseif($timeRemaining && $timeRemaining['expired'])
                        <div class="os-countdown" style="background:var(--danger-50); border-color:var(--danger-200);">
                            <div class="os-countdown-label" style="color:var(--danger);">Trạng thái gói thuê</div>
                            <div class="os-countdown-expired">Đã hết hạn</div>
                        </div>
                    @endif

                @elseif(in_array($order->status, ['paid', 'completed']) && !$order->account)
                    <div class="os-state-box">
                        <div class="os-spinner"></div>
                        <h4>Đã nhận thanh toán — Đang cấp tài khoản tự động</h4>
                        <p>Trang sẽ tự động hiển thị thông tin ngay khi hoàn tất cấp phát.<br>Nếu quá 30 giây, vui lòng nhắn Zalo <strong class="mono-num">0777 333 763</strong> để được hỗ trợ ngay.</p>
                        <button type="button" class="btn btn-primary btn-sm" onclick="location.reload()">Tải lại trang</button>
                    </div>

                @elseif($order->status === 'pending')
                    <div class="os-state-box">
                        <div class="os-spinner"></div>
                        <h4>Đơn hàng đang chờ thanh toán</h4>
                        <p>Hệ thống tự động kích hoạt ngay sau khi nhận chuyển khoản đúng nội dung <strong class="mono-num">{{ $order->tracking_code }}</strong>.</p>
                        <a href="{{ route('checkout.payment', ['code' => $order->tracking_code]) }}" class="btn btn-primary">
                            Mở lại mã VietQR để thanh toán →
                        </a>
                    </div>
                @endif

                <div class="os-actions">
                    <a href="{{ route('home') }}" class="os-btn-home">← Về trang chủ</a>
                    <a href="https://zalo.me/0777333763" target="_blank" rel="noopener" class="os-btn-contact">Hỗ trợ kỹ thuật Zalo</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateCountdown() {
    var el = document.getElementById('countdown');
    if (!el) return;
    var expireMs = parseInt(el.getAttribute('data-expire'), 10) * 1000;
    var diff = expireMs - Date.now();
    if (diff <= 0) {
        el.textContent = 'Đã hết hạn';
        el.className = 'os-countdown-expired';
        return;
    }
    var h = Math.floor(diff / 3600000);
    var m = Math.floor((diff % 3600000) / 60000);
    var s = Math.floor((diff % 60000) / 1000);
    el.textContent = (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
}
setInterval(updateCountdown, 1000);

function copyText(text, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(String(text)).then(function () {
            markCopied(btn);
        });
    } else {
        var ta = document.createElement('textarea');
        ta.value = String(text);
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        markCopied(btn);
    }
}

function markCopied(btn) {
    if (!btn) return;
    btn.classList.add('copied');
    btn.textContent = 'Đã chép';
    setTimeout(function () {
        btn.classList.remove('copied');
        btn.textContent = 'Sao chép';
    }, 2000);
}

@if(isset($order))
if (window.history && window.history.replaceState && window.location.search.indexOf('_t=') !== -1) {
    try {
        var cleanUrl = new URL(window.location.href);
        cleanUrl.searchParams.delete('_t');
        window.history.replaceState({}, document.title, cleanUrl.pathname + cleanUrl.search);
    } catch (e) {}
}
@endif

@if(isset($order) && ($order->status === 'pending' || (in_array($order->status, ['paid', 'completed']) && !$order->account)))
(function () {
    var trackingCode = @json($order->tracking_code);
    var initialStatus = @json($order->status);
    var prefix = window.location.pathname.indexOf('/public/') === 0 ? '/public' : '';
    var checkBasePath = prefix + '/api/check-payment/' + encodeURIComponent(trackingCode);
    var statusBasePath = prefix + '/order-status';
    var isRedirecting = false;
    var isChecking = false;

    function checkOrderNow() {
        if (isRedirecting || isChecking) return;
        isChecking = true;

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
                if (!data || isRedirecting) return;
                if (data.status === 'paid' && (data.username || data.has_account || initialStatus === 'pending')) {
                    isRedirecting = true;
                    clearInterval(pollInterval);
                    window.location.replace(statusBasePath + '?orderCode=' + encodeURIComponent(trackingCode) + '&_t=' + Date.now());
                }
            })
            .catch(function () {})
            .finally(function () {
                isChecking = false;
            });
    }

    var pollInterval = setInterval(checkOrderNow, 2000);
    setTimeout(checkOrderNow, 900);

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            checkOrderNow();
        }
    });
    window.addEventListener('focus', checkOrderNow);
})();
@endif
</script>
@endsection
