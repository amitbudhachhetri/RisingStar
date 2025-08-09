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
          <h3 class="box-title">Manage Front Page Slider</h3>

          {{-- @can('slider.create',Auth::User()) --}}
          <a class='col-lg-offset-5 btn btn-success' href="{{route('slider.create')}}">Add New</a>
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
                    <th>Image</th>
                    <th>Publish</th>
                    {{-- @can('slider.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('slider.delete',Auth::User()) --}}
                    <th>Delete</th>
                    {{-- @endcan --}}
                  </tr>
                  </thead>
                  
                    
                 
                  <tbody>
                    @foreach($sliders as $slider)
                    {{-- @if (Auth::user()->name == $post->posted_by) --}}
                      
                  <tr>
                    <td>{{$loop->index+1}}</td>
                    <td>{{ucfirst($slider->title)}}</td>
                    <td><div class="col-sm-4 col-md-2">
                      <img src="{{asset('images/slider/'.$slider->image)}}" height="70px"  width="auto"; max-width="500px">
                     </div></td>
                     <td>@if($slider->publish == 1)
                          Published
                          @else
                          Not Published
                          @endif
                    </td>
                  {{-- @can('slider.update',Auth::User()) --}}
                    <td><a href="{{route('slider.edit',$slider->id)}}"><span class="glyphicon glyphicon-edit"></span></a></td>
                  {{-- @endcan --}}
                  {{-- for the deletion of the id or Post--}}
                  {{-- @can('slider.delete',Auth::User()) --}}
                  <td>
                    <form id="delete-form-{{$slider->id}}" method="post" action="{{route('slider.destroy',$slider->id)}}" style="display:none">
                      {{csrf_field() }}
                      {{method_field('DELETE')}}
                    
                    </form>
                    
                  <a href="" onclick="
                  if(confirm('Are you sure, you want to Delete this?'))
                  {
                    event.preventDefault();
                    document.getElementById('delete-form-{{$slider->id}}').submit();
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
                    <th>Image</th>
                    <th>Publish</th>
                    {{-- @can('slider.update',Auth::User()) --}}
                    <th>Edit</th>
                    {{-- @endcan --}}
                    {{-- @can('slider.delete',Auth::User()) --}}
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