<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'License portal') — Hushmand</title>
    <style>
        :root { --brand: #673de6; --brand-dark: #5025d1; --bg: #f4f5ff; --text: #1d1d1f; --muted: #5f6f7a; --card: #fff; --border: rgba(103, 61, 230, 0.14); --radius: 12px; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Segoe UI", Tahoma, sans-serif; background: var(--bg); color: var(--text); }
        .top { display: flex; align-items: center; justify-content: space-between; padding: 16px 24px; background: linear-gradient(135deg, var(--brand), var(--brand-dark)); color: #fff; }
        .wrap { max-width: 1100px; margin: 28px auto; padding: 0 16px; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); }
        h1 { margin: 0 0 8px; font-size: 22px; }
        p.lead { margin: 0 0 18px; color: var(--muted); }
        label { display: block; font-weight: 600; margin: 0 0 6px; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #dadce0; border-radius: 8px; font-size: 15px; margin-bottom: 14px; }
        input:focus, select:focus { outline: 2px solid var(--brand); border-color: var(--brand); }
        .btn { display: inline-block; background: var(--brand); color: #fff; border: 0; border-radius: 8px; padding: 10px 16px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn:hover { background: var(--brand-dark); }
        .btn-ghost { background: transparent; color: inherit; border: 1px solid currentColor; }
        .btn-danger { background: #b42318; }
        .btn-danger:hover { background: #912018; }
        .btn-sm { padding: 6px 10px; font-size: 13px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        th { width: 180px; color: var(--muted); font-weight: 600; vertical-align: top; }
        .admin-password-modal { border: 0; border-radius: var(--radius); padding: 0; max-width: 440px; width: calc(100% - 32px); box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2); }
        .admin-password-modal::backdrop { background: rgba(15, 23, 42, 0.45); }
        .admin-password-modal__form { padding: 22px; margin: 0; }
        .admin-password-modal__title { margin: 0 0 8px; font-size: 20px; }
        .admin-password-modal__message { margin: 0 0 16px; color: var(--muted); font-size: 14px; line-height: 1.5; }
        .admin-password-modal__label { display: block; font-weight: 600; margin: 0 0 6px; font-size: 14px; }
        .admin-password-modal__input { width: 100%; margin-bottom: 16px; }
        .admin-password-modal__actions { display: flex; justify-content: flex-end; gap: 10px; }
        .status-revoked { color: #b42318; font-weight: 600; }
        .status-suspended { color: #b54708; font-weight: 600; }
        .status-active { color: #027a48; font-weight: 600; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .alert-ok { background: #ecfdf3; color: #166534; }
        .alert-err { background: #fef2f2; color: #991b1b; }
        .key-box { font-family: ui-monospace, Consolas, monospace; font-size: 20px; letter-spacing: 0.04em; padding: 14px; background: #111827; color: #fff; border-radius: 8px; word-break: break-all; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { color: var(--muted); font-weight: 600; }
        .row-actions { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; }
    </style>
</head>
<body>
    @auth
        <header class="top">
            <strong>Hushmand license portal</strong>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">Log out</button>
            </form>
        </header>
    @endauth
    <main class="wrap">
        @if (session('success'))
            <div class="alert alert-ok">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-err">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
    @auth
        @include('components.admin-password-modal')
    @endauth
</body>
</html>
