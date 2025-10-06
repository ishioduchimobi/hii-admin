<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile border-bottom">
        <a href="#" class="nav-link flex-column">
            <div class="nav-profile-image">
            <img src="assets/images/faces/face.png" alt="profile" />
            <!--change to offline or busy as needed-->
            </div>
            <div class="nav-profile-text d-flex ms-0 mb-3 flex-column">
            <span class="font-weight-semibold mb-1 mt-2 text-center">{{ $user->first_name .' '. $user->last_name }}</span>
            <span class="text-secondary icon-sm text-center">{{ $user->wallet->currency .' '. $user->wallet->balance }}</span>
            </div>
        </a>
        </li>
        <li class="nav-item pt-3">
        <a class="nav-link d-block" href="{{ route('dashboard') }}">
            <img class="sidebar-brand-logo" src="assets/images/logo.png" alt="" />
            <img class="sidebar-brand-logomini" src="assets/images/logo-mini.png" alt="" />
            {{-- <div class="small font-weight-light pt-1">{{ env('APP_NAME') }}</div> --}}
        </a>
        {{-- <form class="d-flex align-items-center" action="#">
            <div class="input-group">
            <div class="input-group-prepend">
                <i class="input-group-text border-0 mdi mdi-magnify"></i>
            </div>
            <input type="text" class="form-control border-0" placeholder="Search" />
            </div>
        </form> --}}
        </li>
        {{-- <li class="pt-2 pb-1">
        <span class="nav-item-head">Template Pages</span>
        </li> --}}
        <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="mdi mdi-compass-outline menu-icon"></i>
            <span class="menu-title">Dashboard</span>
        </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#business-menu" aria-expanded="false" aria-controls="business-menu">
                <i class="mdi mdi-briefcase menu-icon"></i>
                <span class="menu-title">Business</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="business-menu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('create-business') }}">Create Business</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('business-list') }}">List Business</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#profile-menu" aria-expanded="false" aria-controls="profile-menu">
                <i class="mdi mdi-account-check menu-icon"></i>
                <span class="menu-title">Profile</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="profile-menu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile') }}">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('password') }}">Change Password</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
        <a class="nav-link" href="{{ route('download') }}">
            <i class="mdi mdi-download menu-icon"></i>
            <span class="menu-title">Download Offline App</span>
        </a>
        </li>
        <br>
        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-sm btn-danger">
                <i class="mdi mdi-logout menu-icon"></i>
                <span class="menu-title">LogOut</span>
            </button>
        </li>
    </ul>
</nav>