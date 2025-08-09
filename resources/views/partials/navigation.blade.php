 <!-- /// Header /// -->
 <header id="home">
     <!-- /// Navbar /// -->
     <nav class="navbar navbar-expand-lg bg-primary">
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
                         <a class="nav-link page-scroll" href="{{ route('homepage') }}">Home</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link page-scroll" href="{{ url('/#services') }}">Service</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link page-scroll" href="{{ url('/#features') }}">Features</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link page-scroll" href="{{ url('/#prices') }}">Prices</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link page-scroll" href="{{ url('/#team') }}">Team</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link page-scroll" href="{{ url('/#contact') }}">Contact</a>
                     </li>
                     <li>
                         <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                     </li>
                 </ul>

             </div>
         </div>
     </nav>

 </header>
