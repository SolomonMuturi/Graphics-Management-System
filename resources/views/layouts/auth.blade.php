<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">

<title>{{ ucfirst($title) }}</title>

<!-- Favicon -->
<link rel="apple-touch-icon" href="{{ asset('app-assets/images/ico/logo1.jpeg') }}">
<link rel="shortcut icon" href="@if(!empty(AppSettings::get('favicon'))) {{ asset('storage/'.AppSettings::get('logo')) }} @else{{ asset('app-assets/images/ico/logo1.jpeg') }} @endif" type="image/x-icon">

<!-- Fonts & Icons -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fonts/material-icons/material-icons.min.css') }}">

<!-- Vendor CSS -->
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/material-vendors.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/custom.css') }}">

<!-- Theme CSS -->
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/material.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/components.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap-extended.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/material-extended.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/material-colors.min.css') }}">

<!-- Page CSS -->
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/material-vertical-menu.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/login-register.min.css') }}">

<!-- Custom CSS -->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<!-- Custom Styles -->
<style>
  /* Center logo and make it responsive */
  .brand-logo {
      max-width: 300px; /* Default size */
      height: auto; /* Maintain aspect ratio */
      display: block; /* Ensures proper alignment */
      margin: 0 auto 10px; /* Center & add spacing */
  }

  /* Responsive logo size for smaller screens */
  @media (max-width: 768px) {
      .brand-logo {
          max-width: 200px; /* Adjust size for mobile */
      }
  }
</style>

</head>

<body class="vertical-layout vertical-menu material-vertical-layout material-layout 1-column bg-full-screen-image blank-page" data-open="click" data-menu="vertical-menu" data-col="1-column">
<!-- BEGIN: Content -->
<div class="app-content content">
    <div class="content-header row"></div>
    <div class="content-overlay"></div>
    <div class="content-wrapper">
        <div class="content-body">
            <section class="row flexbox-container">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="col-lg-4 col-md-8 col-10 box-shadow-2 p-0">
                        <div class="card border-grey border-lighten-3 px-1 py-1 m-0">
                            <div class="card-header border-0">
                                <div class="card-title text-center">
                                    <!-- Updated Logo Placement -->
                                    <img class="brand-logo img-fluid mx-auto d-block" alt="logo"
                                         src="@if(!empty(AppSettings::get('logo'))) {{ asset('storage/'.AppSettings::get('logo')) }} @else{{ asset('app-assets/images/logo/logo2.png') }} @endif">
                                </div>
                                <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2">
                                    <span>@yield('card-subtitle')</span>
                                </h6>
                            </div>

                            <!-- Display Errors -->
                            @if ($errors->any())
                                @foreach ($errors->all() as $error)
                                    <x-alerts.danger :error="$error" />
                                @endforeach
                            @endif

                            <div class="card-content">
                                <div class="card-body">
                                    @yield('content')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<!-- END: Content -->

<!-- Scripts -->
<script src="{{ asset('app-assets/vendors/js/material-vendors.min.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/forms/validation/jqBootstrapValidation.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
<script src="{{ asset('app-assets/js/core/app-menu.min.js') }}"></script>
<script src="{{ asset('app-assets/js/core/app.min.js') }}"></script>
<script src="{{ asset('app-assets/js/scripts/pages/material-app.min.js') }}"></script>
<script src="{{ asset('app-assets/js/scripts/forms/form-login-register.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
