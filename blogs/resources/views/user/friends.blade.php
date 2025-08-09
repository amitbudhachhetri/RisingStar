@extends('layouts.main')
@section('body')
<div class="container">
    <center><h3  class="text text-success"style="margin-top:10px"><b>All Friends of Class {{Auth::user()->class}}</br>
    Total Friends {{$user}}</b></h3></center>
    <div class="row">
        @foreach ($users as $user)
            <div class="col-md-3" style="margin-top:2em;margin-bottom:2em;">
                @if($user->image == '')
                    <img src="{{asset('images/user1.jpg')}}" style="width:200px;border-radius:50%;" >
                @else
                    <img src="{{asset('images/student/'.$user->image)}}" style="width:200px;border-radius:50%;" alt="{{asset('images/user1.jpg')}}">
                @endif
                <h3><a href="{{route('user',[$user->id,$user->name])}}">Name:-{{ucfirst($user->name)}}</h3>
            </div>
        @endforeach
    </div>
</div>
@endsection