@extends('admin.layouts.app')
@section('headsection')
<link rel="stylesheet" href="{{asset('admi/plugins/datatables/dataTables.bootstrap.css')}}">

@endsection

@section('main-content')
  
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Post</h3>

          {{-- @can('jobs.create',Auth::User()) --}}
          <a class='col-lg-offset-5 btn btn-success' href="{{route('jobs.create')}}">Add New</a>
          {{-- @endcan --}}
          

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Table With Full Features</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="" class="table table-bordered table-striped">
                <thead>
                
                  <tr>
                    <th>S.N</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Detail</th>
                    <th>Image</th>
                    {{-- @can('jobs.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('jobs.delete',Auth::User()) --}}
                    <th>Delete</th>
                    {{-- @endcan --}}
                  </tr>
                  </thead>
                  
                    
                 
                  <tbody>
                    @foreach($jobs as $job)
                    {{-- @if (Auth::user()->name == $post->posted_by) --}}
                      
                  <tr>
                    <td>{{$loop->index+1}}</td>
                    <td>{{ucfirst($job->title)}}</td>
                    <td>{{$job->slug}}</td>
                    <td>{!!htmlspecialchars_decode(substr($job->description,0,39))!!}...</td>
                    <td><div class="col-sm-4 col-md-2">
                      <img src="{{asset('images/job/'.$job->image)}}" height="70px"  width="auto"; max-width="500px">
                     </div></td>
                  {{-- @can('jobs.update',Auth::User()) --}}
                    <td><a href="{{route('job.edit',$job->id)}}"><span class="glyphicon glyphicon-edit"></span></a></td>
                  {{-- @endcan --}}
                  {{-- for the deletion of the id or Post--}}
                  {{-- @can('jobs.delete',Auth::User()) --}}
                  <td>
                    <form id="delete-form-{{$job->id}}" method="post" action="{{route('job.destroy',$job->id)}}" style="display:none">
                      {{csrf_field() }}
                      {{method_field('DELETE')}}
                    
                    </form>
                    
                  <a href="" onclick="
                  if(confirm('Are you sure, you want to Delete this?'))
                  {
                    event.preventDefault();
                    document.getElementById('delete-form-{{$job->id}}').submit();
                    }
                    else
                    {
                      event.preventDefault();
                    }" ><span class="glyphicon glyphicon-trash"></span></a>
                  
                  </td>
                  {{-- @endcan --}}
                  </tr>
                  @endforeach
                  </tbody>
                  
                  <tfoot>
                    <tr>
                    <th>S.N</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Detail</th>
                    <th>Image</th>
                    {{-- @can('jobs.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('jobs.delete',Auth::User()) --}}
                    <th>Delete</th>
                    {{-- @endcan --}}
                    </tr>
                </tfoot>
              </table>
              <ul>
                <li class="next">
                </li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
          Footer
        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  @endsection

  @section('footersection')
  <script src="{{asset('admi/plugins/datatables/dataTables.bootstrap.min.js')}}"></script>
  <script src="{{asset('admi/plugins/datatables/jquery.dataTables.min.js')}}"></script>
  <script>
    $(function () {
      $("#example1").DataTable();
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false
      });
    });
  </script>

  @endsection