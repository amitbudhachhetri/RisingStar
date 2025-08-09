@extends('layouts.main')
@section('body')
<div id="fb-root"></div>
{{-- fb script --}}
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v15.0" nonce="6gqo3BRF"></script>
    
<div class="container" style="margin-top:1em; margin-bottom:2em;">
      @include('includes.messages')
      <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" style="margin-bottom:1em;">
        <div class="carousel-inner" role="listbox" style="max-width:100%; max-height:480px !important;">
          @foreach ($sliders as $slider)
            {{--this is important in slider--}}
            <div class="carousel-item {{$loop->index == 0 ? 'active': ''}}">
              <img class="d-block w-100" src="{{asset('images/slider/'.$slider->image)}}" style="height:600px;max-height:600px" >
              </div>
              @endforeach
        </div>
        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
      <h3 class="text text-success">Recent Post</h3><hr>
           <div class="row">
             <div class="col-md-7">
                 @foreach ($posts as $post)
                 <article class="post">
                   <div class="row">
                   <div class="col-md-4 col-sm-4"> <a href="{{route('rpost',[$post->id,$post->slug])}}"><img src="{{asset('images/rpost/'.$post->image)}}" alt="" class="img-thumbnail img-responsive"></a> </div>
                     <div class="col-md-8 col-sm-8">
                     <h3><a href="{{route('rpost',[$post->id,$post->slug])}}">{{ucfirst($post->title)}}</a></h3>
                     <span class="post-meta meta-data"> <span><i class="fa fa-calendar"></i> {{$post->created_at->diffForHumans()}}</span></span>
                     <h5>{!!htmlspecialchars_decode(substr($post->description,0,18))!!}.........</h5>
                      <p><a href="{{route('rpost',[$post->id,$post->slug])}}" class="btn btn-primary">Continue reading <i class="fa fa-long-arrow-right"></i></a></p>
                     </div>
                   </div>
                 </article>
                @endforeach
             </div>
              <div class="col-md-5">
                <h4> Facebook Page</h4>
                <div class="fb-page" data-href="https://www.facebook.com/risingstardolakha" data-tabs="timeline" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/risingstardolakha" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/risingstardolakha">The Rising Star School</a></blockquote></div> 
              </div>
           </div>
           <hr>
         <center> -- <a href="{{('/recentpost')}}">All Post</a> --</center>
    </div>
@endsection
    
