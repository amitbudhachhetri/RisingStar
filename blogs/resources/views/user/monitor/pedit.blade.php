@extends('layouts.main')
@section('body')
<div class="container">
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
            <h2 style="margin-top:3em;">{{ucfirst($users->name)}}</h2>
            <div class="row">
                <div class="col-md-4">
                    @if($users->can_post == 1)
                        <p class ="text text-primary"> Can Post</p>
                    @else
                        <p class ="text text-danger"> Cannot Post</p>
                    @endif
                    @if($users->can_comment == 1)
                        <p class ="text text-primary"> Can Comment</p>
                    @else
                        <p class ="text text-danger"> Cannot Comment</p>
                    @endif
                </div> 
                <div class="col-md-4">
                    <form action="{{route('mcontroll.submit',[$users->id,Auth::user()->id])}}"method="post">
                        @csrf

                        <p>Can Post: <input type="checkbox" name="post"@if($users->can_post) checked @endif value= "1"/></p>
                        <p>Can Comment: <input type="checkbox" name="comment"@if($users->can_comment) checked @endif value= "1"/></p>
                        <button type="submit" value="submit">Submit</button>
                    </form>
                </div>
            </div>
            <h3 style="margin-top:3em;">About {{ucfirst($users->name)}}</h3>
            <h4 >{{ucfirst($users->description)}}</h4>

         <hr>
           @if(Auth::user()->id == $users->id)
           <button class="float-right"><a href="{{('/posts')}}">All Post</button>
            @endif
           <h3 class="text text-danger">User Posts</h3>
           
             <div class="col-lg-12">
               @foreach ($users->posts->take(3) as $post)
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
                        @if($users->can_comment == 1)
                          <h5>Add a comment</h5>
                          <form action="{{route('comment',$post->id)}}" method="POST">
                              @csrf
                              <input type="text" size ="100%" name="comment"/>
                              <button type="submit" class="btn btn-success" style="text-align:right;">Submit</button>
                          </form>
                          @else

                          @endif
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