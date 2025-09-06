<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <img src="{{ asset('/logo.png') }}" class="img-fluid mx-auto" alt="logo"
                style="max-height: 60px; max-width: 160px;">
        </div>

        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item pc-caption"><label>Master Data</label><i class="ti ti-database"></i></li>

                <li class="pc-item">
                    <a href="{{ route('hospitals.index') }}"
                        class="pc-link {{ request()->routeIs('hospitals.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="ti ti-building-hospital"></i></span>
                        <span class="pc-mtext">Rumah Sakit</span>
                    </a>
                </li>

                <li class="pc-item">
                    <a href="{{ route('patients.index') }}"
                        class="pc-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                        <span class="pc-micon"><i class="ti ti-users"></i></span>
                        <span class="pc-mtext">Pasien</span>
                    </a>
                </li>

                <li class="pc-item pc-caption"><label>Akun</label><i class="ti ti-user"></i></li>
                <li class="pc-item">
                    <a href="#" id="btnLogout" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-power"></i></span>
                        <span class="pc-mtext">Logout</span>
                    </a>
                </li>
            </ul>

            <div class="card text-center mt-3">
                <div class="card-body">
                    <img src="{{ asset('template/images/img-navbar-card.png') }}" alt="images" class="img-fluid mb-2">
                    <h5>Selamat Datang</h5>
                    <p class="mb-2">{{ auth()->user()->name ?? auth()->user()->username }}</p>
                </div>
            </div>
        </div>
    </div>
</nav>
