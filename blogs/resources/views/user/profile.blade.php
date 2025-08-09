@extends('layouts.main')
@section('body')
<div class="container" style="margin-top:1em;">
  @include('includes.messages')
     <div class="row">
         <div class="col-md-4">
             @if($users->image == null)
             <img src="{{asset('images/user1.jpg')}}"  style="border-radius: 50%; width:350px;">
            @else
            <img src="{{asset('images/student/'.$users->image)}}"  style="border-radius: 50%; width:350px; margin-top:1em;">
            @endif
            {{-- making work table --}}

            <br>
            <br>
            <hr>
          <h3>Description</h3>
          <h5>Name   : {{ucfirst($users->name)}}</h5>
          <h5>Class  : {{$users->class}}</h5>
          {{-- <h5>Rollno : {{$users->rollno}}</h5> --}}
          <h5>Section: {{$users->sec}}</h5>
          <h5>House  : {{ucfirst($users->house)}}</h5>
          <h5>Gender : {{$users->gender}}</h5>

        </div>

        <div class="col-md-8">
             <div class="col-md-2" style="float:right;margin-top:2em;">
                @if(Auth::user()->id == $users->id)
                    <a href="{{route('useredit',[$users->id])}}">Edit User</a>
                @else

                @endif
             </div>
             <h2 style="margin-top:3em;">{{ucfirst($users->name)}}</h2>
             <h3 style="margin-top:3em;">About {{ucfirst($users->name)}}</h3>
             <h4 >{{ucfirst($users->description)}}</h4>

          <hr>
            @if(Auth::user()->id == $users->id)
            <button class="float-right"><a href="{{('/posts')}}">All Post</button>
             @endif
            <h3 class="text text-danger">User Posts</h3>
            
              <div class="col-lg-12">
                @foreach ($users->posts as $post)
                     <!-- Title -->
                {{-- <h1 class="mt-4">{{$post->title}}</h1> --}}
        
                <!-- Author -->
                <p class="lead">
                  
                  @if($post->user->image == null)
                  <a href="{{route('user',[$post->user->id,$post->user->name])}}">
                    <img src="{{asset('images/user1.jpg')}}" style="width:80px;height:80px;" alt=""> {{ucfirst( $post->user_name)}} </a> 
                 @else
                  <a href="{{route('user',[$post->user->id,$post->user->name])}}">
                  <img src="{{asset('images/student/'.$post->user->image)}}" alt="{{asset('images/user1.jpg')}}"  style="border-radius: 50%;width:80px;height:80px;"> {{ucfirst( $post->user_name)}} </a> 
                @endif
                  @if($post->user->id == Auth::user()->id)
                    <div class="dropdown float-right">
                      <p class="btn btn-secondary dropdown-toggle" type="text" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        ....
                      </p>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="{{route('postedit',[Auth::user()->id,$post->id])}}">Edit</a>
                        {{-- <a class="dropdown-item" href="{{route('postdelete',[$post->id])}}">Delete</a> --}}
                        <form id="delete-form-{{$post->id}}" method="post" action="{{route('postdelete',$post->id)}}" style="display:none">
                          {{csrf_field() }}
                          {{method_field('DELETE')}}
                        
                        </form>
                        
                      <a class="dropdown-item" href="" onclick="
                      if(confirm('Are you sure, you want to Delete this?'))
                      {
                        event.preventDefault();
                        document.getElementById('delete-form-{{$post->id}}').submit();
                        }
                        else
                        {
                          event.preventDefault();
                        }" ><span class="glyphicon glyphicon-trash"></span>Delete</a>
                        {{-- <a class="dropdown-item" href="{{route('post.index')}}">All Post</a> --}}
                      </div>
                    </div>
                  @endif
                </p>
        
                <hr>
        
                <!-- Date/Time -->
                <p>{{ucfirst($post->description)}}</p>
        
                <!-- Preview Image -->
                <img class="img-fluid rounded" src="{{asset('images/post/'.$post->image)}}" alt="" style="height:400px; width:600px; ">
                <div style="margin-top:1em;">
                <div class="row">
                  @php
                      $value = $post->likes;
                      $value = json_decode($value);
                      // dd($value)
                  @endphp
                  
                  @if(empty($value))
                  <a href="{{route('like',$post->id)}}"class="btn btn-white" style="margin-bottom:1em;"><i class="fa fa-thumbs-up"></i>Like {{$post->likes()->count()}}</a>
                  @else
                  <a href="{{route('like',$post->id)}}"class="btn btn-primary" style="margin-bottom:1em;"><i class="fa fa-thumbs-up"></i>Like {{$post->likes()->count()}}</a>
                  @endif
                  <a ><button class="btn btn-gray"onClick="myFunction{{$loop->index}}()" style="margin-left:1em;"><i class="fa fa-comment" ></i>Comment {{$post->comments()->count()}}</button></a>
                  
              </div>
              <div class="row" >
                  <div class="" id ="myDIV{{$loop->index}}" style="background-color: lightgrey;width: 900px;border: 15px solid rgb(126, 131, 126);margin: 20px;">
                      <div style="margin-top:0.5em;" >
                          <h5>Add a comment</h5>
                          <form action="{{route('comment',$post->id)}}" method="POST">
                              @csrf
                              <input type="text" size ="100%" name="comment"/>
                              <button type="submit" class="btn btn-success" style="text-align:right;">Submit</button>
                          </form>
                      </div><hr>
                      @forelse ( $post->comments as $comment )
                      <div class="column">
                          {{-- <a class="nav-link" href="{{route('user',[$post->user->id,$post->user->name])}}"><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/user1.jpg')}}" alt=""/>{{ucfirst($post->user->name)}}</a> --}}
                          @if (Auth::user()->image == null)
                              {{-- <li class="nav-item"> --}}
                                  <a class="nav-link" href="{{route('user',[$comment->user->id,$comment->user->name])}}"><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/user1.jpg')}}" alt=""/>{{ucfirst($comment->user->name)}}</a>
                              {{-- </li> --}}
                              @else
                              {{-- <li class="nav-item"> --}}
                                  <a class="nav-link" href="{{route('user',[$comment->user->id,$comment->user->name])}}"><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/student/'.$comment->user()->image)}}" alt=""/>{{ucfirst($post->user->name)}}</a>
                              {{-- </li> --}}
                          @endif
                          <span style=""class="post-meta meta-data"> <span><i class="fa fa-calendar"></i> {{$comment->created_at->diffForHumans() }}</span></span>
                          <h5 style=""> {{ucfirst($comment->comment)}}</h5>
                      </div><hr>
                      @empty
                          <h5 style="">No any Comment</h5>
                      @endforelse
                      
                  </div>
              </div>
              <script>
                var x = document.getElementById("myDIV{{$loop->index}}");
                x.style.display = "none";
                function myFunction{{$loop->index}}() {
                  var x = document.getElementById("myDIV{{$loop->index}}");
                  if (x.style.display === "none") {
                    x.style.display = "block";
                  } else {
                    x.style.display = "none";
                  }
                }
            </script>
              </div>
                <hr>
        
                
                
                <hr>
        
                @endforeach
               
              </div>



      </div>
    </div>
</div>
@endsection