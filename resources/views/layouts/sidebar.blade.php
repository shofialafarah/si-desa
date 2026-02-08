@php
    $menus = [
        1 => [
            (object) [
                'title' => 'Dashboard',
                'path' => 'dashboard',
                'icon' => 'fas fa-fw fa-tachometer-alt',
            ],
            (object) [
                'title' => 'Penduduk',
                'path' => 'penduduk',
                'icon' => 'fas fa-fw fa-users',
            ],
            (object) [
                'title' => 'Daftar Akun',
                'path' => 'daftar-akun',
                'icon' => 'fas fa-fw fa-user',
            ],
            (object) [
                'title' => 'Permintaan Akun',
                'path' => 'permintaan-akun',
                'icon' => 'fas fa-fw fa-table',
            ],
            (object) [
                'title' => 'Aduan Warga',
                'path' => 'complaint',
                'icon' => 'fas fa-fw fa-scroll',
            ],
            (object) [
                'title' => 'Master RW',
                'path' => 'rw-unit',
                'icon' => 'fas fa-fw fa-database',
            ],
        ],
        2 => [
            (object) [
                'title' => 'Dashboard',
                'path' => 'dashboard',
                'icon' => 'fas fa-fw fa-tachometer-alt',
            ],
            (object) [
                'title' => 'Pengaduan',
                'path' => 'complaint',
                'icon' => 'fas fa-fw fa-scroll',
            ],
        ],
    ];
@endphp

<style>
    /* Modern Sidebar Styling */
    #accordionSidebar {
        background: linear-gradient(0deg,rgba(195, 82, 34, 1) 0%, rgba(253, 187, 45, 1) 100%); !important;
        box-shadow: 4px 0 20px rgba(255, 107, 53, 0.2);
    }

    /* Modern Brand */
    .sidebar .sidebar-brand {
        padding: 1.5rem 1rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 0 0 20px 20px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .sidebar .sidebar-brand:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: scale(1.02);
    }

    .sidebar .sidebar-brand-text {
        font-weight: 700;
        font-size: 1.3rem;
        color: white !important;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 !important;
    }

    .sidebar .sidebar-brand-text img {
        height: 40px !important;
        width: 40px !important;
        border-radius: 12px;
        padding: 5px;
        background: white;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* Modern Divider */
    .sidebar .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        margin: 0.5rem 1rem;
    }

    /* Modern Nav Items */
    .sidebar .nav-item {
        margin: 0.3rem 0.8rem;
    }

    .sidebar .nav-item .nav-link {
        border-radius: 15px;
        padding: 0.9rem 1rem;
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .sidebar .nav-item .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        transition: all 0.4s ease;
        z-index: 0;
    }

    .sidebar .nav-item .nav-link:hover {
        background: rgba(255, 255, 255, 0.15);
        color: white !important;
        transform: translateX(3px);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
        border-radius: 50px 20px 20px 50px;
    }

    .sidebar .nav-item .nav-link:hover::before {
        left: 0;
    }

    /* Active State */
    .sidebar .nav-item.active .nav-link {
        background: white !important;
        color: #ff6b35 !important;
        font-weight: 700;
        margin-right: -15px;
        border-radius: 50px 20px 20px 50px;
        /* kanan lebih besar */
    }

    .sidebar .nav-item.active .nav-link i {
        color: #ff6b35 !important;
    }

    .sidebar .nav-item.active .nav-link span {
        background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Icons */
    .sidebar .nav-item .nav-link i {
        font-size: 1.1rem;
        margin-right: 0.8rem;
        width: 25px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .sidebar .nav-item .nav-link span {
        position: relative;
        z-index: 1;
    }

    .sidebar .nav-item .nav-link:hover i {
        transform: scale(1.2) rotate(5deg);
    }

    /* Sidebar Toggler */
    #sidebarToggle {
        width: 40px;
        height: 40px;

        color: #ff6b35;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    #sidebarToggle:hover {
        /* background: #fff5f0 !important; */
        transform: rotate(180deg);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
    }

    /* Collapsed Sidebar */
    .sidebar.toggled {
        width: 6.5rem !important;
    }

    .sidebar.toggled .nav-item .nav-link span {
        display: none;
    }

    .sidebar.toggled .nav-item .nav-link i {
        font-size: 1.3rem;
        margin-right: 0;
    }

    .sidebar.toggled .sidebar-brand-text span {
        display: none;
    }

    .sidebar.toggled .sidebar-brand-text {
        justify-content: center;
    }

    /* Smooth Animations */
    .sidebar .nav-item .nav-link,
    .sidebar .nav-item .nav-link i,
    .sidebar .sidebar-brand {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
        <div class="sidebar-brand-text">
            <img src="{{ asset('images/logo_desa.png') }}" alt="Logo Desa">
            <span>SI Desa</span>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Items -->
    @auth
        @foreach ($menus[auth()->user()->role_id] as $menu)
            <li class="nav-item {{ request()->is($menu->path . '*') ? 'active' : '' }}">
                <a class="nav-link" href="/{{ $menu->path }}">
                    <i class="{{ $menu->icon }}"></i>
                    <span>{{ $menu->title }}</span>
                </a>
            </li>
        @endforeach
    @endauth

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>

    </div>
</ul>
