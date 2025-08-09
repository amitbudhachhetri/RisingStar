@extends('layouts.main')
@section('body')
<style>
    body {
  font-family: sans-serif;
}
.thumb-image {
  height: 100px;
  width: auto;
  border: 1px solid lightgray;
}
    </style>
<div class="container">
    @include('includes.messages')
    <center><h3 class="text text-success" style="margin-top:1em;"><strong>Edit Your Post</strong></h3></center>
    <form role="form" action="{{route('post.save',$post->id)}}" method="post" enctype="multipart/form-data" >
        {{ csrf_field() }}
        {{method_field('post')}} 
        <div class="row" style="margin-bottom:18em">
                <div class="col-md-5">
                <div class="form-group" style="margin-top:1em;margin:left:1em;">
                    {{-- <label for="">File</label> --}}
                    {{-- <input type="file" name="file" id="upload"  onchange="loadFile(event)"> --}}
                    <p><input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)" style="display: none;"></p>
                    <p><label for="file" class="btn btn-danger"style="cursor: pointer;">Upload Image</label></p>
                    <div id="image-holder" class="list-group"></div>
                    <p><img id="output" width="400" /></p>
                    
                    @if($post->image != '')
                        <div class="form-group">
                            <p><label for="text" style="cursor: pointer;">Previous Image</label></p>
                            <p><img id="output" width="200" src= "{{asset('images/post/'.$post->image)}}" style="border-radius:50%"/></p>
                        </div>
                    @else
                    @endif
                </div>
                
                </div>
                
                <div class="col-md-7">
                    <textarea   name="description" value="" placeholder="Description(Describe About Your Post)"style="margin-top:2em;margin-bottom:2em;width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">{{$post->description}}</textarea>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href='{{('/posts')}}' class="btn btn-warning">Back</a>
                </div>
        </div>
    </form>
</div>
{{--js for showingimages--}}
<script>
    var loadFile = function(event) {
      var image = document.getElementById('output');
      image.src = URL.createObjectURL(event.target.files[0]);
    };
    </script>
@endsection