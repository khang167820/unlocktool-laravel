/* UnlockTool.us — Unified Super Storefront JS v8.0 */

// ===== Mobile Menu Toggle =====
(function () {
    var toggle = document.getElementById('mobileMenuToggle');
    var mobileMenu = document.getElementById('mobileMenu');
    var barsSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="20" height="20"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>';
    var closeSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="20" height="20"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>';

    if (toggle && mobileMenu) {
        toggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('show');
            toggle.innerHTML = mobileMenu.classList.contains('show') ? closeSvg : barsSvg;
        });
        document.addEventListener('click', function (e) {
            if (!mobileMenu.contains(e.target) && !toggle.contains(e.target)) {
                mobileMenu.classList.remove('show');
                toggle.innerHTML = barsSvg;
            }
        });
    }
})();

// ===== Contact & Order Lookup Popovers =====
document.getElementById('contactDropdownBtn')?.addEventListener('click', function (e) {
    e.stopPropagation();
    document.getElementById('orderLookupPopover')?.classList.remove('show');
    document.getElementById('contactDropdown')?.classList.toggle('show');
});
document.getElementById('orderLookupToggleBtn')?.addEventListener('click', function (e) {
    e.stopPropagation();
    document.getElementById('contactDropdown')?.classList.remove('show');
    var pop = document.getElementById('orderLookupPopover');
    if (pop) {
        pop.classList.toggle('show');
        if (pop.classList.contains('show')) {
            setTimeout(function () { document.getElementById('headerTransferContent')?.focus(); }, 40);
        }
    }
});
document.addEventListener('click', function (e) {
    var dd = document.getElementById('contactDropdown');
    var btn = document.getElementById('contactDropdownBtn');
    if (dd && btn && !dd.contains(e.target) && !btn.contains(e.target)) {
        dd.classList.remove('show');
    }
    var pop = document.getElementById('orderLookupPopover');
    var popBtn = document.getElementById('orderLookupToggleBtn');
    if (pop && popBtn && !pop.contains(e.target) && !popBtn.contains(e.target)) {
        pop.classList.remove('show');
    }
});

// ===== Storefront Live Category & Search Filter (27 Services) =====
(function () {
    var grid = document.getElementById('serviceStoreGrid');
    if (!grid) return;

    var cards = Array.from(grid.querySelectorAll('.ut-svc-card'));
    var pills = Array.from(document.querySelectorAll('#storeCategoryPills .ut-cat-pill[data-filter]'));
    var headerInput = document.getElementById('storeSearchInput');
    var clearBtn = document.getElementById('storeSearchClear');
    var mobileInput = document.getElementById('mobileStoreFilterInput');
    var countBadge = document.getElementById('serviceVisibleCount');
    var emptyState = document.getElementById('serviceEmptyFilter');

    var activeCat = 'all';
    var searchTerm = '';

    function applyStoreFilter() {
        var q = searchTerm.trim().toLowerCase();
        var shown = 0;

        cards.forEach(function (card) {
            var cat = card.getAttribute('data-cat') || '';
            var hay = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
            var matchCat = activeCat === 'all' || cat === activeCat;
            var matchQ = !q || hay.indexOf(q) !== -1;

            if (matchCat && matchQ) {
                card.style.display = '';
                shown++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countBadge) countBadge.textContent = shown;
        if (emptyState) emptyState.style.display = shown === 0 ? 'block' : 'none';
        if (clearBtn) clearBtn.style.display = q ? 'inline-flex' : 'none';
    }

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            activeCat = pill.getAttribute('data-filter') || 'all';
            pills.forEach(function (p) { p.classList.toggle('active', p === pill); });
            applyStoreFilter();
            var sec = document.getElementById('dich-vu');
            if (sec && window.scrollY > sec.offsetTop + 180) {
                sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    if (headerInput) {
        headerInput.addEventListener('input', function () {
            searchTerm = headerInput.value;
            if (mobileInput && mobileInput.value !== searchTerm) mobileInput.value = searchTerm;
            applyStoreFilter();
        });
    }

    if (clearBtn && headerInput) {
        clearBtn.addEventListener('click', function () {
            headerInput.value = '';
            if (mobileInput) mobileInput.value = '';
            searchTerm = '';
            applyStoreFilter();
            headerInput.focus();
        });
    }

    if (mobileInput) {
        mobileInput.addEventListener('input', function () {
            searchTerm = mobileInput.value;
            if (headerInput && headerInput.value !== searchTerm) headerInput.value = searchTerm;
            applyStoreFilter();
        });
    }
    var headerForm = document.getElementById('storeSearchForm');
    if (headerForm && headerInput) {
        headerForm.addEventListener('submit', function (e) {
            var q = headerInput.value.trim();
            if (!q) {
                e.preventDefault();
                headerInput.focus();
                return;
            }
            if (/^(?:DH|RENT)\d{4,}$/i.test(q)) {
                e.preventDefault();
                window.location.href = '/order-status?orderCode=' + encodeURIComponent(q.toUpperCase());
                return;
            }
            var visibleCount = cards.filter(function (c) { return c.style.display !== 'none'; }).length;
            if (visibleCount > 0) {
                e.preventDefault();
                var sec = document.getElementById('dich-vu');
                if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }
})();

// ===== Hero 1-Click Quick Rent Package Selector =====
(function () {
    var form = document.getElementById('heroQuickRentForm');
    if (!form) return;

    var hiddenPrice = document.getElementById('heroQuickPriceId');
    var ctaLabel = document.getElementById('heroQuickRentLabel');
    var pills = Array.from(form.querySelectorAll('.ut-pkg-pill[data-price-id]'));

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            pills.forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');
            if (hiddenPrice) hiddenPrice.value = pill.getAttribute('data-price-id') || '';
            if (ctaLabel) {
                var formatted = pill.getAttribute('data-formatted') || '';
                ctaLabel.textContent = formatted ? ('Thuê Ngay (' + formatted + ')') : 'Thuê Ngay';
            }
        });
    });
})();

// ===== Combined Countdown Timer (single interval) =====
function updateAllTimers() {
    var now = Date.now();
    document.querySelectorAll('[data-expire]').forEach(function (el) {
        if (el.id === 'payExpireCountdown' || el.id === 'countdown') return;
        var t = parseInt(el.dataset.expire, 10) * 1000;
        var d = t - now;
        if (d <= 0) { el.innerText = 'Đã hết hạn'; return; }
        var h = Math.floor(d / 3600000);
        var m = Math.floor((d % 3600000) / 60000);
        var s = Math.floor((d % 60000) / 1000);
        el.innerText = h + 'h ' + m + 'm ' + s + 's';
    });
    document.querySelectorAll('[data-waiting]').forEach(function (el) {
        var waited = now - parseInt(el.dataset.waiting, 10) * 1000;
        if (waited > 0) {
            var h = Math.floor(waited / 3600000);
            var m = Math.floor((waited % 3600000) / 60000);
            var s = Math.floor((waited % 60000) / 1000);
            el.innerText = h > 0 ? (h + 'h ' + m + 'm ' + s + 's') : m > 0 ? (m + 'm ' + s + 's') : (s + 's');
        }
    });
}
setInterval(updateAllTimers, 1000);

// ===== Virtual Renting Accounts & Table Pagination + Available Filter =====
var ROWS_PER_PAGE = 10;
var currentPage = 1;
var onlyAvailableFilter = false;

function createVirtualRentingAccounts() {
    var tbody = document.querySelector('#account-table table tbody');
    if (!tbody) return;
    var STORAGE_KEY = 'virtual_accounts_timers';
    var savedTimers = {};
    try { var saved = localStorage.getItem(STORAGE_KEY); if (saved) savedTimers = JSON.parse(saved); } catch (e) {}
    var newTimers = {};
    var virtualAccounts = [];
    var nowSec = Math.floor(Date.now() / 1000);

    for (var i = 0; i < 60; i++) {
        var virtualId = 200 + i;
        var timerKey = 'virtual_' + virtualId;
        var expireTimestamp;
        if (savedTimers[timerKey] && savedTimers[timerKey] > nowSec) {
            expireTimestamp = savedTimers[timerKey];
        } else {
            var seed = virtualId * 12345;
            var randomHours = (seed % 649) + 1;
            var randomMinutes = ((seed * 7) % 60);
            var randomSeconds = ((seed * 13) % 60);
            expireTimestamp = nowSec + (randomHours * 3600) + (randomMinutes * 60) + randomSeconds;
        }
        newTimers[timerKey] = expireTimestamp;
        var remaining = expireTimestamp - nowSec;
        var dH = Math.floor(remaining / 3600);
        var dM = Math.floor((remaining % 3600) / 60);
        var dS = remaining % 60;
        var tr = document.createElement('tr');
        tr.setAttribute('data-rentable', '0');
        tr.innerHTML = '<td>#' + virtualId + '</td><td>UnlockTool</td><td><button class="btn btn-secondary btn-sm" disabled>Đang thuê</button></td><td><span class="badge badge-danger">Đang thuê</span></td><td>M*********</td><td>U*******</td><td><span data-expire="' + expireTimestamp + '">' + dH + 'h ' + dM + 'm ' + dS + 's</span></td>';
        virtualAccounts.push({ element: tr, expireTimestamp: expireTimestamp });
    }

    var allRows = Array.from(tbody.querySelectorAll('tr'));
    // Skip if table has only empty placeholder row
    if (allRows.length === 1 && allRows[0].querySelector('td[colspan]')) {
        return;
    }

    var waitingAccounts = [], expiredAccounts = [], rentingAccounts = [];
    allRows.forEach(function (tr) {
        var badge = tr.querySelector('.badge');
        var isWaiting = (tr.getAttribute('data-rentable') === '1') || (badge && badge.textContent.trim() === 'Chờ thuê');
        tr.setAttribute('data-rentable', isWaiting ? '1' : '0');
        var waitingSpan = tr.querySelector('[data-waiting]');
        var expireSpan = tr.querySelector('[data-expire]');
        if (isWaiting) { waitingAccounts.push({ element: tr, expireTimestamp: 0 }); }
        else if (waitingSpan) { expiredAccounts.push({ element: tr, expireTimestamp: parseInt(waitingSpan.getAttribute('data-waiting'), 10) }); }
        else if (expireSpan) { rentingAccounts.push({ element: tr, expireTimestamp: parseInt(expireSpan.getAttribute('data-expire'), 10) }); }
        else { rentingAccounts.push({ element: tr, expireTimestamp: Number.MAX_SAFE_INTEGER }); }
    });

    rentingAccounts.push.apply(rentingAccounts, virtualAccounts);
    expiredAccounts.sort(function (a, b) { return a.expireTimestamp - b.expireTimestamp; });
    rentingAccounts.sort(function (a, b) { return a.expireTimestamp - b.expireTimestamp; });

    var allAccounts = waitingAccounts.concat(expiredAccounts, rentingAccounts);
    var fragment = document.createDocumentFragment();
    for (var j = 0; j < allAccounts.length; j++) {
        fragment.appendChild(allAccounts[j].element);
    }
    tbody.innerHTML = '';
    tbody.appendChild(fragment);

    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(newTimers)); } catch (e) {}
}

function getEligibleAccountRows() {
    var tbody = document.querySelector('#account-table table tbody');
    if (!tbody) return [];
    var allRows = Array.from(tbody.querySelectorAll('tr'));
    allRows.forEach(function (tr) {
        if (onlyAvailableFilter && tr.getAttribute('data-rentable') !== '1') {
            tr.style.display = 'none';
        }
    });
    return onlyAvailableFilter
        ? allRows.filter(function (tr) { return tr.getAttribute('data-rentable') === '1'; })
        : allRows;
}

function initPagination() {
    var eligible = getEligibleAccountRows();
    var pag = document.getElementById('tablePagination');
    if (!eligible.length) {
        if (pag) pag.style.display = 'none';
        return;
    }
    var totalPages = Math.ceil(eligible.length / ROWS_PER_PAGE);
    if (pag) pag.style.display = totalPages <= 1 ? 'none' : 'flex';
    showPage(1, eligible, totalPages, false);
}

function showPage(page, rows, totalPages, shouldScroll) {
    if (!rows) {
        rows = getEligibleAccountRows();
        totalPages = Math.max(1, Math.ceil(rows.length / ROWS_PER_PAGE));
    }
    currentPage = page;
    var start = (page - 1) * ROWS_PER_PAGE;
    var end = start + ROWS_PER_PAGE;
    for (var i = 0; i < rows.length; i++) {
        rows[i].style.display = (i >= start && i < end) ? '' : 'none';
    }
    renderPageNumbers(page, totalPages);
    if (shouldScroll !== false && page > 1) {
        var table = document.getElementById('account-table');
        if (table) table.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function renderPageNumbers(current, total) {
    var container = document.getElementById('pageNumbers');
    var prevBtn = document.getElementById('pagePrev');
    var nextBtn = document.getElementById('pageNext');
    if (!container || !prevBtn || !nextBtn) return;
    container.innerHTML = '';
    prevBtn.disabled = current <= 1;
    nextBtn.disabled = current >= total;
    prevBtn.onclick = function () { if (current > 1) showPage(current - 1); };
    nextBtn.onclick = function () { if (current < total) showPage(current + 1); };

    var pages = [];
    if (total <= 7) {
        for (var i = 1; i <= total; i++) pages.push(i);
    } else {
        pages.push(1);
        if (current > 3) pages.push('...');
        var s = Math.max(2, current - 1);
        var e = Math.min(total - 1, current + 1);
        for (var j = s; j <= e; j++) pages.push(j);
        if (current < total - 2) pages.push('...');
        pages.push(total);
    }

    pages.forEach(function (p) {
        if (p === '...') {
            var span = document.createElement('span');
            span.className = 'page-ellipsis';
            span.textContent = '...';
            container.appendChild(span);
        } else {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'page-btn' + (p === current ? ' active' : '');
            btn.textContent = p;
            btn.onclick = (function (pg) { return function () { showPage(pg); }; })(p);
            container.appendChild(btn);
        }
    });
}

// ===== Order Lookup Parser (prioritizes explicit DH.../RENT... tracking codes) =====
function extractOrderCodeFromInput(raw) {
    if (!raw) return null;
    var trimmed = String(raw).trim();
    if (!trimmed) return null;
    var explicit = trimmed.match(/(?:DH|RENT)\d{4,}/i);
    if (explicit && explicit[0]) {
        return explicit[0].toUpperCase();
    }
    var digits = trimmed.match(/\d+/g);
    if (digits && digits.length) {
        return digits[0];
    }
    return null;
}

// ===== jQuery-dependent functionality =====
$(document).ready(function () {
    var runTableInit = function () {
        createVirtualRentingAccounts();
        updateAllTimers();
        initPagination();
    };

    if (typeof requestIdleCallback === 'function') {
        requestIdleCallback(runTableInit);
    } else {
        setTimeout(runTableInit, 50);
    }

    $('#filterAvailableOnly').on('change', function () {
        onlyAvailableFilter = $(this).is(':checked');
        initPagination();
    });

    // Modal Package selection
    $('.rent-package-option').click(function () {
        $('.rent-package-option').removeClass('selected');
        $(this).addClass('selected');
        $(this).find('input[type="radio"]').prop('checked', true);
        $('#selected_price_id').val($(this).data('price-id'));
    });

    var firstPkg = $('.rent-package-option').first();
    if (firstPkg.length) {
        firstPkg.addClass('selected');
        firstPkg.find('input[type="radio"]').prop('checked', true);
        $('#selected_price_id').val(firstPkg.data('price-id'));
    }

    $('#rentButton').click(function () {
        if ($('#selected_price_id').val() === '') {
            alert('Vui lòng chọn một gói thuê!');
            return false;
        }
    });

    function doSearch(inputSelector) {
        var raw = $(inputSelector).val();
        var code = extractOrderCodeFromInput(raw);
        if (!code) {
            alert('Vui lòng nhập mã đơn hàng hoặc nội dung chuyển khoản (VD: DH3012...).');
            return;
        }
        window.location.href = '/order-status?orderCode=' + encodeURIComponent(code);
    }

    $('#headerCheckBtn').click(function () { doSearch('#headerTransferContent'); });
    $('#headerTransferContent').on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); doSearch('#headerTransferContent'); } });
    $('#mobileCheckBtn').click(function () { doSearch('#mobileTransferContent'); });
    $('#mobileTransferContent').on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); doSearch('#mobileTransferContent'); } });

    // Modal account ID + type display
    $('#rentModal').on('show.bs.modal', function (e) {
        var btn = $(e.relatedTarget);
        $('#account_id').val(btn && btn.length ? (btn.data('account-id') || '') : '');
        var accountType = btn && btn.length ? btn.closest('tr').find('td:eq(1)').text().trim() : '';
        $('#rentModalAccountType').text(accountType ? accountType.toUpperCase() : 'UNLOCKTOOL');
    });

    // Copy button
    $(document).on('click', '.copy-btn', function () {
        var text = $(this).data('copy');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(String(text)).then(function () { alert('Đã sao chép: ' + text); });
        }
    });

    // Floating Contact FAB
    $('#fabContactBtn').on('click', function (e) {
        e.stopPropagation();
        $('#fabContactWrapper').toggleClass('open');
    });
    $(document).on('click', function (e) {
        var w = $('#fabContactWrapper');
        if (w.length && !w[0].contains(e.target)) {
            w.removeClass('open');
        }
    });
});
