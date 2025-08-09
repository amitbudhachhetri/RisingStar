<style>
  /* Make the badge float in the top right corner of the button */
.button__badge {
  background-color: #fa3e3e;
  border-radius: 2px;
  color: white;
 
  padding: 1px 3px;
  font-size: 10px;
  
  position: absolute; /* Position the badge within the relatively positioned button */
  top: 0;
  right: 0;
}
  </style>
  {{-- <script>
    function read(id)
    {
      let url = "{{ route('notification.read',':id') }}";
      url = url.replace(':id', id);
      location.href = url;
    }
  </script> --}}
  <script> 
  $("#recordID").click(function(){
      var id = $('#recordID').val();
      console.log(id);
      var url = '{{ route("notification.read", ":id") }}';
      url = url.replace(':id', id);
      //Call ajax
      $.ajax({
          type : "GET",
          url : url,
          success:function(response){
              console.log(response);
          }
      });
    });
    </script>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top ">
  <div class="container">
    <a class="navbar-brand" href="{{'/'}}">The Rising Star</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarResponsive">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item active">
          <a class="nav-link" href="{{'/'}}">Home
            <span class="sr-only">(current)</span>
          </a>
        </li>
        <li class="nav-item" >
          <a class="nav-link" href="{{route('recentpost')}}"><b class="">Recent activity</b></a>
        </li>
        {{-- <li class="nav-item">
          <a class="nav-link" href="">Votecount</a>
        </li> --}}
        
      {{-- </ul> --}}

      {{-- @if(Route::has('login')) --}}
          @auth
          {{-- <ul class="navbar-nav ml-auto"> --}}
          {{-- @livewire('notification-component') --}}
          <li class="nav-item">
            <a class="nav-link" href="{{'/posts'}}"><b class="">Posts</b></a>
          </li> 
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-togguserLogoutle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><b>Election</b></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
  
              <a class="dropdown-item" href="{{('/class_elections')}}">Class Monitor Election</a>
              <a class="dropdown-item" href="">School Captain Election</a>
            </div>
          {{-- <li class="nav-item">
            <a class="nav-link" href="{{('/results')}}"><b class="">Results</b></a>
          </li>  --}}
          <li class="nav-item">
            <a class="nav-link" href="{{('/friends')}}"><b class="">Friends</b></a>
          </li> 
          {{-- Notificaation --}}
          @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-togguserLogoutle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-bell"></i></a>
            <span class="button__badge">{{$notino}}</span>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                @foreach ($notifications as $notification)
                  <a class="dropdown-item" href="{{$notification->data['url'] }}" onClick="read({{ route('notification.read',$notification->id) }})" ><i class="fa fa-envelope "></i>{{ $notification->data['body']}}</a>
                <hr>
                  @endforeach
                <script>
                  function read(url){
                    document.location.href=url;
                    }
                  </script>
            </div> 
          </li>
          @endauth
          {{-- End Notification --}}
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-togguserLogoutle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ucfirst(Auth::user()->name)}}</a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              {{-- @if(!Route::is('student.profile'))
              <a class="dropdown-item" href="">Profile</a>
              @endif --}}
                <a class="dropdown-item" href="{{route('user',[Auth::user()->id,Auth::user()->name])}}">Profile</a>
                <a class="dropdown-item" href="{{route('changepassword')}}">Change Password</a>
                @if(Auth::user()->stu_post == 'm')
                <a class="dropdown-item" href="{{route('mcontrol',Auth::user()->id)}}">Monitor Control</a>
                @endif
              <a class="dropdown-item" href="{{route('user.logout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
              
                <form id="logout-form" method="post" action="{{route('user.logout')}}">
                  @csrf
                </form>
            </div>
          </li>
          @if (Auth::user()->image == null)
          <li class="nav-item">
            <a class="nav-link" href=""><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/user1.jpg')}}" alt=""/></a>
          </li>
          @else
          <li class="nav-item">
            <a class="nav-link" href=""><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/student/'.Auth::user()->image)}}" alt=""/></a>
          </li>
          @endif
          

          {{-- </ul> --}}
           
          @else
            
          {{-- <li class="nav-item" >
            <a class="nav-link" href="{{route('contact')}}"><b class="">Contact Us</b></a>
          </li> --}}
          <li class="nav-item" >
            <a class="nav-link" href="{{route('login')}}"><b class="text-success">Student Login</b></a>
          </li>

              {{-- <li class="nav-item">
                <a class="nav-link" href="{{route('register')}}"><b class="text-success">Register</b></a>
              </li> --}}
      @endauth
            </ul>


    </div>
  </div>
</nav>

  @section('body')

  @show