@extends('layouts.main')
@section('scripts')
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
@endsection
@section('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

{{-- <style>
.fa-heart-o {
    color: blue;
    cursor: pointer;
  }
  
  .fa-heart {
    color: red;
    cursor: pointer;
  }
</style> --}}
{{-- <script>
   
</script> --}}
@endsection
@section('body')
<div class="container">
    {{-- <div class="row"> --}}
        <center><h1 class="text text-primary">All Posts of class {{Auth::user()->class}}</h1></center>
        <a href="{{('/posts/create')}}"><button style="margin-bottom:1em;"class="btn btn-success">Create a Post</button></a>
    {{-- </div> --}}
    <div class="row">
        @include('includes.messages')
        <div class="col-md-9">
            @forelse($posts as $post)
            <div class="box" style="background-color: lightgrey;width: 900px;border: 15px solid green;margin: 20px;">
                <div class="column">
                    {{-- <a class="nav-link" href=""><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/user1.jpg')}}" alt=""/>{{ucfirst($post->user->name)}}</a> --}}
                    @if (Auth::user()->image == null)
                        {{-- <li class="nav-item"> --}}
                            <a class="nav-link" href="{{route('user',[$post->user->id,$post->user->name])}}"><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/user1.jpg')}}" alt=""/>{{ucfirst($post->user->name)}}</a>
                        {{-- </li> --}}
                        @else
                        {{-- <li class="nav-item"> --}}
                            <a class="nav-link" href="{{route('user',[$post->user->id,$post->user->name])}}"><img class="rounded-circle" style="width:30px;height:30px;"src="{{asset('/images/student/'.$post->user()->image)}}" alt=""/>{{ucfirst($post->user->name)}}</a>
                        {{-- </li> --}} 
                    @endif
                    <span style="margin-left:2em;"class="post-meta meta-data"> <span><i class="fa fa-calendar"></i> {{$post->created_at->diffForHumans() }}</span></span>
                    <h5 style="margin-left:2em;"> {{ucfirst($post->description)}}</h5>
                </div>
                    @if($post->image!= null)
                    <img src="{{asset('images/post/'.$post->image)}}" width="600px" style="margin-left:3em;margin-bottom:2em;">
                    @else
                    @endif
                <div class="row">
                    @php
                        $value = $post->likes;
                        $value = json_decode($value);
                        // dd($value)
                    @endphp
                    
                    @if(empty($value))
                    <a href="{{route('like',$post->id)}}"class="btn btn-white" style="margin-left:2em;margin-bottom:1em;"><i class="fa fa-thumbs-up"></i>Like {{$post->likes()->count()}}</a>
                    @else
                    <a href="{{route('like',$post->id)}}"class="btn btn-primary" style="margin-left:2em;margin-bottom:1em;"><i class="fa fa-thumbs-up"></i>Like {{$post->likes()->count()}}</a>
                    @endif
                    <a ><button class="btn btn-gray"onClick="myFunction{{$loop->index}}()" style="margin-left:1em;"><i class="fa fa-comment" ></i>Comment {{$post->comments()->count()}}</button></a>
                    
                </div>
                <div class="row" >
                    <div class="box" id ="myDIV{{$loop->index}}" style="background-color: lightgrey;width: 900px;border: 15px solid rgb(126, 131, 126);margin: 20px;">
                        <div style="margin-left:2em;margin-top:0.5em;" >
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
                            <span style="margin-left:2em;"class="post-meta meta-data"> <span><i class="fa fa-calendar"></i> {{$comment->created_at->diffForHumans() }}</span></span>
                            <h5 style="margin-left:2em;"> {{ucfirst($comment->comment)}}</h5>
                        </div><hr>
                        @empty
                            <h5 style="margin-left:2em;">No any Comment</h5>
                        @endforelse
                        
                    </div>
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
            
            @empty
            <center><h4 style="margin-top:7em;margin-bottom:11em;"class="text text-danger"><b>No any Post By Class {{Auth::user()->class}}</b></h4></center>
        
            @endforelse
        </div>
        {{-- <div class="col-md-3">
            @foreach ($users as $user)
                @if($user->image == '')
                    <img src="{{asset('images/user1.jpg')}}" style="width:50px;border-radius:50%;" >
                @else
                    <img src="{{asset('images/post/'.$user->image)}}" style="width:50px;border-radius:50%;" alt="{{asset('images/user1.jpg')}}">
                @endif
                <h3><a href="{{route('user',[$user->id,$user->name])}}">Name:-{{ucfirst($user->name)}}</h3>
            
        @endforeach
        </div> --}}
    </div>
    <center>
       <li class="next">
         {{ $posts->links()}}
       </li>
    </center>
</div>

@endsection