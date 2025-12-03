@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="card mt-4">
        <div class="card-header">
            <h4>General Settings (Logo, Contact, Slider)</h4>
        </div>
        <div class="card-body">
            <form action="{{ url('save-settings') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    {{-- Website Basic --}}
                    <div class="col-md-6 mb-3">
                        <label>Website Name</label>
                        <input type="text" name="website_name" value="{{ $setting->website_name ?? '' }}" class="form-control" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Website Logo</label>
                        <input type="file" name="website_logo" class="form-control" />
                        @if($setting && $setting->website_logo)
                            <img src="{{ asset('assets/uploads/settings/'.$setting->website_logo) }}" width="50px">
                        @endif
                    </div>

                    {{-- Contact Info --}}
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="text" name="email" value="{{ $setting->email ?? '' }}" class="form-control" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone1" value="{{ $setting->phone1 ?? '' }}" class="form-control" />
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control">{{ $setting->address ?? '' }}</textarea>
                    </div>

                    {{-- Social Links --}}
                    <div class="col-md-12"><h5>Social Links</h5></div>
                    <div class="col-md-6 mb-3">
                        <label>Facebook</label>
                        <input type="text" name="facebook" value="{{ $setting->facebook ?? '' }}" class="form-control" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>YouTube</label>
                        <input type="text" name="youtube" value="{{ $setting->youtube ?? '' }}" class="form-control" />
                    </div>

                    {{-- Dynamic Slider --}}
                    <div class="col-md-12"><h5>Home Page Sliders</h5></div>
                    <div class="col-md-4 mb-3">
                        <label>Slider 1</label>
                        <input type="file" name="slider1" class="form-control" />
                        @if($setting && $setting->slider1) <img src="{{ asset('assets/uploads/slider/'.$setting->slider1) }}" width="100px"> @endif
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Slider 2</label>
                        <input type="file" name="slider2" class="form-control" />
                        @if($setting && $setting->slider2) <img src="{{ asset('assets/uploads/slider/'.$setting->slider2) }}" width="100px"> @endif
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Slider 3</label>
                        <input type="file" name="slider3" class="form-control" />
                        @if($setting && $setting->slider3) <img src="{{ asset('assets/uploads/slider/'.$setting->slider3) }}" width="100px"> @endif
                    </div>

                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
