@extends('layouts.main')
@section('body')
<div class="container">
    <center><h3 class="text text-danger" style="margin-top:1em">All Posts</h3></center>
    <div class="row">
      <div class="col-12 col-md-12" style="margin-top:1em;">
        <div class="col-12 col-md-9 posts-archive">
            @foreach ($posts as $post)
            <article class="post">
                <div class="row">
                    <div class="col-md-4 col-sm-4"> <a href="{{route('rpost',[$post->id,$post->slug])}}"><img src="{{asset('images/rpost/'.$post->image)}}" alt="" class="img-thumbnail img-responsive"></a> </div>
                        <div class="col-md-8 col-sm-8">
                            <h3><a href="{{route('rpost',[$post->id,$post->slug])}}">{{$post->title}}</a></h3>
                            <input type="hidden" name="ids" value="{{$post->id}}">
                            <span class="post-meta meta-data"> <span><i class="fa fa-calendar"></i> {{$post->created_at->diffForHumans() }}</span></span>
                             <h5>{!!htmlspecialchars_decode(substr($post->description,0,18))!!} ...<h5>
                            <p><a href="{{route('rpost',[$post->id,$post->slug])}}" class="btn btn-primary">Continue reading <i class="fa fa-long-arrow-right"></i></a></p>
                                
                        </div>
                </div>
            </article>   
            @endforeach
        </div>
        {{-- @include('user/layouts/side-bar') --}}
        
      </div>
    </div>
        {{--for the pagination--}}
        <div style="margin-bottom:1em;">
                {{$posts->links()}}
        </div>
</div>
@endsection