 <!-- Top Bar Start -->
 <div class="topbar">
     <nav class="navbar-custom">
         <div class="float-left text-white px-4 pt-3">
             <h5>Welcome {{ Auth::user()->name }}</h5>
         </div>
         <ul class="list-inline float-right mb-0">
             <!-- language-->
             <li
                 class="list-inline-item hide-phone app-search">
                 <form role="search" class="">
                     <input
                         type="text"
                         placeholder="Search..."
                         class="form-control" />
                     <a href="#"><i class="fa fa-search"></i></a>
                 </form>
             </li>


             <li
                 class="list-inline-item dropdown notification-list">
                 <a
                     class="nav-link dropdown-toggle arrow-none waves-effect nav-user"
                     data-toggle="dropdown"
                     href="#"
                     role="button"
                     aria-haspopup="false"
                     aria-expanded="false"><img
                         src="{{ url('assets/images/users/avatar-1.jpg') }}"
                         alt="user"
                         class="rounded-circle" /></a>
                 <div
                     class="dropdown-menu dropdown-menu-right profile-dropdown">
                     <!-- item-->

                     <a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                             class="mdi mdi-account-circle m-r-5 text-muted"></i>
                         Profile</a>

                     <form method="POST" action="{{ route('logout') }}">
                         @csrf


                         <a class="dropdown-item" onclick="event.preventDefault();
                                                this.closest('form').submit();" href="{{route('logout')}}"><i
                                 class="mdi mdi-logout m-r-5 text-muted"></i>
                             Logout</a>
                     </form>
                 </div>
             </li>
         </ul>
         <ul class="list-inline menu-left mb-0">
             <li class="float-left">
                 <button
                     class="button-menu-mobile open-left waves-light waves-effect">
                     <i class="mdi mdi-menu"></i>
                 </button>
             </li>
         </ul>
         <div class="clearfix"></div>
     </nav>
 </div>