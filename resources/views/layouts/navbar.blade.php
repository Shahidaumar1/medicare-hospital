<nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #1a56db;">
    <div class="container">
        <a class="navbar-brand text-white fw-bold fs-4" href="{{ route('home') }}">
            <i class="fas fa-hospital-alt me-2"></i>MediCare
        </a>
        <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
           <ul class="navbar-nav ms-auto align-items-center">
    <li class="nav-item">
        <a class="nav-link text-white px-3" href="{{ route('home') }}">
            <i class="fas fa-home me-1"></i>Home
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-white px-3" href="{{ route('doctors') }}">
            <i class="fas fa-user-md me-1"></i>Doctors
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-white px-3" href="{{ route('about') }}">
            <i class="fas fa-info-circle me-1"></i>About
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-white px-3" href="{{ route('contact') }}">
            <i class="fas fa-envelope me-1"></i>Contact
        </a>
    </li>
    @auth
        <li class="nav-item dropdown ms-2">
            <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                @if(Auth::user()->isAdmin())
                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</a></li>
                @elseif(Auth::user()->isDoctor())
                    <li><a class="dropdown-item" href="{{ route('doctor.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</a></li>
                @else
                    <li><a class="dropdown-item" href="{{ route('patient.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</a></li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    @else
        <li class="nav-item ms-2">
            <a class="nav-link text-white px-3" href="{{ route('login') }}">
                <i class="fas fa-sign-in-alt me-1"></i>Login
            </a>
        </li>
        <li class="nav-item">
            <a class="btn btn-light text-primary fw-bold ms-2 px-3 py-1"
               href="{{ route('register') }}">
                <i class="fas fa-user-plus me-1"></i>Register
            </a>
        </li>
    @endauth
</ul>
        </div>
    </div>
</nav>