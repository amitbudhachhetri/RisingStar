 <!-- Left side column. contains the logo and sidebar -->
 <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          @if(Auth::user()->image == null)
          <img src="{{asset('admi/dist/img/avatar5.png')}}" class="img-circle" alt="User Image">
          @else
          <img src="{{asset('admi/dist/img/',Auth::user()->image)}}" class="img-circle" alt="User Image">
          @endif
        </div>
        <div class="pull-left info">
        <a href=""><p>{{ ucfirst(Auth::user()->name)}}</p>
          <i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
     
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        
        <li class="active treeview">
         
         
            <li class=""><a href="{{('/admin/dashboard')}}"><i class="fa fa-circle-o"></i> Dashboard</a></li>
            <li class=""><a href="{{route('students.index')}}"><i class="fa fa-circle-o"></i> Students</a></li>
            {{-- @can('blogs.carrer',Auth::User()) --}}
            <li class=""><a href="{{route('result.index')}}"><i class="fa fa-circle-o"></i> Result</a></li>
              <li class=""><a href="{{route('class_election.index')}}"><i class="fa fa-circle-o"></i>Class Election</a></li> 
              <li class=""><a href="{{route('slider.index')}}"><i class="fa fa-circle-o"></i>Sliders </a></li> 
              <li class=""><a href="{{route('recentpost.index')}}"><i class="fa fa-circle-o"></i>Recent Activity </a></li> 
            {{-- @endcan --}}
            {{-- @can('blogs.aboutus',Auth::User()) --}}
              {{-- <li class=""><a href=""><i class="fa fa-circle-o"></i> About Us</a></li>  --}}
            {{-- @endcan --}}
            {{-- @can('blogs.message',Auth::User()) --}}
              <li class=""><a href="{{route('user.index')}}"><i class="fa fa-circle-o"></i>Admin</a></li>
            {{-- @endcan --}}
            {{--@can('blogs.tag',Auth::User())
            <li class=""><a href="{{route('.index')}}{{route('tag.index')}}"><i class="fa fa-circle-o"></i> Tags</a></li> 
            @endcan--}}
            {{-- @can('blogs.ads',Auth::User())   --}}
            {{-- <li class=""><a href=""><i class="fa fa-circle-o"></i> Blog</a></li>  --}}
            {{-- @endcan --}}
            {{-- <li class=""><a href=""><i class="fa fa-circle-o"></i> Services</a></li>  --}}
            {{-- <li class=""><a href=""><i class="fa fa-circle-o"></i>Values</a></li>  --}}
            {{-- @can('blogs.setting',Auth::User()) --}}
              <li class=""><a href="{{"/admin/classelectionsetting"}}"><i class="fa fa-circle-o"></i>ClassElection Setting</a></li>
            {{-- @endcan --}}
            {{-- @can('blogs.user',Auth::User())     --}}
              {{-- <li class=""><a href=""><i class="fa fa-circle-o"></i> Users</a></li>  --}}
            {{-- @endcan --}}
            {{-- @can('blogs.role',Auth::User())  --}}
              {{-- <li class=""><a href=""><i class="fa fa-circle-o"></i> Role</a></li>   --}}
            {{-- @endcan --}}
            {{-- <li class=""><a href="{{route('permission.index')}}"><i class="fa fa-circle-o"></i> Permissions</a></li>   --}}
            {{-- @can('blogs.user',Auth::User()) --}}
            {{-- <li class=""><a href="{{route('role.index')}}"><i class="fa fa-circle-o"></i> Role</a></li>  --}}
            {{-- @endcan --}}
             
            {{-- <li class=""><a href="{{route('permission.index')}}"><i class="fa fa-circle-o"></i> Permission</a></li> --}}
            

        </li>
    
        
    
      
        
        
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>

 