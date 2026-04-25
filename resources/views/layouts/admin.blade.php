<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Адмін-панель') — Flowers Ukraine</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="admin-layout">
    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            🌸 Flowers <span>Ukraine</span><br>
            <small style="font-size:11px;opacity:0.6;font-weight:400;">Адмін-панель</small>
        </div>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                📊 Дашборд
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                🌺 Товари
            </a>
            <a href="{{ route('admin.promotions.index') }}" class="{{ request()->routeIs('admin.promotions*') ? 'active' : '' }}">
                🏷️ Акції
            </a>
            <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
                ✉️ Повідомлення
                @php $unread = \App\Models\Message::where('is_read', false)->count(); @endphp
                @if($unread > 0)
                    <span class="badge-count">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('home') }}" target="_blank" style="margin-top:20px;border-top:1px solid rgba(255,255,255,0.1);padding-top:20px;">
                🌐 На сайт ↗
            </a>
        </nav>
        <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,0.1);">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);width:100%;">
                    🚪 Вийти
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="admin-main">
        <div class="admin-topbar">
            <h1>@yield('page_title', 'Дашборд')</h1>
            <div style="font-size:13px;color:#888;">
                Адміністратор
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom:16px;">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom:16px;">❌ {{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
