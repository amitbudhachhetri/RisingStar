@extends('layouts.main')
@section('body')
<!-- Start Content -->
<div class="main" role="main">
<div id="content" class="content full">
<div class="container" style="margin-top:1em;">
  <div class="row">
  <div class="col-md-12">
  <header class="single-post-header clearfix">
  <h2 class="post-title">{{$post->title}}</h2> <p align="right">Post Views: {{$post->views}}</p><hr>
  </header>
    <article class="post-content"> 
        <div class="featured-image"> <img src="{{asset('images/rpost/'.$post->image)}}" alt=""width=100%> </div>
        <span class="post-meta meta-data"><span><i class="fa fa-calendar"></i> Posted {{$post->created_at->diffForHumans()}}</span> <span> </span></span>
        <div>{!!htmlspecialchars_decode($post->description)!!}</div>
        <div class="post-meta"> 
        <h5>Share this post:</h5> 
        {{--for share option--}}
        <div class="fb-share-button" data-href="{{Request::url()}}" data-layout="button_count" data-size="large"><a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Fwww.amitbudhachhetri.com%2F&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Share</a></div>

        <!-- Go to www.addthis.com/dashboard to customize your tools -->
        <div class="addthis_sharing_toolbox"></div>
        </div>
        <div id="fb-root"></div>

                    {{--for comments plugin --}}
                    <div class="fb-comments" data-href="{{Request::url()}}" data-numposts="3" data-width=""></div>
        
        {{--for share option--}}
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v7.0"></script>
        {{--for comments option--}}
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v7.0"></script>

    

    {{-- <div class="fb-comments" data-href="https://www.amitbudhachhhetri.com.np?id=/docs/plugins/comments#configurator" data-width="100%"  data-width="100%" data-numposts="5"></div> --}}
        <!--<div class="fb-comments" data-href="read.php?id=<?php //echo $row['id'];?>/docs/plugins/comments#configurator" data-width="100%" data-numposts="5"></div>-->
    </article>
</div>

<div class="col-md-3 sidebar">

</div>

<!-- Recent Posts Widget -->

</div>
</div>
</div>
</div>
</div>
@endsection