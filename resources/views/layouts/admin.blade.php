<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') – EDAP CMS</title>

    {{-- Bootstrap (for grid/utilities if needed, but mostly custom CSS) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- EDAP CMS Admin Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')
</head>
<body>

    {{-- Animated background blobs --}}
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

    <div class="app-shell">
        
        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="logo">
                    <img src="/assets/img/logo.png" alt="EDAP Logo" onerror="this.src='https://placehold.co/120x40?text=EDAP+CMS'">
                </a>
            </div>

            <div class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.home-page') }}" class="nav-item {{ request()->routeIs('admin.home-page') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    Home Page
                </a>
                
                <a href="{{ route('admin.story-page') }}" class="nav-item {{ request()->routeIs('admin.story-page') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    Story Page
                </a>

                <a href="{{ route('admin.modules') }}" class="nav-item {{ request()->routeIs('admin.modules') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                    Modules
                </a>
                
                <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    General Setting
                </a>
            </div>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="avatar">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name ?? 'Admin User' }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout" title="Logout">
                            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="main-content">
            <header class="topbar">
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                <div class="topbar-actions">
                    {{-- Add future topbar actions here (e.g. notifications) --}}
                </div>
            </header>

            <div class="content-scroll">
                @yield('content')
            </div>
        </main>

    </div>

    {{-- ── Toast Notifications ── --}}
    <div id="toast-container" style="
        position: fixed; top: 24px; right: 24px; z-index: 9999;
        display: flex; flex-direction: column; gap: 12px; pointer-events: none;
    "></div>

    {{-- ── Confirm Modal ── --}}
    <div id="confirm-overlay" style="
        display: none; position: fixed; inset: 0; z-index: 9998;
        background: rgba(15,45,61,0.45); backdrop-filter: blur(4px);
        align-items: center; justify-content: center;
    ">
        <div style="
            background: #fff; border-radius: 20px; padding: 36px 32px;
            max-width: 400px; width: 90%;
            box-shadow: 0 24px 60px rgba(0,90,120,.18), 0 4px 16px rgba(0,90,120,.08);
            border: 1px solid rgba(0,180,200,.12);
            animation: riseUp .25s cubic-bezier(.22,.68,0,1.2) both;
        ">
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
                <div style="
                    width:44px;height:44px;border-radius:12px;flex-shrink:0;
                    background:#fef2f2;display:grid;place-items:center;
                ">
                    <svg viewBox="0 0 24 24" width="22" height="22" stroke="#e05252" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <div style="font-size:15px;font-weight:700;color:#0f2d3d;">Are you sure?</div>
                    <div id="confirm-message" style="font-size:13px;color:#7a9aaa;margin-top:2px;">This action cannot be undone.</div>
                </div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;">
                <button id="confirm-cancel" style="
                    padding:10px 22px;font-family:inherit;font-size:13.5px;font-weight:700;
                    color:#3d5a6b;background:#eef7fa;border:1.5px solid #d4edf2;
                    border-radius:10px;cursor:pointer;transition:all .15s;
                ">Cancel</button>
                <button id="confirm-ok" style="
                    padding:10px 22px;font-family:inherit;font-size:13.5px;font-weight:700;
                    color:#fff;background:linear-gradient(90deg,#c0392b,#e05252);
                    border:none;border-radius:10px;cursor:pointer;
                    box-shadow:0 4px 14px rgba(224,82,82,.35);transition:all .15s;
                ">Delete</button>
            </div>
        </div>
    </div>

    <style>
        @keyframes toastIn {
            from { opacity:0; transform: translateX(40px); }
            to   { opacity:1; transform: translateX(0); }
        }
        @keyframes toastOut {
            from { opacity:1; transform: translateX(0); max-height:80px; margin-bottom:0; }
            to   { opacity:0; transform: translateX(40px); max-height:0; margin-bottom:-12px; }
        }
        .edap-toast {
            display: flex; align-items: flex-start; gap: 12px;
            min-width: 300px; max-width: 380px;
            padding: 16px 18px;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,90,120,.12), 0 2px 8px rgba(0,90,120,.06);
            pointer-events: all;
            animation: toastIn .35s cubic-bezier(.22,.68,0,1.2) both;
            position: relative; overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .edap-toast--success {
            background: #fff;
            border: 1.5px solid #a3e6c8;
        }
        .edap-toast--error {
            background: #fff;
            border: 1.5px solid #f5c6cb;
        }
        .edap-toast__icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: grid; place-items: center; flex-shrink: 0;
        }
        .edap-toast--success .edap-toast__icon { background: #edfaf4; }
        .edap-toast--error   .edap-toast__icon { background: #fef2f2; }
        .edap-toast__body { flex: 1; }
        .edap-toast__title {
            font-size: 13.5px; font-weight: 700; margin-bottom: 2px;
        }
        .edap-toast--success .edap-toast__title { color: #0f2d3d; }
        .edap-toast--error   .edap-toast__title { color: #0f2d3d; }
        .edap-toast__msg {
            font-size: 12.5px; line-height: 1.5;
        }
        .edap-toast--success .edap-toast__msg { color: #3d5a6b; }
        .edap-toast--error   .edap-toast__msg { color: #3d5a6b; }
        .edap-toast__close {
            background: none; border: none; cursor: pointer;
            color: #7a9aaa; padding: 2px; border-radius: 6px;
            line-height: 1; font-size: 18px; font-weight: 300;
            transition: color .15s;
        }
        .edap-toast__close:hover { color: #0f2d3d; }
        .edap-toast__bar {
            position: absolute; bottom: 0; left: 0; height: 3px;
            border-radius: 0 0 14px 14px;
            animation: none;
        }
        .edap-toast--success .edap-toast__bar { background: linear-gradient(90deg, #00b4c8, #22c55e); }
        .edap-toast--error   .edap-toast__bar { background: linear-gradient(90deg, #e05252, #f87171); }
        @keyframes shrink { from { width:100%; } to { width:0%; } }

        /* ── Edit Drawer ── */
        .edap-drawer-overlay {
            display: none; position: fixed; inset: 0; z-index: 9990;
            background: rgba(15,45,61,0.42); backdrop-filter: blur(4px);
        }
        .edap-drawer-overlay.open { display: block; }
        .edap-drawer {
            position: fixed; top: 0; right: 0;
            width: 500px; max-width: 96vw; height: 100vh;
            background: #fff; z-index: 9991;
            box-shadow: -8px 0 48px rgba(0,90,120,.16);
            display: flex; flex-direction: column;
            transform: translateX(100%);
            transition: transform .32s cubic-bezier(.22,.68,0,1);
        }
        .edap-drawer-overlay.open .edap-drawer { transform: translateX(0); }
        .edap-drawer-header {
            padding: 22px 28px; border-bottom: 1px solid rgba(0,180,200,.1);
            display: flex; align-items: center; justify-content: space-between;
            flex-shrink: 0; background: #fff;
        }
        .edap-drawer-body { flex: 1; overflow-y: auto; padding: 28px; }
        .edap-drawer-footer {
            padding: 18px 28px; border-top: 1px solid rgba(0,180,200,.1);
            display: flex; gap: 10px; justify-content: flex-end;
            flex-shrink: 0; background: #fff;
        }
        .edap-drawer-close {
            background: none; border: none; cursor: pointer;
            color: var(--text-muted); padding: 6px; border-radius: 8px;
            display: grid; place-items: center; transition: all .15s;
        }
        .edap-drawer-close:hover { background: var(--teal-light); color: var(--navy); }
        .edap-drawer-cancel {
            padding: 10px 22px; font-family: inherit; font-size: 13.5px; font-weight: 700;
            color: var(--text-body); background: var(--teal-light);
            border: 1.5px solid var(--border); border-radius: 10px; cursor: pointer; transition: all .15s;
        }
        .edap-drawer-cancel:hover { background: var(--border); }
        .edap-drawer-save {
            padding: 10px 26px; font-family: inherit; font-size: 13.5px; font-weight: 700;
            color: #fff; background: linear-gradient(90deg,#009aad,#00b4c8);
            border: none; border-radius: 10px; cursor: pointer;
            box-shadow: 0 4px 14px rgba(0,180,200,.3); transition: all .15s;
        }
        .edap-drawer-save:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,180,200,.4); }
        .edap-img-preview {
            width: 100%; max-height: 150px; object-fit: cover;
            border-radius: 10px; border: 1px solid var(--border); margin-bottom: 10px;
        }
        .edit-action-btn {
            border-radius: 8px; color: var(--teal-dark);
            border: 1px solid var(--teal); background: var(--teal-light);
            font-weight: 600; padding: 4px 12px; font-size: 12.5px;
            cursor: pointer; font-family: inherit; transition: all .15s; white-space: nowrap;
        }
        .edit-action-btn:hover { background: var(--teal); color: #fff; }
    </style>

    <script>
        // ── Toast system ──────────────────────────────────────────
        function showToast(type, title, message, duration = 4500) {
            const container = document.getElementById('toast-container');
            const icons = {
                success: `<svg viewBox="0 0 24 24" width="18" height="18" stroke="#22c55e" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`,
                error:   `<svg viewBox="0 0 24 24" width="18" height="18" stroke="#e05252" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>`,
            };
            const titles = { success: title || 'Success', error: title || 'Error' };

            const toast = document.createElement('div');
            toast.className = `edap-toast edap-toast--${type}`;
            toast.innerHTML = `
                <div class="edap-toast__icon">${icons[type]}</div>
                <div class="edap-toast__body">
                    <div class="edap-toast__title">${titles[type]}</div>
                    <div class="edap-toast__msg">${message}</div>
                </div>
                <button class="edap-toast__close" aria-label="Close">&times;</button>
                <div class="edap-toast__bar" style="width:100%;animation:shrink ${duration}ms linear forwards;"></div>
            `;
            container.appendChild(toast);

            const dismiss = () => {
                toast.style.animation = 'toastOut .3s ease forwards';
                setTimeout(() => toast.remove(), 300);
            };
            toast.querySelector('.edap-toast__close').addEventListener('click', dismiss);
            setTimeout(dismiss, duration);
        }

        // Fire server-side flash messages as toasts
        @if (session('success'))
            document.addEventListener('DOMContentLoaded', () => showToast('success', 'Saved', @json(session('success'))));
        @endif
        @if (session('status'))
            document.addEventListener('DOMContentLoaded', () => showToast('success', 'Status', @json(session('status'))));
        @endif
        @if (session('error'))
            document.addEventListener('DOMContentLoaded', () => showToast('error', 'Error', @json(session('error'))));
        @endif
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', () => showToast('error', 'Validation Error', {{ Js::from(implode('<br>', $errors->all())) }}));
        @endif

        // ── Confirm modal ─────────────────────────────────────────
        (function () {
            let pendingForm = null;
            const overlay  = document.getElementById('confirm-overlay');
            const msgEl    = document.getElementById('confirm-message');
            const cancelBtn= document.getElementById('confirm-cancel');
            const okBtn    = document.getElementById('confirm-ok');

            overlay.style.display = 'none';

            function openConfirm(message, form) {
                pendingForm = form;
                msgEl.textContent = message || 'This action cannot be undone.';
                overlay.style.display = 'flex';
            }
            function closeConfirm() {
                overlay.style.display = 'none';
                pendingForm = null;
            }

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!form.dataset.confirm) return;
                e.preventDefault();
                openConfirm(form.dataset.confirm, form);
            });

            cancelBtn.addEventListener('click', closeConfirm);
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeConfirm();
            });
            okBtn.addEventListener('click', function () {
                if (pendingForm) {
                    pendingForm.removeAttribute('data-confirm');
                    pendingForm.submit();
                }
                closeConfirm();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeConfirm();
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
