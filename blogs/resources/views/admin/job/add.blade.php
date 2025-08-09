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
                <form role="form" action="{{route('jobs.store')}}" method="post" enctype="multipart/form-data" >
                  {{ csrf_field() }}
                  
                  <div class="box-body">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Job Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Title">
                          </div>
      
                            <div class="form-group">
                              <label for="exampleInputEmail1">Job slug</label>
                              <input type="text" class="form-control" id="slug" name="slug" placeholder="Slug">
                            </div>
 
                            <div class="form-group">
                              <label for="exampleInputEmail1">Location</label>
                              <input type="text" class="form-control" id="meta_title" name="location" placeholder="Location">
                            </div>

                            <div class="form-group">
                              <label for="exampleInputEmail1">Salary</label>
                              <input type="text" class="form-control" id="meta_title" name="salary" placeholder="Salary">
                            </div>

                            <div class="form-group">
                              <label for="exampleInputEmail1">Meta Title</label>
                              <input type="text" class="form-control" id="meta_title" name="meta_title" placeholder="meta_title">
                            </div>

                            <div class="form-group">
                              <label for="exampleInputEmail1">Meta Keywords</label>
                              <input type="text" class="form-control" id="meta_keyword" name="meta_keyword" placeholder="meta_keyword">
                            </div>

                    </div>
                    <div class="col-lg-6">
                        {{-- <div class="form-group">
                          <p><input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)" style="display: none;"></p>
                          <p><label for="file" style="cursor: pointer;">Upload Image</label></p>
                          <p><img id="output" width="200" /></p>
                          </div> --}}
                      
                        {{-- @can('Jobs.publish',Auth::User()) --}}

                        <div class="form-group">
                          <label for="exampleInputEmail1">No of vacancy</label>
                          <input type="text" class="form-control" id="meta_title" name="nov" placeholder="Number of vacancy">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Education Level Required</label>
                          <input type="text" class="form-control" id="meta_title" name="elr" placeholder="Education levelrequired">
                        </div>

                        <div class="form-group">
                          <label for="exampleInputEmail1">Experience Required</label>
                          <input type="text" class="form-control" id="meta_title" name="er" placeholder="Experience Required">
                        </div>

                        <div class="checkbox">
                          <label>
                            <input type="checkbox" name="publish" value="1" >Publish
                          </label>
                        </div>
                        {{-- @endcan --}}


                       {{-- <div class="form-group" >
                          <label>Select tag</label>
                          <select name = "tags[]" class="form-control select2 select2-hidden-accessible" multiple="" data-placeholder="Select a State" style="width: 100%;" tabindex="-1" aria-hidden="true">
                            @foreach($tags as $tag)
                          <option value="{{$tag->id}}">{{ $tag->name }}</option>
                          @endforeach
                            
                          </select>
                        </div>--}}

                        <div class="form-group">
                          <label for="exampleInputEmail1">Meta Decsription</label>
                          <input type="text" class="form-control" id="meta_desc" name="meta_description" placeholder="meta_desc">
                        </div>

                        

                        

                      </div>
                  </div>  
                  <!-- /.box-body -->
                  

                  <div class="box">
                    <div class="box-header">
                      <h3 class="box-title">Write Job Description Here
                        <small>Simple and fast</small>
                      </h3>
                      <!-- tools box -->
                      <div class="pull-right box-tools">
                        <button type="button" class="btn btn-default btn-sm" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                          <i class="fa fa-minus"></i></button>
           
                      </div>
                      <!-- /. tools -->
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body pad">
                      
                        <textarea   name="description" style="width: 100%; height: 500px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                      
                    </div>
                  </div>
    
                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href='' class="btn btn-warning">Back</a>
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