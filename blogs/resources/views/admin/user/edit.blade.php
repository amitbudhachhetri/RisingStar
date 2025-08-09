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
                <form role="form" action="{{route('user.update',$user->id)}}" method="post" enctype="multipart/form-data" >
                  {{ csrf_field() }}
                  {{method_field('PATCH')}}
                  <div class="box-body">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">User Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{$user->name }}" placeholder="name">
                          </div>
      
                            {{-- <div class="form-group">
                              <label for="exampleInputEmail1">User Class</label>
                              <input type="text" class="form-control" id="class" name="class" value="{{$user-> }}" placeholder="class">
                            </div> --}}
 

                        <div class="form-group">
                          <label for="exampleInputEmail1">User Email</label>
                          <input type="text" class="form-control" id="meta_title" name="email" value="{{$user->email }}" placeholder="email for login">
                        </div>
                        <div class="form-group">
                          <label for="exampleInputEmail1">User password</label>
                          <input type="password" class="form-control" id="meta_title" name="password" value="" placeholder="Enter the Password to change">
                        </div>
                        password for login
                    </div>
                    <div class="col-lg-6">
                        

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