<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Sinar Mart')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 254px;
            --brand-teal: #0F766E;
            --brand-emerald: #059669;
            --brand-teal-deep: #115E59;
            --brand-teal-soft: #F0FDFA;
            --brand-teal-border: #CCFBF1;
            --page-bg: #F4F9F8;
            --sidebar-bg: #0B2422;
            --sidebar-text: #CCFBF1;
            --text-dark: #0F172A;
        }

        body {
            background-color: var(--page-bg);
            color: var(--text-dark);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #0E2B29 0%, var(--sidebar-bg) 100%);
            color: var(--sidebar-text);
            flex-shrink: 0;
            border-right: 1px solid rgba(153, 246, 228, 0.08);
        }

        .sidebar .brand-box {
            padding: 1.2rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .brand-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(5, 150, 105, 0.28);
            flex-shrink: 0;
        }

        .sidebar .nav-link {
            color: #B2DFDB;
            border-radius: 12px;
            padding: 0.62rem 0.9rem;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.32);
        }

        .btn-logout-soft {
            border-radius: 12px;
            border: 1px solid rgba(153, 246, 228, 0.25);
            background-color: rgba(255, 255, 255, 0.04);
            color: #E6FFFA;
            padding: 0.5rem 0.85rem;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .btn-logout-soft:hover,
        .btn-logout-soft:focus {
            background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
            border-color: transparent;
            color: #ffffff;
        }

        .content-wrapper {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #E2ECEA;
            padding: 0.8rem 1.5rem;
        }

        .role-badge-teal {
            background-color: var(--brand-teal-soft);
            color: var(--brand-teal-deep);
            border: 1px solid var(--brand-teal-border);
            border-radius: 999px;
            padding: 0.28rem 0.65rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .card-clean {
            border: 1px solid #E2ECEA;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05);
        }

        .alert {
            border-radius: 14px;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: calc(-1 * var(--sidebar-width));
                z-index: 1050;
                transition: left 0.25s ease;
            }
            .sidebar.show {
                left: 0;
            }
        }
    </style>
</head>
<body>
@php
    $user = auth()->user();
    $peran = $user?->peran;
@endphp

<div class="d-flex">
    {{-- Sidebar --}}
    <aside class="sidebar d-flex flex-column" id="sidebarMenu">
        <div class="brand-box d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="brand-icon-box"><i class="bi bi-shop fs-6"></i></span>
                <div>
                    <div class="fw-bold lh-1">Sinar Mart</div>
                    <small style="font-size: 0.75rem; color: #99F6E4;">Panel Operasional</small>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-dark rounded-3 d-md-none" id="closeSidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="p-3 flex-grow-1">
            <div class="text-uppercase fw-semibold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.06em; color: #5EEAD4;">
                Menu Utama
            </div>

            @if ($peran === 'pemilik')
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Data Barang &amp; Stok
                </a>
                <a href="{{ route('penerimaan.index') }}" class="nav-link {{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Penerimaan &amp; Verifikasi
                </a>
                <a href="{{ route('transaksi.index') }}" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Status Transaksi
                </a>
                <a href="{{ route('retur.index') }}" class="nav-link {{ request()->routeIs('retur.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i> Persetujuan Retur
                </a>
                <a href="{{ route('shift.index') }}" class="nav-link {{ request()->routeIs('shift.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i> Ringkasan Shift
                </a>
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>
                <a href="{{ route('laporan.jejak') }}" class="nav-link {{ request()->routeIs('laporan.jejak') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Jejak Perubahan
                </a>
            @elseif ($peran === 'admin_gudang')
                <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Data Barang &amp; Stok
                </a>
                <a href="{{ route('penerimaan.index') }}" class="nav-link {{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Penerimaan Barang
                </a>
            @elseif ($peran === 'kasir')
                <a href="{{ route('shift.index') }}" class="nav-link {{ request()->routeIs('shift.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i> Shift &amp; Kasir
                </a>
                <a href="{{ route('retur.index') }}" class="nav-link {{ request()->routeIs('retur.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i> Pengajuan Retur
                </a>
            @endif
        </div>

        <div class="p-3 border-top border-light border-opacity-10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout-soft w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="content-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-3 btn-sm d-md-none" id="toggleSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h6 class="mb-0 fw-bold text-dark">@yield('page_title', 'Toko Sinar Mart')</h6>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="role-badge-teal">
                    {{ strtoupper(str_replace('_', ' ', $peran ?? '')) }}
                </span>
                <span class="small fw-semibold text-dark">{{ $user?->nama }}</span>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebarMenu');
    document.getElementById('toggleSidebar')?.addEventListener('click', () => sidebar.classList.toggle('show'));
    document.getElementById('closeSidebar')?.addEventListener('click', () => sidebar.classList.remove('show'));
</script>
</body>
</html>