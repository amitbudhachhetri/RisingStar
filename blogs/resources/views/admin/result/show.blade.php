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
          <h3 class="box-title">Manage Front Page Result</h3>

          {{-- @can('result.create',Auth::User()) --}}
          {{-- <a class='col-lg-offset-5 btn btn-success' href="{{route('result.create')}}">Add New</a> --}}
          {{-- @endcan --}}
          <a class='col-lg-offset-5 btn btn-success' href="{{route('import')}}">Import</a>
          <a class='col-lg-offset-5 btn btn-success' href="{{route('result.index')}}">Add New</a>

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
                    <th>Class</th>
                    <th>Sec</th>
                    {{-- @can('posts.update',App\Model\user\Post::class) --}}
                    <th>Show</th>
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('posts.delete',App\Model\user\Post::class) --}}
                    <th>Change Password</th>
                    <th>Delete</th>
                    {{-- @endcan --}}
                  </tr>
                  </thead>
                  
                    
                 
                  <tbody>
                    @foreach($students as $student)
                    {{-- @if (Auth::user()->name == $student->posted_by) --}}
                      
                  <tr>
                    <td>{{ $loop ->index + 1 }}</td>
                    <td>{{ $student->name}}</td>
                    <td>{{$student->class}}</td>
                    <td>{{$student->sec}}</td>
                    {{-- <td><div class="col-sm-4 col-md-2">
                      <img src="{{asset('images/rpost/'. $student->image)}}" height="70px"  width="auto"; max-width="500px">
                     </div></td> --}}

                     {{-- @can('posts.update',App\Model\user\Post::class) --}}
                  <td><a href="{{route('students.show',$student->id)}}"><span class="glyphicon glyphicon-info-sign"></span></a></td>
                  <td><a href="{{route('students.edit',$student->id)}}"><span class="glyphicon glyphicon-edit"></span></a></td>
                    {{-- @endcan --}}
                  {{-- for the deletion of the id or Post--}}
                  {{-- @can('posts.delete',App\Model\user\Post::class) --}}
                  <td><a href="{{route('student.changepassword',$student->id)}}"><span class="glyphicon glyphicon-lock"></span></a></td>
                  <td>
                    <form id="delete-form-{{$student->id}}" method="post" action="{{route('students.destroy',$student->id)}}" style="display:none">
                      {{csrf_field() }}
                      {{method_field('DELETE')}}
                    
                    </form>
                    
                  <a href="" onclick="
                  if(confirm('Are you sure, you want to Delete this?'))
                  {
                    event.preventDefault();
                    document.getElementById('delete-form-{{$student->id}}').submit();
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
                    <th>Class</th>
                    <th>Sec</th>
                    {{-- @can('posts.update',App\Model\user\Post::class) --}}
                    <th>Show</th>
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('posts.delete',App\Model\user\Post::class) --}}
                    <th>Change Password</th>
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