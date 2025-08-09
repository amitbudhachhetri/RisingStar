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
    <form role="form" action="{{route('post.store')}}" method="post" enctype="multipart/form-data" >
        @csrf
        <div class="row" style="margin-bottom:18em">
                <div class="col-md-5">
                <div class="form-group" style="margin-top:1em;margin:left:1 em;">
                    {{-- <label for="">File</label> --}}
                    {{-- <input type="file" name="file" id="upload"  onchange="loadFile(event)"> --}}
                    <p><input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)" style="display: none;"></p>
                    <p><label for="file" class="btn btn-danger"style="cursor: pointer;">Upload Image</label></p>
                    <div id="image-holder" class="list-group"></div>
                    <p><img id="output" width="400" /></p>
                    
                </div>
                
                </div>
                
                <div class="col-md-7">
                    <textarea   name="description" placeholder="Description(Describe About Your Post)"style="margin-top:2em;margin-bottom:2em;width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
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
{{-- <script>
        function readURL(input, imgno) {

let file = input.files[0];

// file validation code not shown

var reader = new FileReader();

reader.onload = function(e) {

  let src = file.type.startsWith("image") ? e.target.result : defaultImage;
  let size = (file.size / 1024).toFixed(0);
  let date = new Date(file.lastModified).toLocaleDateString();

  $("#image-holder").append(`
    <div id="image-holder-${imgno}" class="list-group-item">
      <div class="row">
        <div class="col-3">
          <img src="${src}" class="thumb-image">
        </div
        <div class="col">
          <ul style="font-size:small">
            <li>Filename: ${file.name}</li>
            <li>Type: ${file.type}</li>
            <li>Size: ${size} kb</li>
            <li>Date: ${date}</li>
            <li><a href="#">Remove</a></li>
          </ul>
        </div>
      </div>
    </div>
  `);

}
reader.readAsDataURL(file);
}



let defaultImage = "https://upload.wikimedia.org/wikipedia/commons/thumb/8/87/PDF_file_icon.svg/833px-PDF_file_icon.svg.png";
    </script>
   <!-- Bootstrap 4 -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" ></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script> --}}
@endsection