<div class="main-navbar shadow-sm sticky-top bg-white">

    {{-- 1. Top Header (Dynamic Info) --}}
    <div class="top-navbar bg-primary text-white py-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 d-none d-md-block">
                    <span class="small"><i class="fa fa-envelope me-1"></i> {{ $appSetting->email ?? 'support@eshop.com' }}</span>
                    <span class="small ms-3"><i class="fa fa-phone me-1"></i> {{ $appSetting->phone1 ?? '+8801700000000' }}</span>
                </div>
                <div class="col-md-4 col-12 text-center">
                    <span class="fw-bold small">Welcome to {{ $appSetting->website_name ?? 'E-Shop' }}</span>
                </div>
                <div class="col-md-4 col-12 text-end">
                    <div class="d-inline-block">
                        <select class="form-select form-select-sm d-inline-block w-auto border-0 text-white bg-transparent" style="font-size: 12px; cursor: pointer;">
                            <option value="en" class="text-dark">English</option>
                            <option value="bn" class="text-dark">Bangla</option>
                        </select>
                        <button class="btn btn-sm text-white ms-2" id="darkModeBtn" style="font-size: 12px;">
                            <i class="fa fa-moon"></i> Dark
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Middle Navbar (Logo, Search, Actions) --}}
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            {{-- Dynamic Logo --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                @if($appSetting && $appSetting->website_logo)
                    <img src="{{ asset('assets/uploads/settings/'.$appSetting->website_logo) }}" alt="Logo" width="45px" class="me-2">
                @else
                    <h3 class="fw-bold text-primary m-0">E-Shop</h3>
                @endif
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                {{-- Modern Search Bar --}}
                <div class="mx-auto col-md-6">
                    <form action="#" method="GET">
                        <div class="input-group border rounded-pill overflow-hidden shadow-sm">
                            <input type="search" class="form-control border-0 ps-4" id="searchInput" placeholder="Search for products..." aria-label="Search">
                            <button type="button" class="btn bg-white border-start text-secondary" onclick="startVoiceSearch()">
                                <i class="fa fa-microphone"></i>
                            </button>
                            <button class="btn btn-primary px-4" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">

                    {{-- Order Tracking --}}
                    <li class="nav-item me-3">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('order.track') }}">
                            <i class="fa fa-truck me-1 text-muted"></i> Track Order
                        </a>
                    </li>

                    {{-- Cart --}}
                    <li class="nav-item me-3 position-relative">
                        <a class="nav-link" href="{{ route('cart.view') }}">
                            <i class="fa fa-shopping-cart fa-lg text-dark"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count" style="font-size: 10px;">
                                0
                            </span>
                        </a>
                    </li>

                    {{-- Auth Links --}}
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-primary btn-sm rounded-pill px-3 me-2" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm rounded-pill px-3" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">

                                {{-- Admin Link --}}
                                @if(Auth::user()->role_as == '1')
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fa fa-tachometer-alt me-2"></i> Dashboard</a></li>
                                @endif

                                <li><a class="dropdown-item" href="#"><i class="fa fa-user me-2"></i> My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ url('my-orders') }}"><i class="fa fa-list me-2"></i> My Orders</a></li> {{-- Link Fixed --}}
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- 3. Bottom Navbar (Centered Categories) --}}
    <div class="bg-light border-top border-bottom d-none d-md-block">
        <div class="container">
            {{-- justify-content-center class added to center the items --}}
            <ul class="nav justify-content-center">
                <li class="nav-item">
                    <a class="nav-link text-uppercase fw-bold text-dark px-3" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase fw-bold text-dark px-3" href="{{ route('frontend.category') }}">All Categories</a>
                </li>

                {{-- Dynamic Categories --}}
                @php
                    $categories = App\Models\Category::where('status','0')->take(6)->get();
                @endphp

                @foreach($categories as $cat)
                    <li class="nav-item">
                        <a class="nav-link text-dark px-3" href="{{ route('view.category', $cat->slug) }}">{{ $cat->name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<style>
    /* Hover effects for bottom navbar */
    .bg-light .nav-link:hover {
        color: #0d6efd !important; /* Bootstrap Primary Color */
        background-color: rgba(0,0,0,0.05);
        border-radius: 5px;
        transition: 0.3s;
    }
</style>
