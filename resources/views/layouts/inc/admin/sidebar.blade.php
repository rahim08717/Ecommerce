<div class="sidebar d-flex flex-column shrink-0 p-3 text-white bg-dark" style="width: 250px; min-height: 100vh;">
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">Admin Panel</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">

        {{-- Dashboard --}}
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link text-white">
                <i class="fa fa-home"></i> Dashboard
            </a>
        </li>

        {{-- Admin Management Dropdown --}}
        <li class="nav-item">
            <a class="nav-link text-white" data-bs-toggle="collapse" href="#adminMenu">
                <i class="fa fa-user-shield"></i> Admin Manage <i class="fa fa-caret-down float-end"></i>
            </a>
            <div class="collapse" id="adminMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a href="{{ url('admins') }}" class="nav-link text-white text-opacity-75">Admin List</a>
                    </li>
                    {{-- Add Admin can be done by creating a user and changing role --}}
                    <li class="nav-item">
                        <a href="{{ url('users') }}" class="nav-link text-white text-opacity-75">Role Manage</a>
                    </li>
                </ul>
            </div>
        </li>

        {{-- Category Dropdown --}}
        <li class="nav-item">
            <a class="nav-link text-white" data-bs-toggle="collapse" href="#catMenu">
                <i class="fa fa-list"></i> Category <i class="fa fa-caret-down float-end"></i>
            </a>
            <div class="collapse" id="catMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link text-white text-opacity-75">Categories</a></li>
                    <li class="nav-item"><a href="{{ route('categories.add') }}" class="nav-link text-white text-opacity-75">Add Category</a></li>
                </ul>
            </div>
        </li>

        {{-- Product Dropdown --}}
        <li class="nav-item">
            <a class="nav-link text-white" data-bs-toggle="collapse" href="#prodMenu">
                <i class="fa fa-box"></i> Products <i class="fa fa-caret-down float-end"></i>
            </a>
            <div class="collapse" id="prodMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link text-white text-opacity-75">Products</a></li>
                    <li class="nav-item"><a href="{{ route('products.add') }}" class="nav-link text-white text-opacity-75">Add Product</a></li>
                </ul>
            </div>
        </li>

        {{-- Orders Dropdown --}}
        <li class="nav-item">
            <a class="nav-link text-white" data-bs-toggle="collapse" href="#orderMenu">
                <i class="fa fa-shopping-cart"></i> Orders <i class="fa fa-caret-down float-end"></i>
            </a>
            <div class="collapse" id="orderMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item"><a href="{{ url('orders') }}" class="nav-link text-white text-opacity-75">New Orders</a></li>
                    <li class="nav-item"><a href="{{ url('order-history') }}" class="nav-link text-white text-opacity-75">Order History</a></li>
                </ul>
            </div>
        </li>



        {{-- Settings --}}
        <li class="nav-item">
            <a href="{{ url('get-settings') }}" class="nav-link text-white">
                <i class="fa fa-cog"></i> Get Settings
            </a>
        </li>

    </ul>
</div>
