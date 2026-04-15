<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --sidebar-w:240px;--bg:#0f0f13;--sidebar-bg:#16161d;--sidebar-border:rgba(255,255,255,0.06);
            --accent:#7c6af7;--accent-soft:rgba(124,106,247,0.12);--accent-glow:rgba(124,106,247,0.25);
            --text:#f0eff5;--text-muted:#8b899e;--text-dim:#5a5870;
            --surface:#1c1b25;--surface-2:#232330;--border:rgba(255,255,255,0.07);
            --success:#2dce89;--warning:#fb6340;--info:#11cdef;--danger:#f5365c;
            --radius:10px;--radius-lg:14px;
        }
        html,body{height:100%}
        body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh;font-size:14px;line-height:1.6}
        .sidebar{width:var(--sidebar-w);min-height:100vh;background:var(--sidebar-bg);border-right:1px solid var(--sidebar-border);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100}
        .sidebar-logo{padding:28px 24px 22px;border-bottom:1px solid var(--sidebar-border)}
        .logo-mark{display:flex;align-items:center;gap:10px;text-decoration:none}
        .logo-icon{width:34px;height:34px;background:var(--accent);border-radius:8px;display:flex;align-items:center;justify-content:center}
        .logo-icon svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2}
        .logo-text{font-family:'Space Grotesk',sans-serif;font-size:16px;font-weight:600;color:var(--text);letter-spacing:-0.3px}
        .logo-sub{font-size:10px;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase;margin-top:1px}
        .sidebar-nav{flex:1;padding:14px 12px}
        .nav-label{font-size:10px;letter-spacing:1.2px;text-transform:uppercase;color:var(--text-dim);padding:0 12px;margin:16px 0 6px;font-weight:500;display:block}
        .nav-link{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;color:var(--text-muted);text-decoration:none;font-size:13.5px;font-weight:400;transition:all 0.15s;margin-bottom:2px}
        .nav-link:hover{background:rgba(255,255,255,0.04);color:var(--text)}
        .nav-link.active{background:var(--accent-soft);color:var(--accent);font-weight:500}
        .nav-link svg{width:16px;height:16px;opacity:0.7;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:1.8}
        .nav-link.active svg{opacity:1}
        .sidebar-footer{padding:14px 12px;border-top:1px solid var(--sidebar-border)}
        .user-card{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;background:var(--surface)}
        .user-avatar{width:32px;height:32px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#fff;flex-shrink:0}
        .user-info{flex:1;min-width:0}
        .user-name{font-size:13px;font-weight:500;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .logout-btn{background:none;border:none;cursor:pointer;color:var(--text-dim);padding:4px;border-radius:6px;transition:color 0.15s;display:flex}
        .logout-btn:hover{color:var(--danger)}
        .logout-btn svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8}
        .main-wrapper{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh}
        .topbar{height:60px;background:var(--bg);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:50}
        .topbar-title{font-family:'Space Grotesk',sans-serif;font-size:16px;font-weight:600;color:var(--text)}
        .topbar-right{display:flex;align-items:center;gap:8px}
        .live-dot{width:7px;height:7px;border-radius:50%;background:var(--success)}
        .live-label{font-size:12px;color:var(--text-muted)}
        .page-content{padding:28px;flex:1}
        .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden}
        .card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
        .card-title{font-family:'Space Grotesk',sans-serif;font-size:15px;font-weight:600;color:var(--text)}
        .card-body{padding:20px}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:500;border:none;cursor:pointer;text-decoration:none;transition:all 0.15s;font-family:'DM Sans',sans-serif}
        .btn-primary{background:var(--accent);color:#fff}
        .btn-primary:hover{background:#6b59e8;color:#fff}
        .btn-sm{padding:5px 10px;font-size:12px;border-radius:6px}
        .btn-ghost{background:transparent;color:var(--text-muted);border:1px solid var(--border)}
        .btn-ghost:hover{background:var(--surface-2);color:var(--text)}
        .btn-info-ghost{background:transparent;color:var(--info);border:1px solid rgba(17,205,239,0.3)}
        .btn-info-ghost:hover{background:rgba(17,205,239,0.08)}
        .btn-warning-ghost{background:transparent;color:var(--warning);border:1px solid rgba(251,99,64,0.3)}
        .btn-warning-ghost:hover{background:rgba(251,99,64,0.08)}
        .btn-danger-ghost{background:transparent;color:var(--danger);border:1px solid rgba(245,54,92,0.3)}
        .btn-danger-ghost:hover{background:rgba(245,54,92,0.1)}
        .data-table{width:100%;border-collapse:collapse}
        .data-table th{text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-dim);font-weight:500;padding:10px 16px;border-bottom:1px solid var(--border)}
        .data-table td{padding:13px 16px;color:var(--text-muted);border-bottom:1px solid rgba(255,255,255,0.03);font-size:13.5px}
        .data-table tr:last-child td{border-bottom:none}
        .data-table tr:hover td{background:rgba(255,255,255,0.02);color:var(--text)}
        .data-table td.col-primary{color:var(--text);font-weight:500}
        .form-group{margin-bottom:18px}
        .form-label{display:block;font-size:11px;font-weight:500;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.6px}
        .form-control{width:100%;background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:10px 14px;font-size:14px;color:var(--text);font-family:'DM Sans',sans-serif;transition:border-color 0.15s;outline:none}
        .form-control:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-glow)}
        .form-control::placeholder{color:var(--text-dim)}
        textarea.form-control{resize:vertical;min-height:100px}
        select.form-control option{background:var(--surface)}
        .badge{display:inline-flex;align-items:center;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-accent{background:var(--accent-soft);color:var(--accent)}
        .badge-success{background:rgba(45,206,137,0.12);color:var(--success)}
        .alert{padding:12px 16px;border-radius:var(--radius);font-size:13.5px;margin-bottom:20px}
        .alert-success{background:rgba(45,206,137,0.1);border:1px solid rgba(45,206,137,0.3);color:var(--success)}
        .alert-danger{background:rgba(245,54,92,0.1);border:1px solid rgba(245,54,92,0.3);color:var(--danger)}
        .flex{display:flex}.items-center{align-items:center}.justify-between{justify-content:space-between}
        .gap-2{gap:8px}.gap-3{gap:12px}.mb-4{margin-bottom:20px}.mb-6{margin-bottom:28px}
        .text-muted{color:var(--text-muted)}.text-sm{font-size:12px}
        .page-header{margin-bottom:24px}
        .page-heading{font-family:'Space Grotesk',sans-serif;font-size:22px;font-weight:600;color:var(--text)}
        .page-sub{font-size:13px;color:var(--text-muted);margin-top:3px}
        .invalid-feedback{color:var(--danger);font-size:12px;margin-top:4px;display:block}
        .is-invalid{border-color:var(--danger)!important}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo">
        <a href="{{ route('admin.dashboard') }}" class="logo-mark">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            </div>
            <div>
                <div class="logo-text">Portfolio</div>
                <div class="logo-sub">Admin Panel</div>
            </div>
        </a>
    </div>
    <nav class="sidebar-nav">
        <span class="nav-label">Main</span>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>
        <span class="nav-label">Content</span>
        <a href="{{ route('admin.hero.index') }}" class="nav-link {{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            Hero
        </a>
        <a href="{{ route('admin.category.index') }}" class="nav-link {{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h12"/></svg>
            Categories
        </a>
        <a href="{{ route('admin.product.index') }}" class="nav-link {{ request()->routeIs('admin.product.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="2" y="3" width="9" height="9" rx="1"/><rect x="13" y="3" width="9" height="9" rx="1"/><rect x="2" y="13" width="9" height="9" rx="1"/><rect x="13" y="13" width="9" height="9" rx="1"/></svg>
            Products
        </a>
        <span class="nav-label">Site</span>
        <a href="{{ route('index') }}" target="_blank" class="nav-link">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20M12 2a14.5 14.5 0 0 1 0 20M2 12h20"/></svg>
            View Site
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
            </div>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="logout-btn" title="Logout">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
<div class="main-wrapper">
    <header class="topbar">
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-right">
            <div class="live-dot"></div>
            <span class="live-label">Live</span>
        </div>
    </header>
    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>