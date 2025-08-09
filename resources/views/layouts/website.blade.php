<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') {{ config('app.name', 'Laravel') }}</title>

    <!-- Standard favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}">

    <!-- PNG format for modern browsers -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}">

    <!-- Apple Touch Icon (for iOS) -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">

    <!-- Android/Chrome web app icon -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/android-chrome-512x512.png') }}">

    <!-- Web manifest (optional, for progressive web apps) -->
    <link rel="manifest" href="{{ asset('assets/site.webmanifest') }}">

    <link rel="stylesheet" href="{{ asset('beam/bootstrap-4.1.1-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css"
        integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
    <!-- OWl Carousel CSS Files -->
    <link rel="stylesheet" href="{{ asset('beam/js/plugins/owl-carousel/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('beam/js/plugins/owl-carousel/owl.theme.css') }}">
    <link rel="stylesheet" href="{{ asset('beam/js/plugins/owl-carousel/owl.transitions.css') }}">
    <!-- ANIMATE CSS -->
    <link rel="stylesheet" href="{{ asset('beam/css/animate.css') }}">
    <!-- Video Pop Up Plugin -->
    <link rel="stylesheet" href="{{ asset('beam/js/plugins/YouTube_PopUp-master/YouTubePopUp.css') }}">
    <!-- PRELOADER -->
    <link rel="stylesheet" href="{{ asset('beam/css/preloader.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('beam/css/style.css') }}">

    <style>
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 30px 0;
        }

        .footer-links a {
            color: #ecf0f1;
            margin: 0 15px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #3498db;
            text-decoration: none;
        }

        .social-icons a {
            color: white;
            font-size: 1.2rem;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: #3498db;
        }

        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #3498db;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            text-decoration: none;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 99999;
            cursor: pointer;
        }

        .back-to-top.active {
            opacity: 1;
        }

        .back-to-top:hover {
            background-color: #2c3e50;
            color: white;
        }
    </style>
    @stack('styles')

    <!-- Scripts -->
    @vite(['resources/js/app.js'])
</head>

<body data-spy="scroll" data-target=".navbar">

    <!-- ==============================================
    PRELOADER
    =============================================== -->
    {{-- <div class="preloader-holder">
        <div class="loading">
            <div class="finger finger-1">
                <div class="finger-item">
                    <span></span><i></i>
                </div>
            </div>
            <div class="finger finger-2">
                <div class="finger-item">
                    <span></span><i></i>
                </div>
            </div>
            <div class="finger finger-3">
                <div class="finger-item">
                    <span></span><i></i>
                </div>
            </div>
            <div class="finger finger-4">
                <div class="finger-item">
                    <span></span><i></i>
                </div>
            </div>
            <div class="last-finger">
                <div class="last-finger-item"><i></i></div>
            </div>
        </div>
    </div> --}}

    @yield('content')

    <!-- Footer -->
    <footer class="footer ">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved. An iStudios Software.</p>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="footer-links d-inline-block">
                        <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                        <a href="{{ route('terms-condition') }}">Terms & Conditions</a>
                        <a href="{{ url('/#contact') }}">Contact Us</a>
                    </div>
                    {{-- <div class="social-icons d-inline-block ml-md-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div> --}}
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <span class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></span>


    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <!-- Popper.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous">
    </script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('beam/bootstrap-4.1.1-dist/js/bootstrap.min.js') }}"></script>
    <!-- Icons -->
    <script src="https://cdn.jsdelivr.net/npm/vivid-icons"></script>
    <script src="https://unpkg.com/vivid-icons"></script>
    <!-- OWL Carousel -->
    <script src="{{ asset('beam/js/plugins/owl-carousel/owl.carousel.js') }}"></script>
    <!-- Video Pop Up Plugin -->
    <script src="{{ asset('beam/js/plugins/YouTube_PopUp-master/YouTubePopUp.jquery.js') }}"></script>
    <script src="{{ asset('beam/js/plugins/wow/wow.min.js') }}"></script>
    <!-- Easing -->
    <script src="{{ asset('beam/js/plugins/jquery.easing.min.js') }}"></script>
    <!-- Main JS -->
    <script src="{{ asset('beam/js/main.js') }}"></script>

    <script>
        // Back to top button
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('#backToTop').addClass('active');
            } else {
                $('#backToTop').removeClass('active');
            }
        });

        $('#backToTop').click(function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, '300');
        });
    </script>
</body>
