@extends('layouts.mains')
@section('body')
<div class="container">
     <div class="row">
         <div class="col-md-4">
             @if($users->image == null)
             <img src="{{asset('images/user1.jpg')}}"  style="border-radius: 50%; width:350px;">
            @else
            <img src="{{asset('images/post/'.$users->image)}}"  style="border-radius: 50%; width:350px; margin-top:1em;">
            @endif
          <div class="a">
            <h3>Description</h3>
              <h5>Name:  {{ucfirst($users->name)}}</h5>
              <h5>Email:  {{ucfirst($users->email)}}</h5>
              <h5>Class:  {{ucfirst($users->class)}}</h5>
              <h5>Section:  {{ucfirst($users->sec)}}</h5>
              <h5>Rollno:  {{ucfirst($users->rollno)}}</h5>
              <h5>House:  {{ucfirst($users->house)}}</h5>
              <h5>Gender:  {{ucfirst($users->gender)}}</h5>

          </div>
        </div>

        <div class="col-md-8">
             <div class="col-md-2" style="float:right;margin-top:2em;">

             </div>
             <h2 style="margin-top:3em;">{{ucfirst($users->name)}}</h2>
             <h3 style="margin-top:3em;">About {{ucfirst($users->name)}}</h3>
             @if($users->description==null)
             <p>No any Description</p>
             @else
             <h4 >{{ucfirst($users->description)}}</h4>
             @endif

          <hr>
            <h3 class="text text-danger">User Posts</h3>
            
              {{-- <div class="col-lg-8"> --}}
                @foreach ($users->posts as $post)
                     <!-- Title -->
                {{-- <h1 class="mt-4">{{$post->title}}</h1> --}}
        
                <!-- Author -->
                <p class="lead">
                  
                  @if($post->user->image == null)
                  <a href="">
                    <img src="{{asset('images/user1.jpg')}}" style="width:80px;height:80px;" alt=""> {{ucfirst( $post->user_name)}} </a> 
                 @else
                  <a href="">
                  <img src="{{asset('images/post/'.$post->user->image)}}" alt="{{asset('images/user1.jpg')}}"  style="border-radius: 50%;width:80px;height:80px;"> {{ucfirst( $post->user_name)}} </a> 
                @endif
                </p>    
                <!-- Date/Time -->
                <p>{{ucfirst($post->description)}}</p>
        
                <!-- Preview Image -->
                <img class="img-fluid rounded" src="{{asset('images/post/'.$post->image)}}" alt="" style="height:400px; width:600px; ">
        
                <hr>
        
                @endforeach
               
              {{-- </div> --}}



      </div>
    </div>
</div>
@endsection