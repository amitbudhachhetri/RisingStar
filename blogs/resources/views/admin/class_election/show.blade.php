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
          <h3 class="box-title">Manage Class Election</h3>

          {{-- @can('celection.create',Auth::User()) --}}
          <a class='col-lg-offset-5 btn btn-success' href="{{route('class_election.create')}}">Add New</a>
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
                    {{-- @can('celection.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('celection.delete',Auth::User()) --}}
                    <th>Delete</th>
                    {{-- @endcan --}}
                  </tr>
                  </thead>
                  
                    
                 
                  <tbody>
                    @foreach($celections as $celection)
                    {{-- @if (Auth::user()->name == $post->posted_by) --}}
                      
                  <tr>
                    <td>{{$loop->index+1}}</td>
                    <td>{{ucfirst($celection->user->name)}}</td>
                    @if($celection->c_post == 'm')
                    <td>Monitor</td>
                    @else
                    <td>Vice-Monitor</td>
                    @endif
                    <td>{{$celection->user->sec}}</td>
                    <td><div class="col-sm-4 col-md-2">
                      <img src="{{asset('images/class_election/'.$celection->image)}}" height="70px"  width="auto"; max-width="500px">
                     </div></td>
                  {{-- @can('celection.update',Auth::User()) --}}
                    <td><a href="{{route('class_election.edit',$celection->id)}}"><span class="glyphicon glyphicon-edit"></span></a></td>
                  {{-- @endcan --}}
                  {{-- for the deletion of the id or Post--}}
                  {{-- @can('celection.delete',Auth::User()) --}}
                  <td>
                    <form id="delete-form-{{$celection->id}}" method="post" action="{{route('class_election.destroy',$celection->id)}}" style="display:none">
                      {{csrf_field() }}
                      {{method_field('DELETE')}}
                    
                    </form>
                    
                  <a href="" onclick="
                  if(confirm('Are you sure, you want to Delete this?'))
                  {
                    event.preventDefault();
                    document.getElementById('delete-form-{{$celection->id}}').submit();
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
                    {{-- @can('celection.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('celection.delete',Auth::User()) --}}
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