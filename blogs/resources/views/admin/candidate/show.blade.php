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
          <h3 class="box-title">Manage candidate</h3>

          {{-- @can('candidate.create',Auth::User()) --}}
          <a class='col-lg-offset-5 btn btn-success' href="{{route('candidate.create')}}">Add New</a>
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
                    <th>Name</th>
                    <th>Post</th>
                    <th>Section</th>
                    <th>Image</th>
                    {{-- @can('candidate.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('candidate.delete',Auth::User()) --}}
                    <th>Delete</th>
                    {{-- @endcan --}}
                  </tr>
                  </thead>
                  
                    
                 
                  <tbody>
                    @foreach($candidates as $candidate)
                    {{-- @if (Auth::user()->name == $post->posted_by) --}}
                      
                  <tr>
                    <td>{{$loop->index+1}}</td>
                    <td>{{ucfirst($candidate->name)}}</td>
                    @if($candidate->stu_post == 'm')
                    <td>Monitor</td>
                    @else
                    <td>Vice-Monitor</td>
                    @endif
                    <td>{{$candidate->sec}}</td>
                    <td><div class="col-sm-4 col-md-2">
                      <img src="{{asset('images/candidate/'.$candidate->image)}}" height="70px"  width="auto"; max-width="500px">
                     </div></td>
                  {{-- @can('candidate.update',Auth::User()) --}}
                    <td><a href="{{route('candidate.edit',$candidate->id)}}"><span class="glyphicon glyphicon-edit"></span></a></td>
                  {{-- @endcan --}}
                  {{-- for the deletion of the id or Post--}}
                  {{-- @can('candidate.delete',Auth::User()) --}}
                  <td>
                    <form id="delete-form-{{$candidate->id}}" method="post" action="{{route('candidate.destroy',$candidate->id)}}" style="display:none">
                      {{csrf_field() }}
                      {{method_field('DELETE')}}
                    
                    </form>
                    
                  <a href="" onclick="
                  if(confirm('Are you sure, you want to Delete this?'))
                  {
                    event.preventDefault();
                    document.getElementById('delete-form-{{$candidate->id}}').submit();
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
                    <th>Name</th>
                    <th>Post</th>
                    <th>Section</th>
                    <th>Image</th>
                    {{-- @can('candidate.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('candidate.delete',Auth::User()) --}}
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