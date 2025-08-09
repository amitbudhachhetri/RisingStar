@extends('admin.layouts.app')

@section('headsection')
<link rel="stylesheet" href="{{ asset ('admi/plugins/select2/select2.min.css') }}" >
@endsection

@section('main-content')

<div class="content-wrapper">

    <div id="app"></div>
    <div class="container">
        <div class="row">
            @foreach ($votes as $vote)
                <div class="col-md-4">
                    <img src={{asset('images/candidate/'.$vote->image)}} width =50 >
                    <h1 class = "text text-primary" style="margin-left:2.3em;">{{$vote->vote_num}}</h1>
                    <h3> {{ucfirst($vote->name)}}</h3>
                    <h3> {{ucfirst($vote->sec)}}</h3>
                    @if ($vote->stu_post == 'm')
                        <h3>Monitor</h3>
                        @else
                        <h3>Vice Monitor</h3>
                    @endif
                </div>
            @endforeach
            
        </div>
    </div>
</div>
@endsection