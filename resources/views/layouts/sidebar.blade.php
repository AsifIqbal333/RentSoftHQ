 <aside class="main-sidebar sidebar-dark-primary elevation-4">
     <!-- Sidebar -->
     <div class="sidebar">
         <!-- Sidebar user panel (optional) -->
         <div class="user-panel mt-3 pb-1 mb-1 d-flex">
             <div class="image">
                 <img src="{{ asset('uploads/avatar.png') }}" class="img-circle elevation-2" alt="User Image">
             </div>
             <div class="info">
                 <a href="#" class="d-block">{{ auth()->user()->name ?? auth()->user()->username }}</a>
             </div>
         </div>

         <!-- Sidebar Menu -->
         <nav class="mt-2">
             <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                 data-accordion="false">
                 @if (auth()->user()->isAdmin() || auth()->user()->isOwner())
                     <li class="nav-item">
                         <a href="{{ route(route_name() . '.dashboard') }}" class="nav-link">
                             <i class="nav-icon fas fa-tachometer-alt"></i>
                             <p>Dashboard</p>
                         </a>
                     </li>
                     @admin()
                         <li class="nav-item">
                             <a href="{{ route('admin.plans.index') }}" class="nav-link">
                                 <i class="nav-icon fas fa-cubes"></i>
                                 <p>Plans</p>
                             </a>
                         </li>

                         <li class="nav-item">
                             <a href="{{ route('admin.property-owners') }}" class="nav-link">
                                 <i class="nav-icon fas fa-users"></i>
                                 <p>Property Owners</p>
                             </a>
                         </li>
                     @endadmin

                     <li class="nav-item">
                         <a href="#" class="nav-link">
                             <i class="nav-icon fas fa-door-closed"></i>
                             <p>
                                 Properties
                                 <i class="fas fa-angle-left right"></i>
                                 <!-- <span class="badge badge-info right">6</span> -->
                             </p>
                         </a>
                         <ul class="nav nav-treeview">
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.properties.index') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>All Properties</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.properties.create') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Create Property</p>
                                 </a>
                             </li>

                         </ul>
                     </li>

                     <li class="nav-item">
                         <a href="#" class="nav-link">
                             <i class="nav-icon fas fa-users"></i>
                             <p>
                                 Tenants
                                 <i class="fas fa-angle-left right"></i>
                                 <!-- <span class="badge badge-info right">6</span> -->
                             </p>
                         </a>
                         <ul class="nav nav-treeview">
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.tenants.index') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p> All Tenants</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.tenants.create') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Create Tenant</p>
                                 </a>
                             </li>
                         </ul>
                     </li>

                     <li class="nav-item">
                         <a href="#" class="nav-link">
                             <i class="nav-icon fas fa-sticky-note"></i>
                             <p>
                                 Leases
                                 <i class="fas fa-angle-left right"></i>
                                 <!-- <span class="badge badge-info right">6</span> -->
                             </p>
                         </a>
                         <ul class="nav nav-treeview">
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.leases.index') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>All Leases</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.leases.create') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Create Lease</p>
                                 </a>
                             </li>
                         </ul>
                     </li>

                     {{-- menu-is-opening menu-open --}}
                     <li
                         class="nav-item {{ request()->routeIs(route_name() . '.payments*') ? 'menu-is-opening menu-open' : '' }}">
                         <a href="#" class="nav-link">
                             <i class="nav-icon fas fa-money-bill"></i>
                             <p>
                                 Payments
                                 <i class="fas fa-angle-left right"></i>
                                 <!-- <span class="badge badge-info right">6</span> -->
                             </p>
                         </a>
                         <ul class="nav nav-treeview">
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.payments.index') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>All Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.payments.paid') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Paid Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.payments.partial') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Partial Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.payments.past-due') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Past Due Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route(route_name() . '.payments.due') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Due Payments</p>
                                 </a>
                             </li>
                         </ul>
                     </li>

                     <li class="nav-item">
                         <a href="{{ route(route_name() . '.repairs.index') }}" class="nav-link">
                             <i class="nav-icon fas fa-hammer"></i>
                             <p>Repair Requests</p>
                         </a>
                     </li>

                     @owner()
                         <li class="nav-item">
                             <a href="{{ route('owner.settings.index') }}" class="nav-link">
                                 <i class="nav-icon fas fa-cog"></i>
                                 <p>Settings</p>
                             </a>
                         </li>

                         <li class="nav-item">
                             <a href="{{ route('owner.subscription.index') }}" class="nav-link">
                                 <i class="nav-icon fas fa-subscript"></i>
                                 <p>Subscription</p>
                             </a>
                         </li>
                     @endowner

                     @admin()
                         <li class="nav-item">
                             <a href="{{ route('admin.contact-us-queries.index') }}" class="nav-link">
                                 <i class="nav-icon fas fa-envelope"></i>
                                 <p>Contact Us Queries</p>
                             </a>
                         </li>
                     @endadmin
                 @endif

                 @tenant()
                     <li class="nav-item">
                         <a href="{{ route('tenant.dashboard') }}" class="nav-link">
                             <i class="nav-icon fas fa-tachometer-alt"></i>
                             <p>Dashboard</p>
                         </a>
                     </li>
                     {{-- <li class="nav-item">
                     <a href="{{ route('tenant.dashboard') }}" class="nav-link">
                         <i class="nav-icon fas fa-door-closed"></i>
                         <p>Properties</p>
                     </a>
                 </li> --}}
                     <li class="nav-item">
                         <a href="{{ route('tenant.leases.index') }}" class="nav-link">
                             <i class="nav-icon fas fa-sticky-note"></i>
                             <p>Leases</p>
                         </a>
                     </li>

                     {{-- menu-is-opening menu-open --}}
                     <li class="nav-item {{ request()->routeIs('tenant.payments*') ? 'menu-is-opening menu-open' : '' }}">
                         <a href="#" class="nav-link">
                             <i class="nav-icon fas fa-money-bill"></i>
                             <p>
                                 Payments
                                 <i class="fas fa-angle-left right"></i>
                             </p>
                         </a>
                         <ul class="nav nav-treeview">
                             <li class="nav-item">
                                 <a href="{{ route('tenant.payments.index') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>All Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route('tenant.payments.paid') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Paid Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route('tenant.payments.partial') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Partial Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route('tenant.payments.past-due') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Past Due Payments</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route('tenant.payments.due') }}" class="nav-link">
                                     <i class="far fa-circle nav-icon"></i>
                                     <p>Due Payments</p>
                                 </a>
                             </li>
                         </ul>
                     </li>
                     <li class="nav-item">
                         <a href="{{ route('tenant.repairs.index') }}" class="nav-link">
                             <i class="nav-icon fas fa-hammer"></i>
                             <p>Repair Requests</p>
                         </a>
                     </li>
                 @endtenant


             </ul>
         </nav>
         <!-- /.sidebar-menu -->
     </div>
     <!-- /.sidebar -->

 </aside>
