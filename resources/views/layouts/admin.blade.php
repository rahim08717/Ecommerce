<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Admin CSS -->
    <link href="{{ asset('admin/css/custom.css') }}" rel="stylesheet">
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            {{-- 1. Sidebar (Takes 2 columns width) --}}
            <div class="col-md-2 px-0 bg-dark sidebar-container">
                @include('layouts.inc.admin.sidebar')
            </div>

            {{-- 2. Main Content (Takes 10 columns width) --}}
            <div class="col-md-10 px-0">
                {{-- Header --}}
                @include('layouts.inc.admin.navbar')

                {{-- Dynamic Body Content --}}
                <div class="main-content">
                    @yield('content')
                </div>

                {{-- Footer --}}
                @include('layouts.inc.admin.footer')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
