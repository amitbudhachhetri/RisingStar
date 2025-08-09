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
                <form role="form" action="{{route('candidate.store')}}" method="post" enctype="multipart/form-data" >
                  {{ csrf_field() }}
                  
                  <div class="box-body">
                    <div class="col-lg-6">

                      <div class="form-group" >
                        <label>Select student</label>
                        <select name="student" class="form-control select2 select2-hidden-accessible" multiple="" data-placeholder="Select a State" style="width: 100%;" tabindex="-1" aria-hidden="true">
                          @foreach($students as $student)
                        <option value="{{$student->id}}">{{ $student->name }}</option>
                        @endforeach
                        </select>
                      </div>
      

                          {{-- <input type="text" class="form-control" id="id" name="id" placeholder="id"> --}}

                            <div class="form-group">
                              <label for="exampleInputEmail1">Candidate Level</label>
                              <select name="level" id="lang">
                                <option value="m">Monitor</option>
                                <option value="vm">Vice Monitor</option>
                              </select>
                            </div>
 
                    </div>
                    <div class="col-lg-6">
                        {{-- <div class="form-group">
                          <p><input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)" style="display: none;"></p>
                          <p><label for="file" style="cursor: pointer;">Upload Image</label></p>
                          <p><img id="output" width="200" /></p>
                          </div> --}}
                      
                        {{-- @can('Candidate .publish',Auth::User()) --}}

                        <div class="form-group">
                          <p><input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)" style="display: none;"></p>
                          <p><label for="file" style="cursor: pointer;">Upload Symbol</label></p>
                          <p><img id="output" width="200" /></p>
                          </div>
                        {{-- @endcan --}}

                        <div class="form-group">
                          <label for="exampleInputEmail1">Section</label>
                          <select name="sec" id="lang">
                            <option value="A">A</option>
                            <option value="B">B</option>
                          </select>
                        </div>

                      </div>
                  </div>  
                  <!-- /.box-body -->
                  
    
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

{{-- ajax --}}



{{-- ajax --}}
{{-- <script type="text/javascript">
  var path = "{{ route('autocomplete') }}";

  $( "#name" ).autocomplete({
      source: function( request, response ) {
        $.ajax({
          url: path,
          type: 'GET',
          dataType: "json",
          data: {
             search: request.term
          },
          success: function( data ) {
              response( data );
          }
        });
      },
      select: function (event, ui) {
         $('#name').val(ui.item.label);
         console.log(ui.item); 
         return false;
      }
    });

</script>  --}}

@endsection