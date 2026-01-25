<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Stock - @yield('title')</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 80px;
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --sidebar-bg: #1e293b;
            --body-bg: #f9fafb;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: #1f2937;
            overflow-x: hidden;
        }

        /* Sidebar Modern Style */
        .sidebar {
            background: var(--sidebar-bg);
            color: #f8fafc;
            height: 100vh;
            width: var(--sidebar-width);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.1) transparent;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .sidebar-brand span,
        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .nav-header,
        .sidebar.collapsed .user-info-text {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 0.75rem 0;
            margin: 0.2rem 0.75rem;
        }

        .sidebar.collapsed .nav-link i {
            margin: 0;
            font-size: 1.25rem;
        }

        .sidebar.collapsed .sidebar-brand {
            justify-content: center;
            padding: 1.5rem 0;
        }

        .sidebar.collapsed .px-3 {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }

        .sidebar.collapsed .p-3 {
            padding: 0.5rem !important;
            display: flex;
            justify-content: center;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.2);
        }

        .sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 1rem;
        }

        .sidebar-brand i {
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .nav-link {
            color: #94a3b8;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            border-radius: 8px;
            margin: 0.2rem 1rem;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
        }

        .nav-link.active {
            color: #fff;
            background: var(--primary-color);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .nav-link i {
            font-size: 1.1rem;
        }

        .nav-header {
            padding: 1rem 1.5rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.05em;
        }

        /* Main Content wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main-wrapper.collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Top Navbar */
        .topbar {
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .main-content {
            padding: 2rem;
            flex: 1;
        }

        /* Modern Card Styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #f3f4f6;
            padding: 1.25rem;
            font-weight: 600;
        }

        /* Utility classes */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .badge {
            padding: 0.5em 0.8em;
            border-radius: 6px;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar d-none d-md-block" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-box-seam"></i>
            <span>ERP STOCK</span>
        </div>

        <div class="px-3 mb-4 mt-2">
            <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                @if(Session::has('user_id'))
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                            {{ strtoupper(substr(Session::get('user_name'), 0, 1)) }}
                        </div>
                        <div class="overflow-hidden user-info-text">
                            <p class="mb-0 small fw-bold text-truncate">{{ Session::get('user_name') }}</p>
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;">ID: {{ Session::get('user_id') }}</p>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login.form') }}" class="btn btn-sm btn-outline-light w-100 user-info-text">Se connecter</a>
                @endif
            </div>
        </div>

        <ul class="nav flex-column">
            <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
            </a></li>
            
            <li class="nav-header">Référentiels</li>
            <li><a href="{{ route('fournisseurs.index') }}" class="nav-link {{ request()->routeIs('fournisseurs.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> <span>Fournisseurs</span>
            </a></li>
            <li><a href="{{ route('depots.index') }}" class="nav-link {{ request()->routeIs('depots.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt-fill"></i> <span>Dépôts</span>
            </a></li>
            <li><a href="{{ route('unites.index') }}" class="nav-link {{ request()->routeIs('unites.*') ? 'active' : '' }}">
                <i class="bi bi-rulers"></i> <span>Unités</span>
            </a></li>
            <li><a href="{{ route('taxes.index') }}" class="nav-link {{ request()->routeIs('taxes.*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i> <span>Taxes</span>
            </a></li>

            <li class="nav-header">Flux Achats</li>
            <li><a href="{{ route('demandes-achat.index') }}" class="nav-link {{ request()->routeIs('demandes-achat.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-plus-fill"></i> <span>Demandes</span>
            </a></li>
            <li><a href="{{ route('bons-commande.index') }}" class="nav-link {{ request()->routeIs('bons-commande.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check-fill"></i> <span>Commandes</span>
            </a></li>

            <li class="nav-header">Inventaire & Stock</li>
            <li><a href="{{ route('produits.index') }}" class="nav-link {{ request()->routeIs('produits.*') ? 'active' : '' }}">
                <i class="bi bi-box-fill"></i> <span>Produits</span>
            </a></li>
            <li><a href="{{ route('mouvements.index') }}" class="nav-link {{ request()->routeIs('mouvements.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> <span>Mouvements</span>
            </a></li>
            <li><a href="{{ route('virements.index') }}" class="nav-link {{ request()->routeIs('virements.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-repeat"></i> <span>Virements</span>
            </a></li>
            <li><a href="{{ route('inventaires.index') }}" class="nav-link {{ request()->routeIs('inventaires.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check-fill"></i> <span>Inventaires</span>
            </a></li>

            <li class="nav-header">Ventes</li>
            <li><a href="{{ route('ventes.create') }}" class="nav-link {{ request()->routeIs('ventes.create') ? 'active' : '' }}">
                <i class="bi bi-shop"></i> <span>Caisse Directe</span>
            </a></li>
            <li><a href="{{ route('ventes.index') }}" class="nav-link {{ request()->routeIs('ventes.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> <span>Historique</span>
            </a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn d-md-none p-0 me-3" type="button" id="toggleSidebarMobile">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <button class="btn d-none d-md-block p-0 me-3" type="button" id="toggleSidebarDesktop">
                    <i class="bi bi-text-indent-left fs-3"></i>
                </button>
                <h5 class="mb-0 fw-bold">@yield('title')</h5>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative me-3">
                    <i class="bi bi-bell fs-5 text-muted"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </div>
                <div class="vr mx-2 text-muted opacity-25" style="height: 30px;"></div>
                <div class="d-flex align-items-center gap-2">
                    <span class="small fw-medium d-none d-sm-inline">{{ Session::get('user_name', 'Invité') }}</span>
                    <i class="bi bi-person-circle fs-4 text-muted"></i>
                </div>
            </div>
        </header>

        <main class="main-content">
            <!-- Alertes Modernes -->
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
        
        <footer class="py-3 px-4 bg-white border-top mt-auto">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0 small text-muted">&copy; 2026 ERP STOCK. Tous droits réservés.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted small text-decoration-none">Support</a>
                    <a href="#" class="text-muted small text-decoration-none">Documentation</a>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.querySelector('.main-wrapper');
        const toggleMobile = document.getElementById('toggleSidebarMobile');
        const toggleDesktop = document.getElementById('toggleSidebarDesktop');
        const desktopIcon = toggleDesktop?.querySelector('i');

        // Restore sidebar state
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            sidebar?.classList.add('collapsed');
            mainWrapper?.classList.add('collapsed');
            if (desktopIcon) {
                desktopIcon.classList.replace('bi-text-indent-left', 'bi-text-indent-right');
            }
        }

        // Mobile toggle
        toggleMobile?.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebar.classList.toggle('d-none');
        });

        // Desktop toggle
        toggleDesktop?.addEventListener('click', function() {
            const isCollapsed = sidebar.classList.toggle('collapsed');
            mainWrapper.classList.toggle('collapsed');
            
            // Update icon
            if (isCollapsed) {
                desktopIcon.classList.replace('bi-text-indent-left', 'bi-text-indent-right');
            } else {
                desktopIcon.classList.replace('bi-text-indent-right', 'bi-text-indent-left');
            }

            // Save state
            localStorage.setItem('sidebar-collapsed', isCollapsed);
        });
    </script>
    @yield('scripts')
</body>
</html>