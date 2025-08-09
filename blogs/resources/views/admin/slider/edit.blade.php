@extends('admin.layouts.app')

@section('headsection')
<link rel="stylesheet" href="{{ asset ('admi/plugins/select2/select2.min.css') }}" >
@endsection

@section('main-content')


<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Text Editors
        <small>Advanced form element</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Forms</a></li>
        <li class="active">Editors</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-12">

<!-- from generealform-->
            <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Titles</h3>
                </div>
                @include('includes/messages')



                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" action="{{route('slider.update',$slider->id)}}" method="post" enctype="multipart/form-data" >
                  {{ csrf_field() }}
                  {{method_field('PATCH')}}
                  
                  <div class="box-body">
                    <div class="col-lg-6">

                      <div class="form-group">
                        <label for="exampleInputEmail1">Title</label>
                        <input type="text" class="form-control" id="meta_keyword" name="title" placeholder="Title" value="{{$slider->title}}">
                      </div>
      
 
                    </div>
                    <div class="col-lg-6">


                      <div class="checkbox">
                        <label>
                          <input type="checkbox" name="publish" value="1" @if ($slider->publish ==1 ) checked @endif >Publish
                        </label>
                      </div>

                      <div class="form-group">
                        <p><input type="file"  accept="image/*" name="image" id="file" 
                          onchange="loadFile(event)" style="display: none;"></p>
                        <p><label for="file" style="cursor: pointer;" class="btn btn-success" target="_blank">Click to change image</label></p>
                        <p><img id="output" width="200" /></p>
                        
                        <div class="form-group">
                          <p><label for="file" style="cursor: pointer;">Previous Image</label></p>
                        <p><img id="output" width="200" src= "{{asset('images/slider/'.$slider->image)}}" /></p>
                          </div>
                    </div>
                        {{-- @endcan --}}


                      </div>
                  </div>  
                  <!-- /.box-body -->
                  
    
                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href='{{route('slider.index')}}' class="btn btn-warning">Back</a>
                  </div>
                </form>
              </div>





          
          <!-- /.box -->

          
        </div>
        <!-- /.col-->
      </div>
      <!-- ./row -->
    </section>
    <!-- /.content -->
  </div>
@endsection
@section('footersection')

{{--js for showingimages--}}
<script>
  var loadFile = function(event) {
    var image = document.getElementById('output');
    image.src = URL.createObjectURL(event.target.files[0]);
  };
  </script>

{{--js for select--}}
<script src="{{ asset('admi/plugins/select2/select2.full.min.js') }}" ></script>
<script>
  $(document).ready(function(){
    $(".select2").select2();
  });

</script>

{{--js for ckeditor--}}
<script src="{{asset('admi/ckeditor/ckeditor.js')}}"></script>
<script type="text/javascript">
  CKEDITOR.replace('description', {
      {{--filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",--}}
      filebrowserUploadMethod: 'form'
  });
</script>


@endsection