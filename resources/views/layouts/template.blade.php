<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="icon" href="image/favicon.png" type="image/png">
        <title>Hotel Pamulang Permai</title>
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('template/vendors/linericon/style.css') }}">
        <link rel="stylesheet" href="{{ asset('template/css/font-awesome.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/vendors/owl-carousel/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/vendors/bootstrap-datepicker/bootstrap-datetimepicker.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/vendors/nice-select/css/nice-select.css') }}">
        <link rel="stylesheet" href="{{ asset('template/vendors/owl-carousel/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/css/bootstrap.css') }}">
        {{-- <link rel="stylesheet" href="{{ asset('css/all.css') }}"> --}}
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">

        <!-- main css -->
        <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('template/css/responsive.css') }}">
    </head>
    <body>
        <!--================Header Area =================-->
        <header class="header_area">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <a class="navbar-brand logo_h" href="{{ route('landing') }}"><h5>HOTEL PAMULANG PERMAI</h5></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
                        <ul class="nav navbar-nav menu_nav ml-auto">

                            <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#facilities">Facilities</a></li>
                            <li class="nav-item"><a class="nav-link" href="#about">About us</a></li>
                            @guest
                                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-out-alt"></i> Login/Register</a></li>
                            @else
                                <li class="nav-item submenu dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" aria-haspopup="true" aria-expanded="false" v-pre>
                                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                                    </a>

                                    <ul class="dropdown-menu">
                                        @if (Auth::user()->role == "customer")

                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('customer.transactions') }}"><i class="fas fa-exchange-alt"></i>
                                                    List Transactions
                                                </a>
                                            </li>
                                        @endif

                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                            document.getElementById('logout-form').submit();">
                                                <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                                            </a>
                                        </li>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </ul>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
        <!--================Header Area =================-->
        @yield('content')

<footer class="footer-area section_gap"
    style="
        background:linear-gradient(135deg,#0f172a,#1e3a5f);
        color:white;
        padding-top:80px;
        padding-bottom:30px;
        position:relative;
        overflow:hidden;
    ">

    <div style="
        position:absolute;
        top:-80px;
        right:-80px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:rgba(56,189,248,.15);
    "></div>

    <div class="container" style="position:relative; z-index:2;">

        <div class="row">

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <h4 style="font-weight:900; color:#ffffff;">
                    Hotel <span style="color:#ffd369;">Pamulang Permai</span>
                </h4>

                <p style="color:#cbd5e1; line-height:1.9;">
                    Penginapan nyaman, modern, dan elegan dengan pelayanan ramah
                    serta fasilitas terbaik untuk perjalanan bisnis, keluarga,
                    maupun liburan Anda.
                </p>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <h6 style="color:#38bdf8; font-weight:800; margin-bottom:20px;">
                    Quick Links
                </h6>

                <p style="margin-bottom:10px;">
                    <a href="{{ route('landing') }}" style="color:#cbd5e1;">
                        Home
                    </a>
                </p>

                <p style="margin-bottom:10px;">
                    <a href="#facilities" style="color:#cbd5e1;">
                        Facilities
                    </a>
                </p>

                <p style="margin-bottom:10px;">
                    <a href="#about" style="color:#cbd5e1;">
                        About Us
                    </a>
                </p>

                <p style="margin-bottom:10px;">
                    <a href="{{ route('login') }}" style="color:#cbd5e1;">
                        Login / Register
                    </a>
                </p>
            </div>

            <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
                <h6 style="color:#38bdf8; font-weight:800; margin-bottom:20px;">
                    Contact Information
                </h6>

                <p style="color:#cbd5e1; line-height:1.9;">
                    <i class="fa fa-map-marker"></i>
                    Jl. Puspitek, Tangerang Selatan
                    <br>

                    <i class="fa fa-phone"></i>
                    +62 812-1274-6860
                    <br>

                    <i class="fa fa-envelope"></i>
                    hotelpamulangpermai@gmail.com
                </p>

                <div style="margin-top:18px;">
                    <a href="#"
                        style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:rgba(255,255,255,.12);
                            color:white;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            margin-right:8px;
                            text-decoration:none;
                        ">
                        <i class="fa fa-facebook"></i>
                    </a>

                    <a href="#"
                        style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:rgba(255,255,255,.12);
                            color:white;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            margin-right:8px;
                            text-decoration:none;
                        ">
                        <i class="fa fa-twitter"></i>
                    </a>

                    <a href="#"
                        style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:rgba(255,255,255,.12);
                            color:white;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            margin-right:8px;
                            text-decoration:none;
                        ">
                        <i class="fa fa-instagram"></i>
                    </a>
                </div>
            </div>

        </div>

        <div style="
            border-top:1px solid rgba(255,255,255,.15);
            margin-top:30px;
            padding-top:22px;
        ">

            <p class="text-center mb-0" style="color:#cbd5e1;">
                Copyright &copy;
                <script>document.write(new Date().getFullYear());</script>
                Hotel Pamulang Permai. All rights reserved.
            </p>

        </div>

    </div>
</footer>



        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="{{ asset('template/js/jquery-3.2.1.min.js') }}"></script>
        <script src="{{ asset('template/js/popper.js') }}"></script>
        <script src="{{ asset('template/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('template/vendors/owl-carousel/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('template/js/jquery.ajaxchimp.min.js') }}"></script>
        <script src="{{ asset('template/js/mail-script.js') }}"></script>
        <script src="{{ asset('template/vendors/bootstrap-datepicker/bootstrap-datetimepicker.min.js') }}"></script>
        <script src="{{ asset('template/vendors/nice-select/js/jquery.nice-select.js') }}"></script>
        <script src="{{ asset('template/js/mail-script.js') }}"></script>
        <script src="{{ asset('template/js/stellar.js') }}"></script>
        <script src="{{ asset('template/vendors/lightbox/simpleLightbox.min.js') }}"></script>
        <script src="{{ asset('template/js/custom.js') }}"></script>
        @yield('script')
        <script>
            setTimeout(function() {
                $('.alert').fadeOut('fast');
            }, 3000); // <-- time in milliseconds
        </script>
    </body>
</html>
