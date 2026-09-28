<!-- Sidebar (Offcanvas for mobile) -->
<div id="sidebar" class="bg-light d-md-block border-end">
    <div class="p-3">
        <h5 class="text-dark d-flex justify-content-between align-items-center">
            Admin Panel
            <button class="btn btn-sm d-lg-none" id="closeSidebar">
                <i class="fas fa-times"></i>
            </button>
        </h5>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li class="nav-item">
                <a class="nav-link text-dark" data-bs-toggle="collapse" href="#masterSubmenu" role="button"
                    aria-expanded="false" aria-controls="masterSubmenu">
                    <i class="fas fa-server me-2"></i>Master <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse ps-3" id="masterSubmenu">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('poliklinik.index') ? 'active' : '' }}"
                                href="{{ route('poliklinik.index') }}">Poliklinik</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dokter.index') ? 'active' : '' }}"
                                href="{{ route('dokter.index') }}">Dokter</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fasilitass.index') ? 'active' : '' }}"
                                href="{{ route('fasilitass.index') }}">Fasilitas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('holidays.index') ? 'active' : '' }}"
                                href="{{ route('holidays.index') }}">Holidays</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" data-bs-toggle="collapse" href="#jadwalSubmenu" role="button"
                    aria-expanded="false" aria-controls="jadwalSubmenu">
                    <i class="fas fa-calendar-alt me-2"></i>Jadwal <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse ps-3" id="jadwalSubmenu">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('template.index') ? 'active' : '' }}"
                                href="{{ route('template.index') }}">Template</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jadwal.index') ? 'active' : '' }}"
                                href="{{ route('jadwal.index') }}">Jadwal Dokter</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link text-dark" data-bs-toggle="collapse" href="#slidersSubmenu" role="button"
                    aria-expanded="false" aria-controls="slidersSubmenu">
                    <i class="fas fa-table me-1"></i> Sliders <i class="fas fa-chevron-down float-end"></i>
                </a>
                <div class="collapse ps-3" id="slidersSubmenu">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('promo.index') ? 'active' : '' }}"
                                href="{{ route('promo.index') }}">Promo</a>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('info.index') ? 'active' : '' }}"
                                href="{{ route('info.index') }}">Info</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('sdokter.index') ? 'active' : '' }}"
                                href="{{ route('sdokter.index') }}">Dokter</a>
                        </li> --}}
                    </ul>
                </div>
            </li>

            @if (auth()->user()->role_id === 1)
                <li class="nav-item">
                    <a class="nav-link text-dark" data-bs-toggle="collapse" href="#settingsSubmenu" role="button"
                        aria-expanded="false" aria-controls="settingsSubmenu">
                        <i class="fas fa-cog me-2"></i>Settings <i class="fas fa-chevron-down float-end"></i>
                    </a>
                    <div class="collapse ps-3" id="settingsSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.index') ? 'active' : '' }}"
                                    href="{{ route('user.index') }}">User Manajemen</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('slider.edit') ? 'active' : '' }}"
                                    href="{{ route('slider.edit') }}">Setting Slider</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link" style="color: inherit; text-decoration: none;"><i
                            class="fas fa-sign-out-alt me-2"></i>Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>
