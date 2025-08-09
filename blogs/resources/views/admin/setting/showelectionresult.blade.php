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
            @include('includes.messages')
            <div style="margin-left:24em;" class="row">
                {{-- <div class="col-md-2">
                    <form id="reset" method="post" action="" style="display:none">
                        {{csrf_field() }}
                        {{method_field('GET')}}
                        route('
                      </form>
                      
                      <a class='col-lg-offset-4 btn btn-danger' onclick="
                    if(confirm('Are you sure, You want to reset!! Reset will set the voting proces in initial stage. All the vote count and vote will be deleted and will be 0.'))
                    {
                      event.preventDefault();
                      document.getElementById('reset').submit();
                      }
                      else
                      {
                        event.preventDefault();
                      }" ><span>Reset</span></a>
                </div> --}}
                <div class="col-md-2">
                    <form id="end" method="post" action="{{route('endelection',$class)}}" style="display:none">
                        {{csrf_field() }}
                        {{method_field('post')}}
                      </form>
                      
                      <a class='col-lg-offset-4 btn btn-danger' onclick="
                      if({{$totalvote}} < {{$totalstudnt}})
                      {
                        event.preventDefault();
                        if(confirm('Not all student voted till now!? Are You Sure wanna continue?'))
                        {
                        event.preventDefault();
                            if(confirm('Are you sure, You want to end Election! And assign new monitor for class '+{{$class}}+' A notification will be published to all the student of class '+{{$class}}+'Thank You!!'))
                            {
                            event.preventDefault();
                            document.getElementById('end').submit();
                            }
                            else
                            {
                                event.preventDefault();
                            }
                        }else{
                            event.preventDefault();
                        }
                      }
                      else if({{$totalvote}} == {{$totalstudnt}})
                      { 
                        event.preventDefault();
                            if(confirm('Are you sure, You want to end Election! And assign new monitor for class '+{{$class}}+' A notification will be published to all the student of class '+{{$class}}+ '. Thank You!!'))
                            {
                            event.preventDefault();
                            document.getElementById('end').submit();
                            }
                            else
                            {
                                event.preventDefault();
                            }
                      }" ><span>End Election and Assign Monitor</span></a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                <h2 class = "text text-success"> Total Student of Class {{$class}} : <p class="btn btn-primary">{{$totalstudnt}}</p></h2>
                </div>   
                <div class="col-md-4">
                    <h2 class = "text text-success"> Total Student Remained to vote: <p class="btn btn-primary">{{$totalstudnt-$totalvote}}</p></h2>
                </div> 
                <div class="col-md-4">
                  <h2 class = "text text-success"> Total Student voted till now in (%) <p class="btn btn-primary">{{number_format($totalvote/$totalstudnt*100, 2, '.', ',')}}%</p></h2>
              </div> 
            </div> 
            <div class="row">
                <div class="col-md-4">
                <h2 class = "text text-success"> Total Student Voted till now : <p class="btn btn-primary">{{$totalvote}}</p></h2>
                </div>
                <div class="col-md-4">
                    <h2 class = "text text-success"> Total Student Voted till now(A) : <p class="btn btn-primary">{{$totalvoteA}}</p></h2>
                </div>
                <div class="col-md-4">
                    <h2 class = "text text-success"> Total Student Voted till now(B) : <p class="btn btn-primary">{{$totalvoteB}}</p></h2>
                </div>
            </div><!-- /.box-header -->
            <div class="box-body">
                    <h3 class="text text-success">Section A Voting Result</h3>
                        <table id="" class="table table-bordered table-striped">
                            <thead>
                            
                            <tr>
                                <th>S.N</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Sec</th>
                                <th>Post</th>
                                <th>Logo</th>
                                <th>VoteCount</th>
                                
                            </tr>
                            </thead>
                            <tbody>
                                
                            @forelse ($Acandidates as $candidate )
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$candidate->user->name}}</td>
                                <td>{{$candidate->user->class}}</td>
                                <td>{{$candidate->user->sec}}</td>
                                <td>
                                    @if ($candidate->c_post == 'm')
                                        Monitor
                                        @else
                                        Vice-Monitor
                                    @endif
                                </td>
                                <td><div class="col-sm-4 col-md-2">
                                    <img src="{{asset('images/class_election/'.$candidate->image)}}" height="70px"  width="auto"; max-width="500px">
                                </div></td>
                                <td class="btn btn-success">{{$candidate->vote_count}}</td>
                            </tr>
                            @empty
                                
                            <center><tr>
                                <td class="text text-danger" colspan="7">No any Candidates are Selected For Voting</td>
                            </tr></center>
                            @endforelse
                            </tbody>
                            
                            <tfoot>
                                <tr>
                                    <th>S.N</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Sec</th>
                                    <th>Post</th>
                                    <th>Logo</th>
                                    <th>VoteCount</th>
                                    
                                </tr>
                            </tfoot>
                        </table>

                        <h3 style="margin-top:4em;" class="text text-success">Section B Voting Result</h3>
                        <table id="" class="table table-bordered table-striped" >
                            <thead>
                            
                            <tr>
                                <th>S.N</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Sec</th>
                                <th>Post</th>
                                <th>Logo</th>
                                <th>VoteCount</th>
                                
                            </tr>
                            </thead>
                            <tbody>
                                
                            @forelse ($Bcandidates as $candidate )
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$candidate->user->name}}</td>
                                <td>{{$candidate->user->class}}</td>
                                <td>{{$candidate->user->sec}}</td>
                                <td>
                                    @if ($candidate->c_post == 'm')
                                        Monitor
                                        @else
                                        Vice-Monitor
                                    @endif
                                </td>
                                <td><div class="col-sm-4 col-md-2">
                                    <img src="{{asset('images/class_election/'.$candidate->image)}}" height="70px"  width="auto"; max-width="500px">
                                </div></td>
                                <td class="btn btn-success">{{$candidate->vote_count}}</td>
                            </tr>
                            @empty
                                
                            <center><tr>
                                <td class="text text-danger" colspan="7">No any Candidates are Selected For Voting</td>
                            </tr></center>
                            @endforelse
                            </tbody>
                            
                            <tfoot>
                                <tr>
                                    <th>S.N</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Sec</th>
                                    <th>Post</th>
                                    <th>Logo</th>
                                    <th>VoteCount</th>
                                    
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