<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{ route('dashboard.admin') }}" class="brand-link">
    <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">Pondok Cemerlang</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- User Panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">{{ Auth::user()->name }}</a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu" data-accordion="false">

        <li class="nav-header">DASHBOARD</li>
        <li class="nav-item">
          <a href="{{ route('dashboard.admin') }}" class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-header">MANAJEMEN</li>
        <li class="nav-item">
          <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-users-cog"></i>
            <p>Manajemen User</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('santri.index') }}" class="nav-link {{ request()->routeIs('santri*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-graduate"></i>
            <p>Data Santri</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('wali.index') }}" class="nav-link {{ request()->routeIs('wali*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-friends"></i>
            <p>Data Wali Santri</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('scan.index') }}" class="nav-link {{ request()->routeIs('scan*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-qrcode"></i>
            <p>Scan Kehadiran</p>
          </a>
        </li>

        <li class="nav-header">LAINNYA</li>
        <li class="nav-item">
          <a href="{{ route('log.index') }}" class="nav-link {{ request()->routeIs('log*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-clipboard-list"></i>
            <p>Data Logs</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="" class="nav-link"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Keluar</p>
          </a>
          <form id="logout-form" action="" method="POST" style="display: none;">
            @csrf
          </form>
        </li>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
