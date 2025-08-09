@extends('layouts.website')

{{-- @php
    $title = 'Tenants';
@endphp
@section('title', $title) --}}

@section('content')
    <!-- /// Header /// -->
    <header id="home">
        <!-- /// Navbar /// -->
        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container">
                <!-- // Brand // -->
                <a class="navbar-brand" href="{{ route('homepage') }}">Rent<span>Soft</span>HQ</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"><i
                        class="material-icons">menu</i></button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <!-- / NavLinks / -->

                    <ul class="nav navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#services">Service</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#features">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#prices">Prices</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#team">Team</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#contact">Contact</a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                        </li>
                    </ul>

                </div>
            </div>
        </nav>

        <!-- /// BANNER /// -->
        <div class="banner">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <!-- // Caption // -->
                        <div class="caption">
                            <h1>Manage Smarter.</h1>
                            <h1>Rent Easier.</h1>
                            <p class="sub">Your rental management headquarters in the palm of your hands.</p>
                            <a class="btn btn-primary page-scroll" href="#prices">Sign Up Now</a>
                            <!-- / Macbook IMG / -->
                            <img class="img-fluid mx-auto wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s"
                                src="{{ asset('beam/imgs/screenshots/main.png') }}" alt="Showcase Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- /// ABOUT /// -->
    <section id="about">
        <div class="container">
            <div class="row">
                <div class="col-md-4 wow bounceIn" data-wow-duration=".5s" data-wow-delay=".2s">
                    <!-- /// Icon /// -->
                    <i data-vi="layers" data-vi-size="70" data-vi-primary="#1992ec" data-vi-accent="#daeffd"
                        data-vi-prop="#CEFAFF"></i>
                    <!-- // Title // -->
                    <h4>Creative Design</h4>
                    <!-- / Caption / -->
                    <p>Our platform features a modern, intuitive design for rental businesses. Every element is crafted to
                        enhance user experience and visual appeal.</p>
                </div>
                <div class="col-md-4 wow bounceIn" data-wow-duration=".5s" data-wow-delay=".4s">
                    <!-- /// Icon /// -->
                    <i data-vi="website" data-vi-size="70" data-vi-primary="#1992ec" data-vi-accent="#daeffd"
                        data-vi-prop="#CEFAFF"></i>
                    <!-- // Title // -->
                    <h4>Fully Responsive</h4>
                    <!-- / Caption / -->
                    <p>The website adapts seamlessly across all devices—desktop, tablet, or mobile. Your users enjoy a
                        smooth experience no matter how they access it.</p>
                </div>
                <div class="col-md-4 wow bounceIn" data-wow-duration=".5s" data-wow-delay=".6s">
                    <!-- /// Icon /// -->
                    <i data-vi="chat" data-vi-size="70" data-vi-primary="#1992ec" data-vi-accent="#daeffd"
                        data-vi-prop="#CEFAFF"></i>
                    <!-- // Title // -->
                    <h4>Unlimited Support</h4>
                    <!-- / Caption / -->
                    <p>We offer continuous support to keep your rental platform running smoothly. Whether it's setup,
                        troubleshooting, or updates—we’ve got you covered.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- /// SERVICES /// -->
    <section id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-5 wow fadeInLeft" data-wow-duration=".5s" data-wow-delay=".2s">
                    <h3>Everything You Need in One Dashboard.</h3>
                    <p>RentSoftHQ is your all-in-one platform for managing rental properties – designed to replace
                        spreadsheets, late-night
                        texts, and the cost of a full-time property manager.</p>
                    <ul class="list-unstyled">
                        <li><i data-vi="check" data-vi-size="40" data-vi-primary="#1992ec" data-vi-accent="#daeffd"
                                data-vi-prop="#CEFAFF"></i> <span>Online Rental Management.</span></li>
                        <li><i data-vi="check" data-vi-size="40" data-vi-primary="#1992ec" data-vi-accent="#daeffd"
                                data-vi-prop="#CEFAFF"></i> <span>Multi-Property Support.</span></li>
                        <li><i data-vi="check" data-vi-size="40" data-vi-primary="#1992ec" data-vi-accent="#daeffd"
                                data-vi-prop="#CEFAFF"></i> <span>Robust and detailed Reports.</span></li>
                    </ul>
                </div>
                <div class="col-md-7 wow fadeInRight" data-wow-duration=".5s" data-wow-delay=".5s">
                    <div class="img-table">
                        <img src="{{ asset('beam/imgs/table.png') }}" class="img-fluid" alt="table">
                    </div>
                </div>
            </div>
            <div class="row seconde">
                <div class="col-md-7 wow fadeInLeft" data-wow-duration=".5s" data-wow-delay=".2s">
                    <img src="{{ asset('beam/imgs/updates.jpg') }}" class="img-fluid" alt="update">
                </div>
                <div class="col-md-5 wow fadeInRight" data-wow-duration=".5s" data-wow-delay=".5s">
                    <div class="caption">
                        <h3>Real Time Rental Management.</h3>
                        <p>Whether you manage one door or hundreds, RentSoftHQ helps you work smarter, not harder. Track
                            occupancy, rental income, maintenance, and tenant activity efficiently and in real-time.</p>
                        <button class="btn btn-secondary" type="button">Learn More</button>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- /// FEATURES /// -->
    <section id="features">
        <div class="container">
            <!-- /// Title /// -->
            <div class="row">
                <div class="col-md-6 col-sm-offset-2 text-center mx-auto">
                    <h2 class="section-title">Features that work for you</h2>
                    <p>Start free - Scale as you grow.</p>
                </div>
            </div>
            <!-- /// Features /// -->
            <div class="row">
                <div class="col-md-4 feature wow bounceIn" data-wow-duration=".5s" data-wow-delay=".2s">
                    <div class="feature-icon">
                        <i data-vi="processor" data-vi-primary="#cfecff" data-vi-accent="#60b6f4"
                            data-vi-prop="#CEFAFF"></i>
                    </div>
                    <h4>Automated Renting</h4>
                    <p>Automatically collect rent on time with secure payments.</p>
                </div>
                <div class="col-md-4 feature wow bounceIn" data-wow-duration=".5s" data-wow-delay=".4s">
                    <div class="feature-icon">
                        <i data-vi="newspaper" data-vi-primary="#60b6f4" data-vi-accent="#cfecff"
                            data-vi-prop="#CEFAFF"></i>
                    </div>
                    <h4>Maintenance Requests</h4>
                    <p>Log, assign, and monitor property maintenance tasks in real-time.</p>
                </div>
                <div class="col-md-4 feature wow bounceIn" data-wow-duration=".5s" data-wow-delay=".6s">
                    <div class="feature-icon">
                        <i data-vi="controller" data-vi-primary="#60b6f4" data-vi-accent="#cfecff"
                            data-vi-prop="#CEFAFF"></i>
                    </div>
                    <h4>Digital Leasing</h4>
                    <p>Sign leases, renew contracts, and manage documents all online.</p>
                </div>
                <div class="col-md-4 feature wow bounceIn" data-wow-duration=".5s" data-wow-delay=".8s">
                    <div class="feature-icon">
                        <i data-vi="doc" data-vi-primary="#60b6f4" data-vi-accent="#cfecff" data-vi-prop="#CEFAFF"></i>
                    </div>
                    <h4>Tenant Communication</h4>
                    <p>Message tenants easily through centralized platform.</p>
                </div>
                <div class="col-md-4 feature wow bounceIn" data-wow-duration=".5s" data-wow-delay="1s">
                    <div class="feature-icon">
                        <i data-vi="user" data-vi-primary="#cfecff" data-vi-accent="#60b6f4" data-vi-prop="#CEFAFF"></i>
                    </div>
                    <h4>Financial Reporting</h4>
                    <p>Generate reports, track rents and export data effortlessly.</p>
                </div>
                <div class="col-md-4 feature wow bounceIn" data-wow-duration=".5s" data-wow-delay="1.2s">
                    <div class="feature-icon">
                        <i data-vi="cloud" data-vi-primary="#60b6f4" data-vi-accent="#60b6f4"
                            data-vi-prop="#CEFAFF"></i>
                    </div>
                    <h4>Multi-Property Support</h4>
                    <p>Advance reporting, custom branding and priority support.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- /// TESTIMONIALS /// -->
    <section id="testimonials">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-offset-2 carousel-container">
                    <div id="owl-testimonials" class="owl-carousel owl-theme">
                        <div class="item">
                            <div class="testi-icon">
                                <i data-vi="bullhorn" data-vi-primary="#cfecff" data-vi-accent="#60b6f4"
                                    data-vi-prop="#CEFAFF"></i>
                            </div>
                            <p class="quote">"RentSoftHQ changed the way I manage my rentals. I used to spend hours
                                chasing payments and answering texts – now it’s all handled automatically."</p>
                            <img src="{{ asset('beam/imgs/review-1.png') }}" class="img-fluid" alt="1">
                            <h4>Jessica T.</h4>
                            <span>Independent Landlord, GA</span>
                        </div>
                        <div class="item">
                            <div class="testi-icon">
                                <i data-vi="bullhorn" data-vi-primary="#cfecff" data-vi-accent="#60b6f4"
                                    data-vi-prop="#CEFAFF"></i>
                            </div>
                            <p class="quote">"We moved our 40-unit portfolio over to RentSoftHQ and never looked back.
                                It’s like having a full-time property manager without the overhead."</p>
                            <img src="{{ asset('beam/imgs/review-2.png') }}" class="img-fluid" alt="2">
                            <h4>Marcus R.</h4>
                            <span>Real Estate Investor</span>
                        </div>
                        <div class="item">
                            <div class="testi-icon">
                                <i data-vi="bullhorn" data-vi-primary="#cfecff" data-vi-accent="#60b6f4"
                                    data-vi-prop="#CEFAFF"></i>
                            </div>
                            <p class="quote">"I’m not tech-savvy, but this software is super easy to use. Everything is in
                                one place, and my tenants love the portal."</p>
                            <img src="{{ asset('beam/imgs/review-3.png') }}" class="img-fluid" alt="3">
                            <h4>Susan M.</h4>
                            <span>Landlord, TX</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- /// PRICING /// -->
    <section id="prices">
        <div class="container">
            <div class="row">
                <!-- /// Title /// -->
                <div class="col-md-6 col-sm-offset-2 col-md-offset-3 text-center mx-auto">
                    <h2 class="section-title">Simple, Transperent Pricing</h2>
                    <p>Start free - Scale as you grow.</p>
                </div>
            </div>
            <!-- /// Pricing Tables /// -->
            <div class="row">
                @foreach ($plans as $plan)
                    <div class="col-md-2 col-lg-3 wow fadeInLeft" data-wow-duration=".5s" data-wow-delay=".2s">
                        <div class="price-table">
                            <div class="header">
                                <h5 class="title">{{ $plan->name }}</h5>
                                <div class="price">{{ $plan->price }}$</div>
                                <h4>{{ $plan->price == 0 ? 'Free' : 'Per Month' }}</h4>
                            </div>
                            <ul>
                                <li>{{ $plan->properties }} Properties</li>
                                <li>{{ $plan->tenants }} Tenants</li>
                                <li>{{ $plan->leases }} Leases</li>
                            </ul>
                            <a href="{{ route('register', ['plan' => $plan->id]) }}" class="btn btn-transparent"
                                type="button">Sign Up</a>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


    <!-- /// APP SCREENSHOTS /// -->
    <section id="screenshots">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-offset-2 col-md-offset-3 text-center title-container">
                    <!-- /// Title /// -->
                    <h2 class="section-title">App Screenshots</h2>
                    <p>Take a visual tour of our rental management system.</p>
                </div>
            </div>
            <div class="row">
                <div id="owl-screenshots">
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/01.png') }}" class="img-fluid"
                            alt="screen-1"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/02.png') }}" class="img-fluid"
                            alt="screen-2"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/03.png') }}" class="img-fluid"
                            alt="screen-3"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/04.png') }}" class="img-fluid"
                            alt="screen-1"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/05.png') }}" class="img-fluid"
                            alt="screen-2"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/06.png') }}" class="img-fluid"
                            alt="screen-3"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/07.png') }}" class="img-fluid"
                            alt="screen-1"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/08.png') }}" class="img-fluid"
                            alt="screen-2"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/09.png') }}" class="img-fluid"
                            alt="screen-2"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/10.png') }}" class="img-fluid"
                            alt="screen-2"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/screenshots/10.png') }}" class="img-fluid"
                            alt="screen-2"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- /// VIDEO POP UP /// -->
    {{-- <div id="video-popup">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-8 col-sm-offset-2 video-box">
                    <img src="{{ asset('beam/imgs/video-bg.png') }}" class="img-fluid wow rotateIn"
                        data-wow-duration=".5s" data-wow-delay=".2s" alt="popup">
                    <div class="play-button">
                        <a class="bla-2 wow flipInY" data-wow-duration=".5s" data-wow-delay=".4s"
                            href="https://www.youtube.com/watch?v=3qyhgV0Zew0"><i
                                class="material-icons">play_arrow</i></a>
                        <div class="waves-block">
                            <div class="waves wave-1"></div>
                            <div class="waves wave-2"></div>
                            <div class="waves wave-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- /// TEAM /// -->
    <section id="team">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-md-6 col-sm-offset-2 col-md-offset-3 text-center title-container">
                    <!-- /// Title /// -->
                    <h2 class="section-title">Our Team Of Experts</h2>
                    <p>Experienced professionals driving rental innovation.</p>
                </div>
            </div>
            <div class="row">
                <!-- /// TEAM MEMBERS /// -->
                <div class="col-md-4 member wow fadeInLeft" data-wow-duration=".5s" data-wow-delay=".2s">
                    <div class="member-img">
                        <img src="{{ asset('beam/imgs/team/team-1.png') }}" class="img-fluid" alt="team-1">
                    </div>
                    <h4>Kamran Tahir</h4>
                    <p>Technical Lead</p>
                    <ul class="social-media">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                    </ul>
                </div>
                <div class="col-md-4 member wow bounceIn" data-wow-duration=".5s" data-wow-delay=".4s">
                    <div class="member-img">
                        <img src="{{ asset('beam/imgs/team/team-2.png') }}" class="img-fluid" alt="team-2">
                    </div>
                    <h4>John Munro</h4>
                    <p>Business Developer</p>
                    <ul class="social-media">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                    </ul>
                </div>
                <div class="col-md-4 member wow fadeInRight" data-wow-duration=".5s" data-wow-delay=".2s">
                    <div class="member-img">
                        <img src="{{ asset('beam/imgs/team/team-4.png') }}" class="img-fluid" alt="team-3">
                    </div>
                    <h4>Myra Smith</h4>
                    <p>Marketing Head</p>
                    <ul class="social-media">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- /// BRAND /// -->
    {{-- <section id="brands">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-8 col-md-6 col-sm-offset-2 col-md-offset-3 text-center title-container">
                    <!-- /// Title /// -->
                    <h2 class="section-title">We Are Trusted By</h2>
                    <p>Clients who value performance and reliability.</p>
                </div>
            </div>
            <div class="row">
                <div id="owl-brands">
                    <div class="item"><img src="{{ asset('beam/imgs/brands/brand-1.png') }}" class="img-fluid"
                            alt="brand-1"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/brands/brand-2.png') }}" class="img-fluid"
                            alt="brand-1"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/brands/brand-3.png') }}" class="img-fluid"
                            alt="brand-3"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/brands/brand-1.png') }}" class="img-fluid"
                            alt="brand-1"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/brands/brand-2.png') }}" class="img-fluid"
                            alt="brand-2"></div>
                    <div class="item"><img src="{{ asset('beam/imgs/brands/brand-3.png') }}" class="img-fluid"
                            alt="brand-3"></div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- /// Footer /// -->
    <section id="contact">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-8 col-md-6 col-sm-offset-2 col-md-offset-3 text-center title-container">
                    <!-- /// Title /// -->
                    <h2 class="section-title">Don't Be Shy Send a Message</h2>
                    <p>Have questions or need assistance? We’re here to help.</p>
                </div>
            </div>

            <!-- /// CONTACT FORMS /// -->
            @include('partials.alert')
            <form action="{{ route('contact-us') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group col-xs-12 col-sm-4">
                        <label>Name:</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            id="inputName4" value="{{ old('name') }}">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group col-xs-12 col-sm-4">
                        <label for="inputPassword4">Email:</label>
                        <input type="email" name="email" class="form-control @error('name') is-invalid @enderror"
                            id="inputPassword4" value="{{ old('email') }}">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group col-xs-12 col-sm-4">
                        <label>Phone:</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            id="inputPhone" value="{{ old('phone') }}">
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Subject:</label>
                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                        id="inputSubject" value="{{ old('subject') }}">
                    @error('subject')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Message:</label>
                    <textarea id="form-message" cols="30" rows="5" name="message"
                        class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                    @error('message')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
            {{-- <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved..</p> --}}
        </div>
    </section>
@endsection
