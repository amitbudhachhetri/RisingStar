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
          <h3 class="box-title">Class Monitor Election Setting</h3>

          {{-- @can('setting.create',Auth::User()) --}}
          {{-- <a class='col-lg-offset-5 btn btn-success' href="">Add New</a> --}}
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
              <h3 class="box-title">Start Or End Monitor Election For Class</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="" class="table table-bordered table-striped">
                <thead>
                
                  <tr>
                    <th>S.N</th>
                    <th>Class 6</th>
                    <th>Class 7</th>
                    <th>Class 8</th>
                    <th>Class 9</th>
                    <th>Class 10</th>
                  </tr>
                  </thead>
                  
                    
                 
                  <tbody>
                      
                  <tr>
                    <td>1</td>
                    <td>@if($setting['class_monitor6'] == 0) 
                        <a href="{{"classelectionsetting/6"}}"><button class="btn btn-danger">Click to start Election</button></a>
                        @else
                        <a href="{{"classelectionsetting/6"}}"><button class="btn btn-success">Election Has been Started</button></a>
                          <br><hr>
                        <a href="{{"showelectionresult/6"}}"><button class = "btn btn-success">Show Election results</button></a>
                        @endif
                    </td>
                    <td>@if($setting['class_monitor7'] == 0) 
                        <a href="{{"classelectionsetting/7"}}"><button class="btn btn-danger">Click to start Election</button></a>
                        @else
                        <a href="{{"classelectionsetting/7"}}"><button class="btn btn-success">Election Has been Started</button></a>
                          <br><hr>
                        <a href="{{"showelectionresult/7"}}"><button class = "btn btn-success">Show Election results</button></a>
                        @endif
                    </td>
                    <td>@if($setting['class_monitor8'] == 0) 
                        <a href="{{"classelectionsetting/8"}}"><button class="btn btn-danger">Click to start Election</button></a>
                        @else
                        <a href="{{"classelectionsetting/8"}}"><button class="btn btn-success">Election Has been Started</button></a>
                          <br><hr>
                        <a href="{{"showelectionresult/8"}}"><button class = "btn btn-success">Show Election results</button></a>
                        @endif
                    </td>
                    <td>@if($setting['class_monitor9'] == 0) 
                        <a href="{{"classelectionsetting/9"}}"><button class="btn btn-danger">Click to start Election</button></a>
                        @else
                        <a href="{{"classelectionsetting/9"}}"><button class="btn btn-success">Election Has been Started</button></a>
                          <br><hr>
                        <a href="{{"showelectionresult/9"}}"><button class = "btn btn-success">Show Election results</button></a>
                        @endif
                    </td>
                    <td>@if($setting['class_monitor10'] == 0) 
                        <a href="{{"classelectionsetting/10"}}"><button class="btn btn-danger">Click to start Election</button></a>
                        @else
                        <a href="{{"classelectionsetting/10"}}"><button class="btn btn-success">Election Has been Started</button></a>
                          <br><hr>
                        <a href="{{"showelectionresult/10"}}"><button class = "btn btn-success">Show Election results</button></a>
                        @endif
                    </td>
                  </tr>
                  </tbody>
                  
                  <tfoot>
                    <tr>
                    <th>S.N</th>
                    <th>Class 6</th>
                    <th>Class 7</th>
                    <th>Class 8</th>
                    <th>Class 9</th>
                    <th>Class 10</th>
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