<footer class="footer-dark">
    <div class="container">
        <div class="row">
            {{-- Column 1: Company Info & Logo --}}
            <div class="col-md-3 col-sm-6 mb-4">
                <h6>
                    <a href="{{ url('/') }}" class="text-decoration-none text-white d-flex align-items-center">
                        @if($appSetting && $appSetting->website_logo)
                            <img src="{{ asset('assets/uploads/settings/'.$appSetting->website_logo) }}" alt="Logo" width="40px" height="40px" style="margin-right: 10px; background: white; border-radius: 50%; padding: 2px;">
                        @else
                            <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo" width="40px" style="margin-right: 5px; background: white; border-radius: 50%;">
                        @endif
                        {{ $appSetting->website_name ?? 'E-Shop' }}
                    </a>
                </h6>
                <p style="font-size: 13px; color: #b0b0b0; line-height: 24px; margin-top: 15px;">
                    {{ $appSetting->description ?? 'E-Shop is your one-stop destination for all your needs. We provide authentic products with best customer service.' }}
                </p>

                {{-- Social Links (Dynamic) --}}
                <div class="social-links mt-3">
                    @if($appSetting && $appSetting->facebook)
                        <a href="{{ $appSetting->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($appSetting && $appSetting->twitter)
                        <a href="{{ $appSetting->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>
                    @endif
                    @if($appSetting && $appSetting->instagram)
                        <a href="{{ $appSetting->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if($appSetting && $appSetting->youtube)
                        <a href="{{ $appSetting->youtube }}" target="_blank"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="col-md-3 col-sm-6 mb-4 footer-links">
                <h6>Quick Links</h6>
                <a href="{{ route('frontend.index') }}"><i class="fa fa-angle-right me-1"></i> Home</a>
                <a href="{{ route('frontend.category') }}"><i class="fa fa-angle-right me-1"></i> All Categories</a>
                <a href="{{ route('cart.view') }}"><i class="fa fa-angle-right me-1"></i> My Cart</a>
                <a href="{{ route('order.track') }}"><i class="fa fa-angle-right me-1"></i> Track Order</a>
            </div>

            {{-- Column 3: Policies --}}
            <div class="col-md-3 col-sm-6 mb-4 footer-links">
                <h6>Policies</h6>
                <a href="#"><i class="fa fa-angle-right me-1"></i> Return Policy</a>
                <a href="#"><i class="fa fa-angle-right me-1"></i> Terms & Conditions</a>
                <a href="#"><i class="fa fa-angle-right me-1"></i> Privacy Policy</a>
                <a href="#"><i class="fa fa-angle-right me-1"></i> Delivery Policy</a>
            </div>

            {{-- Column 4: Contact Info (Dynamic) --}}
            <div class="col-md-3 col-sm-6 mb-4 footer-contact">
                <h6>Contact Us</h6>
                <p>
                    <i class="fa fa-map-marker-alt"></i>
                    {{ $appSetting->address ?? '123, Dhanmondi, Dhaka-1209' }}
                </p>
                <p>
                    <i class="fa fa-phone"></i>
                    {{ $appSetting->phone1 ?? '+880 1700 000000' }}
                </p>
                @if($appSetting && $appSetting->phone2)
                <p>
                    <i class="fa fa-phone"></i>
                    {{ $appSetting->phone2 }}
                </p>
                @endif
                <p>
                    <i class="fa fa-envelope"></i>
                    {{ $appSetting->email ?? 'support@eshop.com' }}
                </p>
                <p>
                    <i class="fa fa-clock"></i> 9:00 AM - 10:00 PM
                </p>
            </div>
        </div>
    </div>

    {{-- Copyright Area --}}
    <div class="copyright text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    &copy; {{ date('Y') }} <b>{{ $appSetting->website_name ?? 'E-Shop' }}</b>. All Rights Reserved. | Developed by <b>Zahid</b>
                </div>
            </div>
        </div>
    </div>
</footer>
