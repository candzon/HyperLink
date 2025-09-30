<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">PRTL</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                @if (session('role') == 1)
                  <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Home</a></li>
                @endif
                {{-- <li><a href="{{ route('contact') }}">Contact</a></li> --}}
                @if (session('role') == 1)
                    <li class="dropdown"><a href="#"><span>Admin</span>
                            <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('adddepartment') }}">Department</a></li>
                            <li><a href="{{ route('addlink') }}">Link</a></li>
                        </ul>
                    </li>
                @endif
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list" href="{{ route('login') }}"></i>
        </nav>

        {{-- @if (!session('role') == 1)
            <a class="btn-getstarted bi bi-person-fill" href="{{ route('login') }}"></a>
        @endif --}}

        <!-- Logout Button -->
        @if (session('role') == 1)
            <a class="btn-getstarted bi bi-box-arrow-right" data-bs-toggle="modal" data-bs-target="#logoutModal"></a>
        @endif

    </div>
</header>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to logout?
            </div>
            <div class="modal-footer">
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- In Case for Future Development --}}
{{-- <li><a href="#">Dropdown 3</a></li>
<li><a href="#">Dropdown 4</a></li>
<li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i
            class="bi bi-chevron-down toggle-dropdown"></i></a>
    <ul>
        <li><a href="#">Deep Dropdown 1</a></li>
        <li><a href="#">Deep Dropdown 2</a></li>
        <li><a href="#">Deep Dropdown 3</a></li>
        <li><a href="#">Deep Dropdown 4</a></li>
        <li><a href="#">Deep Dropdown 5</a></li>
    </ul>
</li> --}}
