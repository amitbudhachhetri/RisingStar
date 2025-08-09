<header class="main-header">
    <!-- Logo -->
    <a href="{{url('/')}}" target="_blank"class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>R</b>S</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>Rising Star</span>
    </a> 
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">

        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
         
          <!-- Notifications: style can be found in dropdown.less -->

          {{-- @can('blogs.message',Auth::User()) --}}
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-bell-o"></i>
              {{-- <span class="label label-warning">{{$notino}}</span> --}}
            </a>
            <ul class="dropdown-menu">
              {{-- <li class="header">You have {{$notino}} notifications</li> --}}
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  {{-- @foreach ($notifications as $notification) --}}
                  <li>
                    <a href="#">
                      {{-- <i class="fa fa-envelope-o"></i> {{ $notification->data['body']}} --}}
                    </a>
                  </li>
                  {{-- @endforeach --}}
                </ul>
              </li>
              <li class="footer"><a href="">View all</a></li>
            </ul>
          </li>
          {{-- @endcan --}}
          <!-- Tasks: style can be found in dropdown.less -->
         
          <!-- User Account: style can be found in dropdown.less -->

          {{-- <li class="nav-item avatar dropdown">
            <a class="nav-link dropdown-toggle waves-effect waves-light" id="navbarDropdownMenuLink-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
              <span class="badge badge-danger ml-2">{{$notino}}</span>
              <i class="fas fa-bell"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg-right dropdown-secondary" aria-labelledby="navbarDropdownMenuLink-5">
                @forelse ($notifications as $notification )
                      <a class="dropdown-item waves-effect waves-light" href="">{{ $notification->data['body']}} <span class="badge badge-danger ml-2"></span></a>
                  @empty
                      <a class="dropdown-item waves-effect waves-light text text-danger" href="#">No New Notification <span class="badge badge-danger ml-2"></span></a>
                @endforelse
            </div>
          </li> --}}

          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="{{asset('admi/dist/img/avatar5.png')}}" class="user-image" alt="User Image">
            <span class="hidden-xs">{{ ucfirst(Auth::user()->name)}}</span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                @if(Auth::user()->image == null)
                  <img src="{{asset('admi/dist/img/avatar5.png')}}" class="img-circle" alt="User Image">
                  @else
                  <img src="{{asset('admi/dist/img/',Auth::user()->image)}}" class="img-circle" alt="User Image">
                @endif
                <p>
                  {{ ucfirst(Auth::user()->name)}} - Administrator
                  {{-- <small>Member since {{Auth::user()->created_at->toFormattedDateString()}}</small> --}}
                </p>
              </li>
              <!-- Menu Body -->
            
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="{{route('adm.cpass')}}" class="btn btn-default btn-flat">Change Password</a>
                </div>
                <div class="pull-right">
                  
                
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a class="btn btn-default btn-flat" href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                  </a>
                </form>
               
                    {{-- <a class="btn btn-default btn-flat" href=""
                       onclick="event.preventDefault();
                                     document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>

                    <form id="logout-form" action="" method="POST" style="display: none;">
                      @csrf
                  </form> --}}


                </div>
              </li>
            </ul>
          </li>
        
        </ul>
      </div>
    </nav>
  </header>