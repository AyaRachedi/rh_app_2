<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}"
                    alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">

                {{-- Dashboard --}}
                <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

<<<<<<< HEAD
                {{-- Chargés RH — Admin seulement --}}
                @if(auth()->user()->isAdmin())
=======
                @if(auth()->user()->isAdmin())
                <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}">
                        <i class="fas fa-users-cog"></i>
                        <p>Chargés RH</p>
                    </a>
                </li>
                @endif

>>>>>>> 65986da838a8aaa2b593b9ef19038bc5ee536b44
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Administration</h4>
                </li>

                <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}">
                        <i class="fas fa-users-cog"></i>
                        <p>Chargés RH</p>
                    </a>
                </li>
                @endif

                {{-- Apprentis --}}
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Gestion</h4>
                </li>

                <li class="nav-item {{ request()->is('apprentis*') ? 'active' : '' }}">
                    <a href="{{ route('apprentis.index') }}">
                        <i class="fas fa-graduation-cap"></i>
                        <p>Apprentis</p>
                    </a>
                </li>
                
                {{-- Profil --}}
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Compte</h4>
                </li>

                <li class="nav-item {{ request()->is('profile*') ? 'active' : '' }}">
                    <a href="{{ route('profile.edit') }}">
                        <i class="fas fa-user"></i>
                        <p>Mon Profil</p>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>