@extends('admin.layouts.app')
@section('title', 'Quản Lý Đơn Hàng')
@section('page-title', 'Quản Lý Đơn Hàng')

@section('content')
@if(session('reassigned_credentials'))
@php $rc = session('reassigned_credentials'); @endphp
<div style="margin-bottom:14px; padding:12px 16px; border-radius:12px; background:rgba(16,185,129,0.12); border:1px solid rgba(16,185,129,0.35); display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
    <div style="font-size:13px; color:var(--text-primary,#f1f5f9);">
        <strong style="color:#10b981;">✅ Đã đổi TK đơn {{ $rc['tracking_code'] }}:</strong>
        <code style="margin-left:6px; padding:3px 8px; border-radius:6px; background:var(--bg-primary,#0f172a); font-weight:700;">🔑 {{ $rc['username'] }} / 🔒 {{ $rc['password'] }}</code>
        @if(!empty($rc['old_username']) && !empty($rc['cooldown_until']))
            <span style="margin-left:8px; font-size:12px; color:#f59e0b;">(Acc cũ {{ $rc['old_username'] }} hẹn mở lúc {{ $rc['cooldown_until'] }})</span>
        @endif
    </div>
    <button type="button" onclick="copyZaloCredentials(@js($rc['username']), @js($rc['password']), this)"
        style="padding:7px 14px; border-radius:8px; border:none; background:#10b981; color:#fff; font-weight:700; font-size:12.5px; cursor:pointer; white-space:nowrap;">
        📋 Copy gửi Zalo
    </button>
</div>
@endif

<div class="filter-bar">
    <form action="{{ route('admin.orders') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <input type="text" name="search" class="form-input" placeholder="Tìm mã đơn hàng..." value="{{ request('search') }}" style="width: 200px;">
        <select name="status" class="form-select" style="width: 180px;">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý ({{ $statusCounts['pending'] ?? 0 }})</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Đã thanh toán ({{ $statusCounts['paid'] ?? 0 }})</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành ({{ $statusCounts['completed'] ?? 0 }})</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy ({{ $statusCounts['cancelled'] ?? 0 }})</option>
        </select>
        <input type="text" name="account" class="form-input" placeholder="Tên tài khoản cấp..." value="{{ request('account') }}" style="width: 200px;">
        <button type="submit" class="btn btn-primary">Lọc</button>
        <a href="{{ route('admin.orders') }}" class="btn btn-secondary">Đặt lại</a>
    </form>
</div>

<div class="admin-card">
    <div style="overflow-x: auto;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mã đơn</th>
                <th>Dịch vụ</th>
                <th>Thời gian</th>
                <th>Số tiền</th>
                <th>Trạng thái</th>
                <th>Tài khoản cấp</th>
                <th>Ngày tạo</th>
                <th>Người thuê</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td style="color: var(--text-dimmed);">#{{ $order->id }}</td>
                <td><strong>{{ $order->tracking_code }}</strong></td>
                <td>
                    <span style="color: #3b82f6; font-weight: 600;">Unlocktool</span>
                </td>
                <td>{{ $order->hours }} giờ</td>
                <td>
                    <span style="color: #10b981; font-weight: 700;">{{ number_format($order->amount, 0, ',', '.') }}đ</span>
                </td>
                <td>
                    @if($order->status === 'pending')
                        <span class="badge badge-pending">Chờ xử lý</span>
                    @elseif($order->status === 'paid')
                        <span class="badge badge-paid">Đã thanh toán</span>
                    @elseif($order->status === 'completed')
                        <span class="badge badge-completed">Hoàn thành</span>
                    @else
                        <span class="badge badge-cancelled">{{ $order->status }}</span>
                    @endif
                </td>
                <td style="font-size: 13px;">
                    @if($order->account)
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <div>
                                <div style="color: #3b82f6; font-weight: 600;">
                                    🔑 {{ $order->account->username }}
                                </div>
                                <div style="color: var(--text-muted); font-family: monospace; font-size: 11px;">
                                    🔒 {{ $order->assigned_password ?? $order->account->password }}
                                </div>
                            </div>
                            @if(in_array($order->status, ['paid', 'completed']))
                            <button type="button" onclick="openReassignModal({{ $order->id }}, '{{ $order->tracking_code }}')"
                                title="Đổi tài khoản"
                                style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 6px; padding: 4px 6px; cursor: pointer; font-size: 12px; line-height: 1; color: var(--text-muted); flex-shrink: 0; transition: all 0.15s;">
                                🔄
                            </button>
                            @endif
                        </div>
                    @elseif(in_array($order->status, ['paid', 'completed']))
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span style="color: #f59e0b;">⚠️ Chưa gán</span>
                            <button type="button" onclick="openReassignModal({{ $order->id }}, '{{ $order->tracking_code }}')"
                                title="Gán tài khoản"
                                style="background: rgba(245,158,11,0.15); border: 1px solid rgba(245,158,11,0.3); border-radius: 6px; padding: 4px 6px; cursor: pointer; font-size: 12px; line-height: 1; color: #f59e0b; flex-shrink: 0;">
                                ➕
                            </button>
                        </div>
                    @else
                        <span style="color: var(--text-dimmed);">—</span>
                    @endif
                </td>
                <td style="white-space: nowrap;">{{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                <td>
                    @if($order->ip_address)
                        <span style="font-size: 12px; font-family: monospace; color: var(--text-muted);">{{ $order->ip_address }}</span>
                    @else
                        <span style="color: var(--text-dimmed);">—</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <select name="status" class="form-select" style="width: 130px; font-size: 12px; padding: 6px 8px;" onchange="this.form.submit()">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                        </form>
                        @if($order->account && in_array($order->status, ['paid', 'completed']))
                        <button type="button" onclick="openReissueModal({{ $order->id }}, '{{ $order->tracking_code }}', '{{ $order->account->username }}', '{{ $order->account->password }}')" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; border: none; padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; cursor: pointer; white-space: nowrap;" title="Cấp lại mật khẩu">
                            🔄 Cấp MK
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center; color: #64748b; padding: 40px;">Không tìm thấy đơn hàng nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@if($orders->hasPages())
<div class="pagination">{{ $orders->links() }}</div>
@endif

{{-- Reissue Password Modal --}}
<div id="reissue-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center; padding:20px;">
    <div style="background: var(--card-bg, #1e293b); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 28px; max-width: 440px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 1.1rem; color: #f59e0b;">🔄 Cấp lại mật khẩu</h3>
            <button onclick="closeReissueModal()" style="background: none; border: none; color: rgba(255,255,255,0.5); font-size: 1.3rem; cursor: pointer;">&times;</button>
        </div>
        <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 12px 16px; margin-bottom: 16px;">
            <div style="font-size: 0.78rem; color: rgba(255,255,255,0.4); margin-bottom: 4px;">Đơn hàng</div>
            <div style="font-weight: 700; color: #fff;" id="reissue-order-code"></div>
            <div style="font-size: 0.85rem; color: #3b82f6; margin-top: 4px;" id="reissue-account-name"></div>
        </div>
        <form id="reissue-form" method="POST">
            @csrf
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.82rem; color: rgba(255,255,255,0.6); font-weight: 600; margin-bottom: 6px;">Mật khẩu mới <span style="color: #ef4444;">*</span></label>
                <input type="text" name="new_password" id="reissue-password" required class="form-input" style="width: 100%; font-family: monospace; font-size: 0.95rem;" placeholder="Nhập mật khẩu mới...">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.82rem; color: rgba(255,255,255,0.6); font-weight: 600; margin-bottom: 6px;">Gia hạn thêm (giờ) <span style="color: rgba(255,255,255,0.3); font-weight: 400;">— tuỳ chọn</span></label>
                <input type="number" name="extend_hours" class="form-input" style="width: 100%;" min="0" value="0" placeholder="0 = không gia hạn">
                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.35); margin-top: 4px;">Nếu đơn đã hết hạn, thời gian tính từ bây giờ + số giờ nhập.</div>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="closeReissueModal()" style="flex: 1; padding: 12px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: rgba(255,255,255,0.6); font-weight: 600; cursor: pointer; font-size: 0.88rem;">Huỷ</button>
                <button type="submit" style="flex: 1; padding: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); border: none; border-radius: 10px; color: #fff; font-weight: 700; cursor: pointer; font-size: 0.88rem; box-shadow: 0 4px 12px rgba(245,158,11,0.3);">✓ Cấp lại</button>
            </div>
        </form>
    </div>
</div>

{{-- Reassign Account Modal (Compact — Identical UI/UX to ThueTaiKhoan) --}}
<div id="reassignModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.65); z-index:10000; align-items:center; justify-content:center; padding:12px; box-sizing:border-box;">
    <div style="background: var(--bg-secondary, #1e293b); color: var(--text-primary, #f1f5f9); border: 1px solid var(--border-color, rgba(255,255,255,0.12)); border-radius: 14px; width: 460px; max-width: 100%; max-height: 92vh; overflow-y: auto; box-shadow: 0 22px 50px rgba(0,0,0,0.5);">
        {{-- Header --}}
        <div style="padding: 13px 16px; border-bottom: 1px solid var(--border-color, rgba(255,255,255,0.08)); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0; font-size: 15px; color: var(--text-primary, #f1f5f9);">🔄 Đổi tài khoản</h3>
                <p style="margin: 2px 0 0; font-size: 12px; color: var(--text-dimmed, #64748b);" id="reassignOrderInfo"></p>
            </div>
            <button onclick="closeReassignModal()" style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--text-dimmed, #94a3b8); padding: 4px;">✕</button>
        </div>

        {{-- Body --}}
        <div style="padding: 14px 16px;">
            {{-- Tab buttons --}}
            <div style="display: flex; gap: 6px; margin-bottom: 12px;">
                <button type="button" onclick="switchReassignTab('select')" id="tabSelect"
                    style="flex: 1; padding: 8px; border: 1.5px solid #3b82f6; background: rgba(59,130,246,0.14); color: #3b82f6; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 12.5px;">
                    📋 Chọn từ kho
                </button>
                <button type="button" onclick="switchReassignTab('custom')" id="tabCustom"
                    style="flex: 1; padding: 8px; border: 1.5px solid var(--border-color, rgba(255,255,255,0.12)); background: transparent; color: var(--text-dimmed, #64748b); border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 12.5px;">
                    ✏️ Nhập thủ công
                </button>
            </div>

            {{-- Old Account Compact Manual Cooldown Box --}}
            <div id="oldAccountCooldownBox" style="display:none; margin-bottom:12px; padding:10px 12px; border-radius:10px; background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.32);">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap;">
                    <span style="font-size:12px; font-weight:700; color:#f59e0b;">
                        ⏳ Hẹn giờ acc cũ <strong id="oldAccountNameLabel" style="color:var(--text-primary,#f1f5f9);"></strong>:
                    </span>
                    <div style="display:inline-flex; align-items:center; gap:6px;">
                        <input type="number" id="cdHoursInput" min="0" max="168" value="0" onfocus="this.select()" oninput="updateCooldownPreview()"
                            style="width:48px; padding:5px 6px; border:1px solid var(--border-color,#475569); border-radius:6px; background:var(--bg-primary,#0f172a); color:var(--text-primary,#f1f5f9); font-weight:700; font-size:13px; text-align:center;">
                        <span style="font-size:12px; font-weight:600;">giờ</span>
                        <input type="number" id="cdMinutesInput" min="0" max="59" value="0" onfocus="this.select()" oninput="updateCooldownPreview()"
                            style="width:48px; padding:5px 6px; border:1px solid var(--border-color,#475569); border-radius:6px; background:var(--bg-primary,#0f172a); color:var(--text-primary,#f1f5f9); font-weight:700; font-size:13px; text-align:center;">
                        <span style="font-size:12px; font-weight:600;">phút</span>
                    </div>
                </div>

                <div id="cdUnlockPreview" style="font-size:11.5px; font-weight:600; color:#f59e0b; margin:6px 0;"></div>

                <div style="display:flex; flex-wrap:wrap; gap:6px 14px; padding-top:6px; border-top:1px dashed rgba(245,158,11,0.28); font-size:11.5px;">
                    <label style="display:inline-flex; align-items:center; gap:5px; cursor:pointer;">
                        <input type="checkbox" id="cdRequireRotation" checked onchange="updateCooldownPreview()" style="accent-color:#3b82f6;">
                        <span>Đưa vào <strong>🔑 Đổi Pass</strong></span>
                    </label>
                    <label id="cdResetTimeWrap" style="display:inline-flex; align-items:center; gap:5px; cursor:pointer;">
                        <input type="checkbox" id="cdResetRentalTime" checked style="accent-color:#3b82f6;">
                        <span>Tính lại giờ thuê từ lúc đổi</span>
                    </label>
                </div>
            </div>

            {{-- Tab 1: Select from available accounts --}}
            <div id="panelSelect">
                <div id="accountsLoading" style="text-align: center; padding: 20px; color: var(--text-dimmed, #64748b);">
                    ⏳ Đang tải danh sách tài khoản...
                </div>
                <div id="accountsList" style="display: none;">
                    <p style="margin: 0 0 10px; font-size: 12.5px; color: var(--text-muted, #94a3b8);">
                        <strong id="accountsCount" style="color:#10b981;"></strong> tài khoản <strong style="color: #3b82f6;">Unlocktool</strong> đang rảnh (xếp nghỉ lâu nhất lên đầu):
                    </p>
                    <form id="reassignSelectForm" method="POST" onsubmit="syncCooldownHiddenInputs(this, 'select')">
                        @csrf
                        <input type="hidden" name="cooldown_hours" value="0">
                        <input type="hidden" name="cooldown_minutes" value="0">
                        <input type="hidden" name="require_password_rotation" value="1">
                        <input type="hidden" name="reset_rental_time" value="1">
                        <div id="accountsRadioList" style="max-height: 250px; overflow-y: auto; border: 1px solid var(--border-color, rgba(255,255,255,0.1)); border-radius: 10px;"></div>
                        <button type="submit" style="width: 100%; margin-top: 14px; padding: 11px; background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; border: none; border-radius: 9px; font-weight: 700; font-size: 14px; cursor: pointer;">
                            ✅ Xác nhận đổi & Copy TK gửi khách
                        </button>
                    </form>
                </div>
                <div id="accountsEmpty" style="display: none; text-align: center; padding: 20px;">
                    <p style="color: #f59e0b; font-weight: 600;">⚠️ Không có tài khoản nào đang rảnh</p>
                    <p style="color: var(--text-dimmed, #64748b); font-size: 13px;">Chuyển sang tab "Nhập thủ công" để nhập tài khoản</p>
                </div>
            </div>

            {{-- Tab 2: Custom input --}}
            <div id="panelCustom" style="display: none;">
                <form id="reassignCustomForm" method="POST" onsubmit="syncCooldownHiddenInputs(this, 'custom')">
                    @csrf
                    <input type="hidden" name="cooldown_hours" value="0">
                    <input type="hidden" name="cooldown_minutes" value="0">
                    <input type="hidden" name="require_password_rotation" value="1">
                    <input type="hidden" name="reset_rental_time" value="1">
                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-weight: 600; color: var(--text-muted, #94a3b8); margin-bottom: 6px; font-size: 13px;">Tên tài khoản</label>
                        <input type="text" name="custom_username" id="customUsernameInput" required placeholder="VD: Maiquyen05"
                            class="form-input" style="width: 100%; font-size: 14px;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 600; color: var(--text-muted, #94a3b8); margin-bottom: 6px; font-size: 13px;">Mật khẩu</label>
                        <input type="text" name="custom_password" id="customPasswordInput" required placeholder="VD: Unlock123"
                            class="form-input" style="width: 100%; font-size: 14px; font-family: monospace;">
                    </div>
                    <button type="submit" style="width: 100%; padding: 11px; background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; border-radius: 9px; font-weight: 700; font-size: 14px; cursor: pointer;">
                        ✅ Xác nhận cập nhật & Copy TK
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const ADMIN_ORDERS_BASE_URL = @json(url('/admin/orders'));

// === Reissue Password Modal ===
function openReissueModal(orderId, orderCode, accountName, currentPassword) {
    document.getElementById('reissue-order-code').textContent = orderCode;
    document.getElementById('reissue-account-name').textContent = '🔑 ' + accountName;
    document.getElementById('reissue-password').value = currentPassword;
    document.getElementById('reissue-form').action = ADMIN_ORDERS_BASE_URL + '/' + orderId + '/reissue-password';
    var modal = document.getElementById('reissue-modal');
    modal.style.display = 'flex';
    setTimeout(function() { document.getElementById('reissue-password').select(); }, 100);
}
function closeReissueModal() {
    document.getElementById('reissue-modal').style.display = 'none';
}
document.getElementById('reissue-modal').addEventListener('click', function(e) {
    if (e.target === this) closeReissueModal();
});

// === Reassign Account Modal ===
let currentReassignOrderId = null;
let currentOrderHasOldAccount = false;

function copyZaloCredentials(username, password, btn) {
    const text = `🔑 ${username}\n🔒 ${password}`;
    navigator.clipboard.writeText(text).then(() => {
        if (btn) {
            const orig = btn.innerHTML;
            btn.innerHTML = '✅ Đã copy gửi Zalo!';
            setTimeout(() => { btn.innerHTML = orig; }, 1800);
        }
    }).catch(() => {});
}

function getCooldownTotalMinutes() {
    if (!currentOrderHasOldAccount) return 0;
    const h = Math.max(0, parseInt(document.getElementById('cdHoursInput')?.value || '0', 10) || 0);
    const m = Math.max(0, parseInt(document.getElementById('cdMinutesInput')?.value || '0', 10) || 0);
    return (h * 60) + m;
}

function setCooldownMinutes(totalMins) {
    document.getElementById('cdHoursInput').value = Math.floor(totalMins / 60);
    document.getElementById('cdMinutesInput').value = totalMins % 60;
    updateCooldownPreview();
}

function updateCooldownPreview() {
    const preview = document.getElementById('cdUnlockPreview');
    if (!preview) return;
    const total = getCooldownTotalMinutes();
    const rotate = document.getElementById('cdRequireRotation')?.checked;
    if (total > 0) {
        const target = new Date(Date.now() + total * 60000);
        const hh = String(target.getHours()).padStart(2, '0');
        const mm = String(target.getMinutes()).padStart(2, '0');
        const h = Math.floor(total / 60);
        const m = total % 60;
        const dur = h > 0 ? (m > 0 ? `${h}h ${m}p` : `${h}h`) : `${m}p`;
        preview.style.color = '#f59e0b';
        preview.textContent = `➔ Khóa ${dur} • Tự mở lúc ${hh}:${mm}${rotate ? ' (sau khi đổi pass)' : ''}`;
    } else if (rotate) {
        preview.style.color = '#3b82f6';
        preview.textContent = '➔ Không hẹn giờ • Khóa tạm chờ đổi pass xong mở bán ngay';
    } else {
        preview.style.color = '#10b981';
        preview.textContent = '➔ Trả thẳng acc cũ về Chờ thuê ngay';
    }
}

function syncCooldownHiddenInputs(form, mode) {
    const h = currentOrderHasOldAccount ? (parseInt(document.getElementById('cdHoursInput')?.value || '0', 10) || 0) : 0;
    const m = currentOrderHasOldAccount ? (parseInt(document.getElementById('cdMinutesInput')?.value || '0', 10) || 0) : 0;
    const rot = currentOrderHasOldAccount && document.getElementById('cdRequireRotation')?.checked ? '1' : '0';
    const rst = currentOrderHasOldAccount && document.getElementById('cdResetRentalTime')?.checked ? '1' : '0';

    form.querySelector('input[name="cooldown_hours"]').value = Math.max(0, h);
    form.querySelector('input[name="cooldown_minutes"]').value = Math.max(0, m);
    form.querySelector('input[name="require_password_rotation"]').value = rot;
    form.querySelector('input[name="reset_rental_time"]').value = rst;

    try {
        if (mode === 'select') {
            const checked = form.querySelector('input[name="account_id"]:checked');
            if (checked && checked.dataset.username && checked.dataset.password) {
                navigator.clipboard.writeText(`🔑 ${checked.dataset.username}\n🔒 ${checked.dataset.password}`).catch(() => {});
            }
        } else {
            const u = document.getElementById('customUsernameInput')?.value?.trim();
            const p = document.getElementById('customPasswordInput')?.value?.trim();
            if (u && p) {
                navigator.clipboard.writeText(`🔑 ${u}\n🔒 ${p}`).catch(() => {});
            }
        }
    } catch (e) {}
}

function escapeAttr(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function openReassignModal(orderId, trackingCode) {
    currentReassignOrderId = orderId;
    currentOrderHasOldAccount = false;
    document.getElementById('reassignOrderInfo').textContent = 'Đơn #' + orderId + ' — ' + trackingCode;
    document.getElementById('reassignModal').style.display = 'flex';
    document.getElementById('reassignSelectForm').action = ADMIN_ORDERS_BASE_URL + '/' + orderId + '/reassign-account';
    document.getElementById('reassignCustomForm').action = ADMIN_ORDERS_BASE_URL + '/' + orderId + '/reassign-account';
    document.getElementById('oldAccountCooldownBox').style.display = 'none';

    switchReassignTab('select');
    loadAvailableAccounts(orderId);
}

function closeReassignModal() {
    document.getElementById('reassignModal').style.display = 'none';
    currentReassignOrderId = null;
}

function switchReassignTab(tab) {
    const tabSelect = document.getElementById('tabSelect');
    const tabCustom = document.getElementById('tabCustom');
    const panelSelect = document.getElementById('panelSelect');
    const panelCustom = document.getElementById('panelCustom');

    if (tab === 'select') {
        tabSelect.style.borderColor = '#3b82f6';
        tabSelect.style.background = 'rgba(59,130,246,0.14)';
        tabSelect.style.color = '#3b82f6';
        tabCustom.style.borderColor = 'var(--border-color, rgba(255,255,255,0.12))';
        tabCustom.style.background = 'transparent';
        tabCustom.style.color = 'var(--text-dimmed, #64748b)';
        panelSelect.style.display = 'block';
        panelCustom.style.display = 'none';
    } else {
        tabCustom.style.borderColor = '#10b981';
        tabCustom.style.background = 'rgba(16,185,129,0.14)';
        tabCustom.style.color = '#10b981';
        tabSelect.style.borderColor = 'var(--border-color, rgba(255,255,255,0.12))';
        tabSelect.style.background = 'transparent';
        tabSelect.style.color = 'var(--text-dimmed, #64748b)';
        panelSelect.style.display = 'none';
        panelCustom.style.display = 'block';
    }
}

function loadAvailableAccounts(orderId) {
    const loading = document.getElementById('accountsLoading');
    const list = document.getElementById('accountsList');
    const empty = document.getElementById('accountsEmpty');

    loading.style.display = 'block';
    list.style.display = 'none';
    empty.style.display = 'none';

    fetch(ADMIN_ORDERS_BASE_URL + '/' + orderId + '/available-accounts')
        .then(r => r.json())
        .then(data => {
            loading.style.display = 'none';

            currentOrderHasOldAccount = Boolean(data.has_old_account);
            const cdBox = document.getElementById('oldAccountCooldownBox');
            if (currentOrderHasOldAccount) {
                cdBox.style.display = 'block';
                document.getElementById('oldAccountNameLabel').textContent = data.current_username ? `(${data.current_username})` : '';
                document.getElementById('cdRequireRotation').checked = true;
                document.getElementById('cdResetRentalTime').checked = true;
                setCooldownMinutes(0);
            } else {
                cdBox.style.display = 'none';
            }

            if (data.accounts.length === 0) {
                empty.style.display = 'block';
                return;
            }

            list.style.display = 'block';
            document.getElementById('accountsCount').textContent = data.accounts.length;

            const radioList = document.getElementById('accountsRadioList');
            radioList.innerHTML = data.accounts.map((acc, i) => {
                const safe = acc.idle_safe !== false;
                const badgeBg = safe ? 'rgba(16,185,129,0.14)' : 'rgba(245,158,11,0.16)';
                const badgeColor = safe ? '#10b981' : '#f59e0b';
                const badgeIcon = safe ? '🟢' : '🟡';
                const idleText = acc.never_rented
                    ? 'Chưa thuê'
                    : (acc.idle_label ? `Nghỉ ${acc.idle_label}` : 'Sẵn sàng');
                return `
                <label style="display:flex; align-items:center; padding:10px 14px; border-bottom:1px solid var(--border-color, rgba(255,255,255,0.06)); cursor:pointer; gap:10px; transition:background 0.15s;"
                    onmouseover="this.style.background='var(--bg-hover, rgba(255,255,255,0.05))'" onmouseout="this.style.background='transparent'">
                    <input type="radio" name="account_id" value="${acc.id}" data-username="${escapeAttr(acc.username)}" data-password="${escapeAttr(acc.password)}" ${i === 0 ? 'checked' : ''}
                        style="accent-color:#3b82f6; width:16px; height:16px; flex-shrink:0;">
                    <div style="flex:1; min-width:0;">
                        <div style="font-weight:700; color:var(--text-primary, #f1f5f9); font-size:13px;">${escapeAttr(acc.username)}</div>
                        <div style="color:var(--text-dimmed, #64748b); font-family:monospace; font-size:11.5px;">🔒 ${escapeAttr(acc.password)}</div>
                    </div>
                    <span style="padding:3px 8px; border-radius:999px; background:${badgeBg}; color:${badgeColor}; font-size:11px; font-weight:700; white-space:nowrap;">
                        ${badgeIcon} ${escapeAttr(idleText)}
                    </span>
                    <span style="font-size:11px; color:var(--text-dimmed, #64748b);">#${acc.id}</span>
                </label>
            `;
            }).join('');
        })
        .catch(err => {
            loading.style.display = 'none';
            empty.style.display = 'block';
            console.error('Load accounts error:', err);
        });
}

// Close modals on backdrop click
document.getElementById('reassignModal').addEventListener('click', function(e) {
    if (e.target === this) closeReassignModal();
});

// Close modals on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeReissueModal();
        closeReassignModal();
    }
});
</script>
@endsection
