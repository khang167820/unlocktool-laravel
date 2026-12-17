@extends('admin.layouts.app')

@section('title', 'Quản lý Tài khoản')
@section('page-title', 'Quản lý Tài khoản')

@section('content')
<style>
    /* ============================================
       ADMIN ACCOUNTS - Premium Modern Design
       (Matching thuetaikhoan.net)
       ============================================ */
    
    /* Stats Cards */
    .acc-stats { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
    .acc-stat-item { 
        background: #fff; 
        border-radius: 12px; 
        padding: 16px 24px; 
        min-width: 140px; 
        border-left: 4px solid;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .acc-stat-item.total { border-color: #3b82f6; }
    .acc-stat-item.available { border-color: #10b981; }
    .acc-stat-item.renting { border-color: #f97316; }
    .acc-stat-item.expired { border-color: #ef4444; }
    .acc-stat-item.cooldown { border-color: #8b5cf6; }
    .acc-stat-label { font-size: 12px; color: #64748b; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
    .acc-stat-value { font-size: 32px; font-weight: 800; }
    .acc-stat-item.total .acc-stat-value { color: #3b82f6; }
    .acc-stat-item.available .acc-stat-value { color: #10b981; }
    .acc-stat-item.renting .acc-stat-value { color: #f97316; }
    .acc-stat-item.expired .acc-stat-value { color: #ef4444; }
    .acc-stat-item.cooldown .acc-stat-value { color: #7c3aed; }
    
    /* Add Form - Clean Design */
    .add-form { 
        background: #fff; 
        border-radius: 12px; 
        padding: 20px; 
        margin-bottom: 24px; 
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .add-form-grid { display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap; }
    .add-form-field { flex: 1; min-width: 150px; }
    .add-form-field label { 
        display: block; 
        font-size: 12px; 
        color: #64748b; 
        margin-bottom: 6px; 
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .add-form-field input { 
        width: 100%; 
        padding: 10px 14px; 
        border: 2px solid #e2e8f0; 
        border-radius: 8px; 
        font-size: 14px;
        transition: all 0.2s;
    }
    .add-form-field input:focus { 
        outline: none; 
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    .add-form-field input[readonly] {
        background: #f1f5f9;
        color: #64748b;
    }
    .btn-add {
        padding: 10px 24px;
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59,130,246,0.3);
    }
    
    /* Action Bar */
    .action-bar { 
        display: flex; 
        gap: 12px; 
        margin-bottom: 16px; 
        align-items: center; 
        justify-content: space-between; 
        flex-wrap: wrap;
    }
    .action-bar-left { 
        font-size: 14px; 
        color: #64748b;
        font-weight: 500;
    }
    .action-bar-right { display: flex; gap: 10px; flex-wrap: wrap; }
    .action-btn { 
        padding: 10px 16px; 
        border-radius: 8px; 
        font-size: 13px; 
        font-weight: 600; 
        border: none; 
        cursor: pointer; 
        display: inline-flex; 
        align-items: center; 
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .action-btn.blue { background: #3b82f6; color: #fff; }
    .action-btn.blue:hover { background: #2563eb; }
    .action-btn.red { background: #ef4444; color: #fff; }
    .action-btn.red:hover { background: #dc2626; }
    
    /* Table - Modern Style */
    .acc-table { 
        width: 100%; 
        border-collapse: collapse; 
        background: #fff; 
        border-radius: 12px; 
        overflow: hidden;
    }
    .acc-table thead { background: #f8fafc; }
    .acc-table th { 
        padding: 14px 16px; 
        text-align: left; 
        font-size: 11px; 
        font-weight: 700; 
        color: #64748b; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0; 
    }
    .acc-table td { 
        padding: 14px 16px; 
        border-bottom: 1px solid #f1f5f9; 
        vertical-align: middle; 
    }
    .acc-table tr:hover { background: #fafbfc; }
    .acc-table tr:last-child td { border-bottom: none; }
    
    /* Account Info */
    .acc-username { 
        font-weight: 700; 
        color: #1e40af; 
        font-size: 14px;
        margin-bottom: 2px;
    }
    .acc-password { 
        font-size: 14px; 
        color: #1e40af; 
        font-weight: 700;
    }
    .acc-btns { display: flex; gap: 6px; margin-top: 8px; }
    .copy-btn { 
        padding: 5px 12px; 
        font-size: 11px; 
        font-weight: 600;
        border: 1px solid #e2e8f0; 
        background: #fff; 
        border-radius: 6px; 
        cursor: pointer;
        transition: all 0.2s;
    }
    .copy-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
    .edit-btn { 
        padding: 5px 12px; 
        font-size: 11px;
        font-weight: 600;
        border: none; 
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); 
        color: #fff; 
        border-radius: 6px; 
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
    }
    .edit-btn:hover { transform: translateY(-1px); }
    .timer-btn {
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 600;
        border: 1px solid #ddd6fe;
        background: #f5f3ff;
        color: #6d28d9;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .timer-btn:hover { background: #ede9fe; border-color: #c4b5fd; }
    
    /* Status Badges */
    .status-badge { 
        padding: 6px 14px; 
        border-radius: 6px; 
        font-size: 12px; 
        font-weight: 700; 
        display: inline-block;
        text-align: center;
        min-width: 80px;
    }
    .status-badge.renting { 
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); 
        color: #fff; 
    }
    .status-badge.available { 
        background: linear-gradient(135deg, #10b981 0%, #059669 100%); 
        color: #fff; 
    }
    .status-badge.expired { 
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); 
        color: #fff; 
    }
    .status-badge.cooldown {
        background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
        color: #fff;
    }
    .status-time { 
        font-size: 12px; 
        color: #10b981; 
        margin-top: 6px; 
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .status-time.expired { color: #ef4444; }
    
    /* Action Buttons */
    .action-btns { display: flex; flex-direction: column; gap: 6px; align-items: flex-start; }
    .toggle-btn { 
        padding: 7px 14px; 
        font-size: 11px; 
        font-weight: 700; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer;
        transition: all 0.2s;
    }
    .toggle-btn.green { 
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); 
        color: #fff; 
    }
    .toggle-btn.blue { 
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); 
        color: #fff; 
    }
    .toggle-btn:hover { transform: translateY(-1px); }
    .action-note { 
        font-size: 11px; 
        color: #94a3b8; 
        margin-top: 2px;
    }
    
    /* Countdown Animation */
    .countdown { font-weight: 700; }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    .countdown.urgent { animation: blink 1s infinite; color: #ef4444 !important; }
    
    /* Responsive */
    @media (max-width: 768px) {
        .acc-stats { gap: 8px; }
        .acc-stat-item { min-width: 100px; padding: 12px 16px; }
        .acc-stat-value { font-size: 24px; }
        .add-form-grid { flex-direction: column; }
        .add-form-field { min-width: 100%; }
        .acc-table { font-size: 12px; }
        .acc-table th, .acc-table td { padding: 10px 12px; }
    }
</style>

<!-- Stats -->
<div class="acc-stats">
    <div class="acc-stat-item total">
        <div class="acc-stat-label">Tổng Unlocktool</div>
        <div class="acc-stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="acc-stat-item available">
        <div class="acc-stat-label">Chờ thuê</div>
        <div class="acc-stat-value">{{ $stats['available'] }}</div>
    </div>
    <div class="acc-stat-item renting">
        <div class="acc-stat-label">Đang thuê</div>
        <div class="acc-stat-value">{{ $stats['renting'] }}</div>
    </div>
    <div class="acc-stat-item expired">
        <div class="acc-stat-label">Cần đổi mật khẩu</div>
        <div class="acc-stat-value">{{ $stats['needs_password'] ?? 0 }}</div>
    </div>
    @if(($stats['cooldown'] ?? 0) > 0)
    <div class="acc-stat-item cooldown">
        <div class="acc-stat-label">Hẹn giờ kẹt PC</div>
        <div class="acc-stat-value">{{ $stats['cooldown'] }}</div>
    </div>
    @endif
</div>

<!-- Add Form -->
<div class="add-form">
    <form action="{{ route('admin.accounts.add') }}" method="POST">
        @csrf
        <div class="add-form-grid">
            <div class="add-form-field">
                <label>Tên đăng nhập</label>
                <input type="text" name="username" required>
            </div>
            <div class="add-form-field">
                <label>Mật khẩu</label>
                <input type="text" name="password" required>
            </div>
            <div class="add-form-field">
                <label>Loại</label>
                <input type="text" value="Unlocktool" readonly>
            </div>
            <div class="add-form-field">
                <label>Ngày gia hạn</label>
                <input type="date" name="expires_at">
            </div>
            <div class="add-form-field">
                <label>Ghi chú</label>
                <input type="text" name="note">
            </div>
            <button type="submit" class="btn-add">+ Thêm</button>
        </div>
    </form>
</div>

<!-- Action Bar -->
<div class="action-bar">
    <div class="action-bar-left">
        Tổng {{ $stats['total'] }} tài khoản · <span style="color:#10b981">{{ $stats['available'] }} chờ thuê</span> · <span style="color:#f97316">{{ $stats['renting'] }} đang thuê</span>
    </div>
    <div class="action-bar-right">
        <a href="https://unlocktool.us" target="_blank" class="action-btn blue">🌐 Unlocktool.us</a>
        <button class="action-btn red" onclick="submitBatchToggle()" id="saveBtn">💾 Lưu trạng thái</button>
    </div>
</div>

<!-- Table -->
<div class="admin-card" style="padding: 0; overflow: hidden;">
    <table class="acc-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tài khoản / Mật khẩu</th>
                <th>Trạng thái & Thời gian</th>
                <th>Ghi chú</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($accounts as $account)
            <tr>
                <td style="color: #94a3b8; font-weight: 600;">{{ $account->id }}</td>
                <td>
                    @php
                        $accCooldownUntil = !empty($account->cooldown_until) ? \Carbon\Carbon::parse($account->cooldown_until) : null;
                        $isCoolingDown = !($account->is_available ?? false) && $accCooldownUntil && $accCooldownUntil->isFuture();
                        $accCooldownIso = $isCoolingDown ? $accCooldownUntil->toIso8601String() : '';
                    @endphp
                    <div class="acc-username">TK: {{ $account->username }}</div>
                    <div class="acc-password">MK: {{ $account->password }}</div>
                    <div class="acc-btns">
                        <button class="copy-btn" onclick="copyToClipboard('{{ $account->username }}\n{{ $account->password }}')">Copy</button>
                        <a href="{{ route('admin.accounts.edit', $account->id) }}" class="edit-btn">Sửa</a>
                        <button type="button" class="timer-btn" onclick="openAccountCooldownModal({{ $account->id }}, @js($account->username), @js($accCooldownIso))">⏱️ Hẹn giờ</button>
                    </div>
                </td>
                <td>
                    @if($account->is_available ?? false)
                        <span class="status-badge available">Chờ thuê</span>
                        @php
                            $idleSince = null;
                            if (isset($account->sorting_expires_at) && $account->sorting_expires_at) {
                                $lastExpired = \Carbon\Carbon::parse($account->sorting_expires_at);
                                if ($lastExpired->isPast()) {
                                    $idleSince = $lastExpired;
                                }
                            }
                            if (!$idleSince && isset($account->created_at)) {
                                $idleSince = \Carbon\Carbon::parse($account->created_at);
                            }
                        @endphp
                        @if($idleSince)
                            @php
                                $diff = $idleSince->diff(now());
                                $totalHours = ($diff->days * 24) + $diff->h;
                                $waitingTime = $totalHours . 'h ' . $diff->i . 'p';
                            @endphp
                            <div class="status-time idle-timer" style="color: #64748b; font-size: 11px;" data-since="{{ $idleSince->toIso8601String() }}">
                                ⏱️ {{ $waitingTime }}
                            </div>
                        @endif
                    @elseif($isCoolingDown)
                        <span class="status-badge cooldown" data-id="{{ $account->id }}" data-orig-class="cooldown" data-orig-label="⏳ Kẹt PC" onclick="toggleSelect(this)" style="cursor:pointer;" title="Bấm để chọn mở khóa thủ công">⏳ Kẹt PC</span>
                        <div class="cooldown-countdown status-time" style="color: #7c3aed; font-size: 11.5px;" data-cooldown="{{ $accCooldownUntil->toIso8601String() }}" data-time="{{ $accCooldownUntil->format('H:i') }}">
                            🔓 Mở {{ $accCooldownUntil->format('H:i') }}
                        </div>
                        <div style="font-size: 10.5px; margin-top: 3px; color: {{ ($account->password_changed ?? false) ? '#059669' : '#d97706' }}; font-weight: 600;">
                            {{ ($account->password_changed ?? false) ? '✅ Đã đổi pass • Đúng giờ tự mở' : '🔑 Chờ đổi pass' }}
                        </div>
                    @else
                        <span class="status-badge renting" data-id="{{ $account->id }}" data-orig-class="renting" data-orig-label="Đang thuê" onclick="toggleSelect(this)" style="cursor:pointer;">Đang thuê</span>
                        @if(isset($account->rental_expires_at) && $account->rental_expires_at)
                            @php
                                $expiresAt = \Carbon\Carbon::parse($account->rental_expires_at);
                                $isExpired = $expiresAt->isPast();
                            @endphp
                            <div class="countdown status-time {{ $isExpired ? '' : 'active' }}" data-expires="{{ $expiresAt->toIso8601String() }}">
                                {{ $isExpired ? '⚠️ HẾT HẠN' : '⏳ Đang tính...' }}
                            </div>
                        @else
                            <div class="status-time">⚠️ HẾT HẠN</div>
                        @endif
                    @endif
                </td>
                <td>
                    @if($account->note ?? null)
                        <span style="color: #1e293b; font-size: 12px; font-weight: 500;">{{ $account->note }}</span>
                    @else
                        <span style="color: #cbd5e1;">-</span>
                    @endif
                </td>
                <td>
                    <div class="action-btns">
                        <div style="display: flex; gap: 4px;">
                            <form action="{{ route('admin.accounts.toggle', $account->id) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="toggle-btn {{ $account->is_available ? 'blue' : 'green' }}">
                                    Chuyển TT
                                </button>
                            </form>
                            <span title="{{ $account->password_changed ? 'Đã đổi pass' : 'Chưa đổi pass' }}" style="display:inline-block; width:20px; height:20px; border-radius:50%; background: {{ $account->password_changed ? '#4ade80' : '#f87171' }}; vertical-align:middle; cursor:default;"></span>
                        </div>
                        @if(isset($account->expires_at) && $account->expires_at)
                            @php $expiryDate = \Carbon\Carbon::parse($account->expires_at); @endphp
                            @if($expiryDate->isPast())
                                <div class="action-note" style="color:#ef4444; font-weight:600;">⚠️ Hết hạn TK!</div>
                            @else
                                <div class="action-note" style="color:#64748b;">HH: {{ $expiryDate->format('d/m/Y') }} ({{ now()->diffInDays($expiryDate) }}d)</div>
                            @endif
                        @else
                            <div class="action-note" style="color:#cbd5e1;">-</div>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">
                    Chưa có tài khoản nào
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text);
    const toast = document.createElement('div');
    toast.textContent = '✅ Đã copy!';
    toast.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#10b981;color:#fff;padding:12px 20px;border-radius:8px;font-weight:600;z-index:9999;';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2000);
}

// Real-time countdown for renting accounts
function updateCountdowns() {
    document.querySelectorAll('.countdown').forEach(el => {
        const expires = new Date(el.dataset.expires);
        const now = new Date();
        const diff = expires - now;
        
        if (diff <= 0) {
            el.textContent = '⚠️ HẾT HẠN';
            el.classList.remove('active');
            el.classList.add('urgent');
            return;
        }
        
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        el.classList.add('active');
        el.classList.remove('urgent');
        
        if (hours < 1) {
            el.classList.add('urgent');
        }
        
        el.textContent = `⏱️ ${hours}h ${String(minutes).padStart(2,'0')}p ${String(seconds).padStart(2,'0')}s`;
    });
}

updateCountdowns();
setInterval(updateCountdowns, 1000);

// Real-time idle timer (accounts waiting to be rented)
function updateIdleTimers() {
    document.querySelectorAll('.idle-timer').forEach(el => {
        const since = new Date(el.dataset.since);
        const now = new Date();
        const diff = now - since;
        
        if (diff <= 0) return;
        
        const totalHours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        el.textContent = `⏱️ ${totalHours}h ${String(minutes).padStart(2,'0')}p ${String(seconds).padStart(2,'0')}s`;
    });
}

updateIdleTimers();
setInterval(updateIdleTimers, 1000);

// Real-time PC cooldown timer
function updateCooldownCountdowns() {
    document.querySelectorAll('.cooldown-countdown').forEach(el => {
        const until = new Date(el.dataset.cooldown);
        const hhmm = el.dataset.time || '';
        const diff = until - new Date();
        if (diff <= 0) {
            el.textContent = '🔓 Đã tới giờ mở (đang đồng bộ...)';
            return;
        }
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        const remain = hours > 0
            ? `${hours}h ${String(minutes).padStart(2, '0')}p ${String(seconds).padStart(2, '0')}s`
            : `${minutes}p ${String(seconds).padStart(2, '0')}s`;
        el.textContent = `🔓 Mở ${hhmm} (còn ${remain})`;
    });
}
updateCooldownCountdowns();
setInterval(updateCooldownCountdowns, 1000);

// === Batch Toggle Logic ===
const selectedIds = new Set();

function toggleSelect(badge) {
    const id = badge.getAttribute('data-id');
    const origClass = badge.getAttribute('data-orig-class') || 'renting';
    const origLabel = badge.getAttribute('data-orig-label') || 'Đang thuê';
    if (selectedIds.has(id)) {
        selectedIds.delete(id);
        badge.classList.add(origClass);
        badge.classList.remove('selected');
        badge.textContent = origLabel;
        badge.style.background = '';
    } else {
        selectedIds.add(id);
        badge.classList.remove('renting', 'cooldown');
        badge.classList.add('selected');
        badge.textContent = '✓ Chờ thuê';
        badge.style.background = 'linear-gradient(135deg, #22c55e, #16a34a)';
    }
    const saveBtn = document.getElementById('saveBtn');
    if (selectedIds.size > 0) {
        saveBtn.textContent = '💾 Lưu trạng thái (' + selectedIds.size + ')';
        saveBtn.style.background = '#4ade80';
    } else {
        saveBtn.textContent = '💾 Lưu trạng thái';
        saveBtn.style.background = '';
    }
}

function submitBatchToggle() {
    if (selectedIds.size === 0) {
        alert('Chưa chọn tài khoản nào! Bấm vào nút "Đang thuê" để chọn.');
        return;
    }
    if (!confirm('Chuyển ' + selectedIds.size + ' tài khoản sang Chờ thuê?')) return;
    
    const form = document.getElementById('batchForm');
    form.querySelectorAll('.batch-id').forEach(el => el.remove());
    selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        input.className = 'batch-id';
        form.appendChild(input);
    });
    form.submit();
}
</script>

<!-- Hidden batch form -->
<form action="{{ route('admin.accounts.batch') }}" method="POST" id="batchForm" style="display:none;">
    @csrf
</form>

<!-- Modal Hẹn Giờ Mở Khóa Kẹt PC (Gọn - Nhập tay giờ/phút giống ThueTaiKhoan) -->
<div id="accountCooldownModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:12px;" onclick="if(event.target===this)closeAccountCooldownModal()">
    <div style="background:#fff; border-radius:12px; width:100%; max-width:330px; padding:16px 18px; box-shadow:0 18px 40px rgba(0,0,0,0.22); border:1px solid #e2e8f0; color:#1e293b;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
            <div>
                <h3 style="margin:0; font-size:15px; font-weight:800; color:#1e293b;">⏱️ Hẹn giờ mở Kẹt PC</h3>
                <div id="accCdSubtitle" style="font-size:12px; color:#64748b; margin-top:2px;"></div>
            </div>
            <button type="button" onclick="closeAccountCooldownModal()" style="background:none; border:none; font-size:19px; line-height:1; color:#94a3b8; cursor:pointer; padding:0 2px;">&times;</button>
        </div>

        <form onsubmit="event.preventDefault(); submitAccCooldown(false);" style="margin:0;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                <div style="display:flex; align-items:center; gap:5px; flex:1;">
                    <input type="number" id="accCdHours" min="0" max="72" value="0" onfocus="this.select()" oninput="syncAccCooldownFromHM()"
                        style="width:100%; padding:8px; border:1.5px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:700; text-align:center; color:#0f172a; background:#fff;">
                    <span style="font-size:12.5px; font-weight:600; color:#475569;">giờ</span>
                </div>
                <div style="display:flex; align-items:center; gap:5px; flex:1;">
                    <input type="number" id="accCdMinutes" min="0" max="59" value="30" onfocus="this.select()" oninput="syncAccCooldownFromHM()"
                        style="width:100%; padding:8px; border:1.5px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:700; text-align:center; color:#0f172a; background:#fff;">
                    <span style="font-size:12.5px; font-weight:600; color:#475569;">phút</span>
                </div>
            </div>

            <div id="accCdPreview" style="font-size:12px; color:#6d28d9; font-weight:600; margin-bottom:14px;"></div>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                <button type="button" id="accCdClearBtn" onclick="submitAccCooldown(true)" style="display:none; padding:8px 11px; border-radius:8px; border:1px solid #fecaca; background:#fef2f2; color:#dc2626; font-size:12px; font-weight:700; cursor:pointer;">
                    🔓 Xóa hẹn
                </button>
                <div style="display:flex; gap:6px; margin-left:auto;">
                    <button type="button" onclick="closeAccountCooldownModal()" style="padding:8px 13px; border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#475569; font-size:12.5px; font-weight:600; cursor:pointer;">Hủy</button>
                    <button type="submit" id="accCdSaveBtn" style="padding:8px 16px; border-radius:8px; border:none; background:linear-gradient(135deg,#7c3aed,#6d28d9); color:#fff; font-size:12.5px; font-weight:700; cursor:pointer;">Lưu</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let currentCooldownAccId = null;

function openAccountCooldownModal(id, username, currentIso) {
    currentCooldownAccId = id;
    document.getElementById('accCdSubtitle').textContent = username + ' (#' + id + ')';
    const clearBtn = document.getElementById('accCdClearBtn');

    if (currentIso) {
        const diffMins = Math.max(1, Math.ceil((new Date(currentIso) - new Date()) / 60000));
        document.getElementById('accCdHours').value = Math.floor(diffMins / 60);
        document.getElementById('accCdMinutes').value = diffMins % 60;
        clearBtn.style.display = 'inline-block';
    } else {
        document.getElementById('accCdHours').value = 0;
        document.getElementById('accCdMinutes').value = 30;
        clearBtn.style.display = 'none';
    }
    syncAccCooldownFromHM();
    document.getElementById('accountCooldownModal').style.display = 'flex';
    setTimeout(() => {
        const hInput = document.getElementById('accCdHours');
        if (hInput) { hInput.focus(); hInput.select(); }
    }, 30);
}

function closeAccountCooldownModal() {
    document.getElementById('accountCooldownModal').style.display = 'none';
    currentCooldownAccId = null;
}

function syncAccCooldownFromHM() {
    const h = Math.max(0, parseInt(document.getElementById('accCdHours').value || '0', 10));
    const m = Math.max(0, Math.min(59, parseInt(document.getElementById('accCdMinutes').value || '0', 10)));
    const total = h * 60 + m;
    const el = document.getElementById('accCdPreview');
    if (total <= 0) {
        el.style.color = '#dc2626';
        el.textContent = '⚠️ Nhập ít nhất 1 phút.';
        return;
    }
    const target = new Date(Date.now() + total * 60000);
    const hh = String(target.getHours()).padStart(2, '0');
    const mm = String(target.getMinutes()).padStart(2, '0');
    el.style.color = '#6d28d9';
    el.textContent = `🔓 Tự mở lúc ${hh}:${mm} (khi đã đổi pass)`;
}

async function submitAccCooldown(clearFlag) {
    if (!currentCooldownAccId) return;
    const h = Math.max(0, parseInt(document.getElementById('accCdHours').value || '0', 10));
    const m = Math.max(0, Math.min(59, parseInt(document.getElementById('accCdMinutes').value || '0', 10)));
    const total = h * 60 + m;
    if (!clearFlag && total <= 0) {
        alert('Vui lòng nhập thời gian lớn hơn 0 phút!');
        return;
    }
    const saveBtn = document.getElementById('accCdSaveBtn');
    saveBtn.disabled = true;
    saveBtn.textContent = '...';
    try {
        const res = await fetch(`{{ url('/admin/accounts') }}/${currentCooldownAccId}/update`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify(clearFlag ? { clear_cooldown: true } : { cooldown_minutes_total: total }),
        });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        window.location.reload();
    } catch (err) {
        alert('Lỗi lưu hẹn giờ: ' + err.message);
        saveBtn.disabled = false;
        saveBtn.textContent = 'Lưu';
    }
}
</script>

@endsection
