<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'License portal') — Hushmand</title>
    <style>
        :root{
            --brand:#5b3df5; --brand-dark:#4a2fd6; --brand-soft:#eef0ff; --brand-ring:rgba(91,61,245,.18);
            --bg:#f4f5fa; --surface:#ffffff; --surface-2:#f8f9fc;
            --text:#15171c; --text-muted:#5b6273; --text-faint:#8a90a1;
            --border:#e6e8ef; --border-strong:#d6d9e3;
            --ok-bg:#e7f6ee; --ok-text:#0a7c4a; --ok-dot:#12a45f;
            --warn-bg:#fdf1e1; --warn-text:#a85b00; --warn-dot:#e08600;
            --err-bg:#fdecea; --err-text:#c0261a; --err-dot:#e0402f;
            --r-sm:8px; --r:12px; --r-lg:16px; --pill:999px;
            --shadow-sm:0 1px 2px rgba(16,24,40,.05), 0 1px 3px rgba(16,24,40,.04);
            --shadow-md:0 6px 20px rgba(16,24,40,.08);
            --shadow-lg:0 18px 44px rgba(16,24,40,.18);
            --font:"Inter","Segoe UI Variable Text",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
            --mono:ui-monospace,"SF Mono",SFMono-Regular,Menlo,Consolas,"Liberation Mono",monospace;
        }
        *,*::before,*::after{box-sizing:border-box}
        html{-webkit-text-size-adjust:100%}
        body{margin:0;font-family:var(--font);font-size:14px;line-height:1.55;color:var(--text);
            background:var(--bg);-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility}
        a{color:var(--brand);text-decoration:none}
        a:hover{text-decoration:underline}
        h1,h2,h3{margin:0;font-weight:650;letter-spacing:-.01em;color:var(--text)}
        p{margin:0}
        code{font-family:var(--mono);font-size:.92em}
        ::selection{background:var(--brand-soft)}

        /* ---------- Top bar ---------- */
        .topbar{position:sticky;top:0;z-index:30;background:rgba(255,255,255,.82);
            -webkit-backdrop-filter:saturate(1.6) blur(10px);backdrop-filter:saturate(1.6) blur(10px);
            border-bottom:1px solid var(--border)}
        .topbar__inner{max-width:1140px;margin:0 auto;padding:13px 24px;display:flex;align-items:center;
            justify-content:space-between;gap:16px}
        .brand{display:flex;align-items:center;gap:11px;font-weight:650;color:var(--text);letter-spacing:-.01em;line-height:1.15}
        .brand:hover{text-decoration:none}
        .brand__mark{width:32px;height:32px;border-radius:9px;background:linear-gradient(145deg,var(--brand),#8b6cff);
            display:grid;place-items:center;color:#fff;box-shadow:0 5px 14px var(--brand-ring);flex:none}
        .brand__mark svg{width:18px;height:18px}
        .brand small{display:block;font-weight:500;font-size:11.5px;color:var(--text-faint);letter-spacing:0}
        .topbar__user{display:flex;align-items:center;gap:14px}
        .topbar__email{font-size:12.5px;color:var(--text-muted)}
        @media(max-width:640px){.topbar__email{display:none}}

        .wrap{max-width:1140px;margin:30px auto 72px;padding:0 24px}
        @media(max-width:640px){.wrap{padding:0 16px;margin:20px auto 52px}}

        /* ---------- Page header ---------- */
        .page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:24px;flex-wrap:wrap}
        .page-head__title{font-size:22px}
        .page-head__sub{margin-top:5px;color:var(--text-muted);font-size:13.5px}
        .back-link{display:inline-flex;align-items:center;gap:6px;color:var(--text-muted);font-size:13px;margin-bottom:12px}
        .back-link:hover{color:var(--text);text-decoration:none}

        /* ---------- Card ---------- */
        .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);
            padding:22px;box-shadow:var(--shadow-sm)}
        .card + .card{margin-top:18px}
        .card__title{font-size:15px;font-weight:650;margin-bottom:4px}
        .card__hint{color:var(--text-muted);font-size:13px;margin-bottom:16px;line-height:1.5}
        .card__head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
        .card__head h2{font-size:15px}
        .lead{margin:0 0 18px;color:var(--text-muted)}

        /* ---------- Buttons ---------- */
        .btn{--_bg:var(--brand);--_fg:#fff;display:inline-flex;align-items:center;justify-content:center;gap:7px;
            background:var(--_bg);color:var(--_fg);border:1px solid transparent;border-radius:var(--r-sm);
            padding:9px 16px;font:inherit;font-size:13px;font-weight:600;line-height:1;cursor:pointer;
            white-space:nowrap;transition:background .14s,box-shadow .14s,transform .04s;box-shadow:var(--shadow-sm)}
        .btn:hover{background:var(--brand-dark);text-decoration:none;color:var(--_fg)}
        .btn:active{transform:translateY(1px)}
        .btn:focus-visible{outline:none;box-shadow:0 0 0 3px var(--brand-ring)}
        .btn svg{width:15px;height:15px;flex:none}
        .btn-ghost{--_bg:var(--surface);--_fg:var(--text);border-color:var(--border-strong)}
        .btn-ghost:hover{background:var(--surface-2)}
        .btn-danger{--_bg:#d92d20;--_fg:#fff}
        .btn-danger:hover{background:#b42318}
        .btn-sm{padding:7px 12px;font-size:12.5px}
        .btn-block{width:100%}
        .btn[disabled]{opacity:.55;pointer-events:none}
        .btn.is-copied{--_bg:var(--ok-dot)}
        .btn.is-copied:hover{background:var(--ok-dot)}

        /* ---------- Forms ---------- */
        .field{margin-bottom:16px}
        label{display:block;font-weight:600;font-size:13px;margin-bottom:6px;color:var(--text)}
        input,select,textarea{width:100%;padding:9px 12px;font:inherit;font-size:14px;color:var(--text);
            background:var(--surface);border:1px solid var(--border-strong);border-radius:var(--r-sm);
            transition:border-color .14s,box-shadow .14s}
        input:focus,select:focus,textarea:focus{outline:none;border-color:var(--brand);box-shadow:0 0 0 3px var(--brand-ring)}
        input::placeholder{color:var(--text-faint)}
        .field__hint{margin-top:6px;font-size:12px;color:var(--text-faint)}
        select{appearance:none;-webkit-appearance:none;
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235b6273' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat:no-repeat;background-position:right 10px center;padding-right:34px}

        /* ---------- Alerts ---------- */
        .alert{display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border-radius:var(--r);
            font-size:13.5px;margin-bottom:18px;border:1px solid transparent;line-height:1.5}
        .alert svg{width:17px;height:17px;flex:none;margin-top:1px}
        .alert-ok{background:var(--ok-bg);color:var(--ok-text);border-color:rgba(18,164,95,.22)}
        .alert-err{background:var(--err-bg);color:var(--err-text);border-color:rgba(224,64,47,.22)}

        /* ---------- Badges ---------- */
        .badge{display:inline-flex;align-items:center;gap:6px;padding:3px 10px 3px 8px;border-radius:var(--pill);
            font-size:12px;font-weight:600;line-height:1.5;text-transform:capitalize;background:#eceef3;color:var(--text-muted);
            white-space:nowrap}
        .badge::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;opacity:.85;flex:none}
        .badge-active,.badge-success{background:var(--ok-bg);color:var(--ok-text)}
        .badge-suspended{background:var(--warn-bg);color:var(--warn-text)}
        .badge-revoked,.badge-rejected{background:var(--err-bg);color:var(--err-text)}
        .status-active{color:var(--ok-text);font-weight:600}
        .status-suspended{color:var(--warn-text);font-weight:600}
        .status-revoked{color:var(--err-text);font-weight:600}

        /* ---------- Stat cards ---------- */
        .stat-grid{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:20px}
        .stat{flex:1 1 150px;min-width:150px;background:var(--surface);border:1px solid var(--border);
            border-left:3px solid var(--brand);border-radius:var(--r);padding:15px 16px 13px 17px;box-shadow:var(--shadow-sm)}
        .stat__label{font-size:11px;font-weight:650;text-transform:uppercase;letter-spacing:.05em;color:var(--text-faint)}
        .stat__value{font-size:24px;font-weight:680;margin-top:5px;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
        .stat--ok{border-left-color:var(--ok-dot)}
        .stat--warn{border-left-color:var(--warn-dot)}
        .stat--err{border-left-color:var(--err-dot)}

        /* ---------- Tables ---------- */
        .table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;margin:0 -6px}
        .table-scroll > table{margin:0 6px}
        table.data{width:100%;border-collapse:collapse;font-size:13.5px}
        table.data th,table.data td{text-align:left;padding:11px 14px;border-bottom:1px solid var(--border);vertical-align:top}
        table.data thead th{background:var(--surface-2);font-size:11px;font-weight:650;text-transform:uppercase;
            letter-spacing:.04em;color:var(--text-faint);white-space:nowrap}
        table.data tbody tr:last-child td{border-bottom:0}
        table.data tbody tr:hover td{background:var(--surface-2)}
        table.data td.num,table.data th.num{text-align:right;font-variant-numeric:tabular-nums}
        table.data tr[hidden]{display:none}
        .cell-muted{color:var(--text-faint);font-size:12.5px}
        .cell-strong{font-weight:600}

        table.kv{width:100%;border-collapse:collapse;font-size:13.5px}
        table.kv th{text-align:left;width:190px;padding:10px 16px 10px 0;color:var(--text-muted);font-weight:600;
            vertical-align:top;border-bottom:1px solid var(--border)}
        table.kv td{padding:10px 0;border-bottom:1px solid var(--border);word-break:break-word}
        table.kv tr:last-child th,table.kv tr:last-child td{border-bottom:0}
        @media(max-width:560px){
            table.kv,table.kv tbody,table.kv tr,table.kv th,table.kv td{display:block;width:auto}
            table.kv th{border:0;padding:12px 0 2px;font-size:12px}
            table.kv td{padding:0 0 4px;border-bottom:1px solid var(--border)}
        }

        /* ---------- Datatable ---------- */
        .dt__toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
        .dt__search{position:relative;flex:1;min-width:190px;max-width:340px}
        .dt__search input{padding-left:34px}
        .dt__search svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:15px;height:15px;
            color:var(--text-faint);pointer-events:none}
        .dt__pagesize{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--text-muted);font-weight:500}
        .dt__pagesize select{width:auto;padding:6px 30px 6px 10px;font-size:12.5px}
        .dt th[data-sortable]{cursor:pointer;user-select:none}
        .dt th[data-sortable]:hover{color:var(--text-muted)}
        .dt__th{display:inline-flex;align-items:center;gap:5px}
        .dt__arrow{opacity:.25;transition:opacity .12s,transform .12s}
        .dt th[aria-sort="ascending"] .dt__arrow{opacity:1}
        .dt th[aria-sort="descending"] .dt__arrow{opacity:1;transform:rotate(180deg)}
        .dt__foot{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:16px}
        .dt__info{font-size:12.5px;color:var(--text-muted)}
        .dt__pager{display:flex;gap:4px}
        .dt__pager button{min-width:32px;height:32px;padding:0 8px;border:1px solid var(--border-strong);
            background:var(--surface);border-radius:7px;font:inherit;font-size:12.5px;color:var(--text);cursor:pointer;
            transition:background .12s,border-color .12s}
        .dt__pager button:hover:not(:disabled){background:var(--surface-2)}
        .dt__pager button[aria-current="true"]{background:var(--brand);border-color:var(--brand);color:#fff}
        .dt__pager button:disabled{opacity:.4;cursor:default}
        .dt__empty{padding:30px 14px;text-align:center;color:var(--text-faint);font-size:13px}

        /* ---------- Misc ---------- */
        .row-actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:16px}
        .actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
        .key-box{font-family:var(--mono);font-size:18px;letter-spacing:.02em;padding:16px 18px;background:#12141c;
            color:#f4f4f6;border-radius:var(--r);word-break:break-all;line-height:1.55;user-select:all;
            border:1px solid rgba(255,255,255,.06)}
        .empty-state{text-align:center;padding:44px 20px;color:var(--text-muted)}
        .empty-state svg{width:34px;height:34px;color:var(--text-faint);margin:0 auto 12px;display:block}
        .empty-state h3{font-size:15px;margin-bottom:4px}
        .empty-state p{font-size:13.5px}
        .stack-sm > * + *{margin-top:7px}

        .admin-password-modal{border:0;border-radius:var(--r-lg);padding:0;max-width:440px;width:calc(100% - 32px);
            box-shadow:var(--shadow-lg)}
        .admin-password-modal::backdrop{background:rgba(16,20,32,.5);-webkit-backdrop-filter:blur(2px);backdrop-filter:blur(2px)}
        .admin-password-modal__form{padding:24px;margin:0}
        .admin-password-modal__title{margin:0 0 8px;font-size:17px}
        .admin-password-modal__message{margin:0 0 16px;color:var(--text-muted);font-size:13.5px;line-height:1.5}
        .admin-password-modal__label{display:block;font-weight:600;margin:0 0 6px;font-size:13px}
        .admin-password-modal__input{width:100%;margin-bottom:18px}
        .admin-password-modal__actions{display:flex;justify-content:flex-end;gap:10px}
    </style>
    @stack('head')
</head>
<body>
    @auth
        <header class="topbar">
            <div class="topbar__inner">
                <a href="{{ route('licenses.index') }}" class="brand">
                    <span class="brand__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m11 12 8.5-8.5"/><path d="m15.5 7.5 3 3"/><path d="m18.5 4.5 3 3"/></svg>
                    </span>
                    <span>Hushmand<small>License portal</small></span>
                </a>
                <div class="topbar__user">
                    <span class="topbar__email">{{ auth()->user()->email }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-ghost btn-sm" type="submit">Log out</button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <main class="wrap">
        @if (session('success'))
            <div class="alert alert-ok" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-err" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif
        @yield('content')
    </main>

    @auth
        @include('components.admin-password-modal')
    @endauth

    <script>
    /* ---------- Clipboard (works on http:// via execCommand fallback) ---------- */
    (function () {
        function fallbackCopy(text) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.top = '-1000px';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try { ta.setSelectionRange(0, ta.value.length); } catch (e) {}
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
            document.body.removeChild(ta);
            return ok;
        }
        function flash(btn, ok) {
            if (!btn) return;
            if (!btn.dataset.copyLabel) btn.dataset.copyLabel = btn.innerHTML;
            btn.classList.toggle('is-copied', ok);
            btn.textContent = ok ? 'Copied' : 'Press Ctrl+C';
            setTimeout(function () {
                btn.innerHTML = btn.dataset.copyLabel;
                btn.classList.remove('is-copied');
            }, 1800);
        }
        window.hushCopy = function (text, btn) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(
                    function () { flash(btn, true); },
                    function () { flash(btn, fallbackCopy(text)); }
                );
            } else {
                flash(btn, fallbackCopy(text));
            }
        };
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-copy-target],[data-copy-text]');
            if (!btn) return;
            e.preventDefault();
            var text = btn.getAttribute('data-copy-text');
            if (!text) {
                var el = document.getElementById(btn.getAttribute('data-copy-target'));
                text = el ? (el.innerText || el.textContent || '').trim() : '';
            }
            if (text) window.hushCopy(text, btn);
        });
    })();

    /* ---------- Lightweight client-side datatable ---------- */
    (function () {
        function cellValue(td) {
            var raw = td.getAttribute('data-sort');
            if (raw === null) raw = (td.textContent || '').replace(/\s+/g, ' ').trim();
            if (raw === '') return { n: null, s: '' };
            if (/^[-+]?[\d.,\s]+$/.test(raw)) {
                var n = Number(raw.replace(/[,\s]/g, ''));
                if (!isNaN(n)) return { n: n, s: raw.toLowerCase() };
            }
            var t = Date.parse(raw);
            if (!isNaN(t)) return { n: t, s: raw.toLowerCase() };
            return { n: null, s: raw.toLowerCase() };
        }
        function windowed(cur, pages) {
            var out = [];
            for (var i = 1; i <= pages; i++) {
                if (i === 1 || i === pages || (i >= cur - 1 && i <= cur + 1)) out.push(i);
                else if (out[out.length - 1] !== '…') out.push('…');
            }
            return out;
        }
        function enhance(table) {
            var tbody = table.tBodies[0];
            if (!tbody) return;
            var allRows = [].slice.call(tbody.rows);
            allRows.forEach(function (r) {
                r._dtText = (r.textContent || '').replace(/\s+/g, ' ').toLowerCase();
            });
            var state = {
                page: 1,
                size: parseInt(table.getAttribute('data-page-size') || '10', 10),
                q: '',
                sortCol: -1,
                sortDir: 1,
            };
            var placeholder = table.getAttribute('data-search-placeholder') || 'Search…';

            var wrap = document.createElement('div');
            wrap.className = 'dt';
            table.parentNode.insertBefore(wrap, table);

            var toolbar = document.createElement('div');
            toolbar.className = 'dt__toolbar';
            toolbar.innerHTML =
                '<div class="dt__search">' +
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>' +
                '<input type="search" autocomplete="off" spellcheck="false"></div>' +
                '<label class="dt__pagesize">Rows per page' +
                '<select><option>10</option><option>25</option><option>50</option><option>100</option></select></label>';
            wrap.appendChild(toolbar);

            var scroll = document.createElement('div');
            scroll.className = 'table-scroll';
            wrap.appendChild(scroll);
            scroll.appendChild(table);

            var empty = document.createElement('div');
            empty.className = 'dt__empty';
            empty.textContent = 'No matching records';
            empty.hidden = true;
            wrap.appendChild(empty);

            var foot = document.createElement('div');
            foot.className = 'dt__foot';
            foot.innerHTML = '<div class="dt__info"></div><div class="dt__pager"></div>';
            wrap.appendChild(foot);

            var searchInput = toolbar.querySelector('input');
            var sizeSelect = toolbar.querySelector('select');
            var info = foot.querySelector('.dt__info');
            var pager = foot.querySelector('.dt__pager');
            searchInput.placeholder = placeholder;
            sizeSelect.value = String(state.size);

            var ths = table.tHead ? [].slice.call(table.tHead.rows[0].cells) : [];
            ths.forEach(function (th, i) {
                if (th.hasAttribute('data-no-sort')) return;
                th.setAttribute('data-sortable', '');
                th.innerHTML = '<span class="dt__th">' + th.innerHTML +
                    '<svg class="dt__arrow" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m6 15 6-6 6 6"/></svg></span>';
                th.addEventListener('click', function () {
                    if (state.sortCol === i) state.sortDir *= -1;
                    else { state.sortCol = i; state.sortDir = 1; }
                    ths.forEach(function (o) { o.removeAttribute('aria-sort'); });
                    th.setAttribute('aria-sort', state.sortDir === 1 ? 'ascending' : 'descending');
                    render();
                });
            });

            var debounce;
            searchInput.addEventListener('input', function () {
                clearTimeout(debounce);
                var v = this.value;
                debounce = setTimeout(function () {
                    state.q = v.trim().toLowerCase();
                    state.page = 1;
                    render();
                }, 120);
            });
            sizeSelect.addEventListener('change', function () {
                state.size = parseInt(this.value, 10);
                state.page = 1;
                render();
            });

            function filtered() {
                if (!state.q) return allRows.slice();
                return allRows.filter(function (r) {
                    return r._dtText.indexOf(state.q) > -1;
                });
            }

            function render() {
                var rows = filtered();
                if (state.sortCol > -1) {
                    rows.sort(function (a, b) {
                        var av = cellValue(a.cells[state.sortCol]);
                        var bv = cellValue(b.cells[state.sortCol]);
                        var r;
                        if (av.n !== null && bv.n !== null) r = av.n - bv.n;
                        else if (av.n !== null) r = -1;
                        else if (bv.n !== null) r = 1;
                        else r = av.s < bv.s ? -1 : (av.s > bv.s ? 1 : 0);
                        return r * state.sortDir;
                    });
                }
                var total = rows.length;
                var pages = Math.max(1, Math.ceil(total / state.size));
                if (state.page > pages) state.page = pages;
                var start = (state.page - 1) * state.size;
                var end = Math.min(start + state.size, total);

                allRows.forEach(function (r) { r.hidden = true; });
                rows.slice(start, end).forEach(function (r) { r.hidden = false; tbody.appendChild(r); });

                empty.hidden = total !== 0;
                info.textContent = total === 0
                    ? 'No records to show'
                    : 'Showing ' + (start + 1) + '–' + end + ' of ' + total;

                pager.innerHTML = '';
                if (pages > 1) {
                    var mk = function (label, pg, opts) {
                        opts = opts || {};
                        var b = document.createElement('button');
                        b.type = 'button';
                        b.innerHTML = label;
                        if (opts.disabled) b.disabled = true;
                        if (opts.current) b.setAttribute('aria-current', 'true');
                        if (!opts.disabled) b.addEventListener('click', function () { state.page = pg; render(); });
                        pager.appendChild(b);
                    };
                    mk('‹', state.page - 1, { disabled: state.page === 1 });
                    windowed(state.page, pages).forEach(function (p) {
                        if (p === '…') mk('…', 0, { disabled: true });
                        else mk(String(p), p, { current: p === state.page });
                    });
                    mk('›', state.page + 1, { disabled: state.page === pages });
                }
            }
            render();
        }
        document.querySelectorAll('table[data-datatable]').forEach(enhance);
    })();
    </script>
    @stack('scripts')
</body>
</html>
