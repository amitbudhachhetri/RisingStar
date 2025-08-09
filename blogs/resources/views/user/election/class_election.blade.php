@extends('layouts.main')
@section('body')
@auth
        <div class="container">
            <div class="row">
                <h1 class="text text-primary"><u> Choose the Candidate for vote</u></h1>
                <div class="col-md-8" style="margin-bottom:2em;margin-top:1em;">
                  @include('includes/messages')
                  <form role="form" action="{{route('vote_class')}}" method="post">
                    {{csrf_field()}}
                    <table style="width:100%;margin-bottom:1em;" border="1">
                        <tr>
                         <th colspan="3"><h2>Monitor</h2></th>
                       </tr>
                       <tr>
                         <th><h3>Name</h3></th>
                         <th><h3>Symbol</h3></th>
                         <th><h3>Choose</h3></th>
                       </tr>
                       @forelse ($monitors as $monitor)
                       <tr>
                        <td><h4>{{ucfirst($monitor->user->name)}}</h4></td>
                        <td><img src="{{asset('images/class_election/'.$monitor->image)}}" width="125"></td>
                        <td><input type="radio" id="html" name="monitor" value="{{$monitor->id}}"><br></td>
                      </tr>
                      @empty
                      <td colspan="3"class="text text-danger"><center><b>No Candidates Selected Yet</b></center></td> 
                      @endforelse
                    </table>
                    <table style="width:100%;margin-bottom:1em;" border="1">
                        <tr>
                         <th colspan="3" ><h2>Vice Monitor</h2></th>
                       </tr>
                       <tr>
                         <th><h3>Name</h3></th>
                         <th><h3>Symbol</h3></th>
                         <th><h3>Choose</h3></th>
                       </tr>
                       @forelse ($vicemonitors as $monitor)
                       <tr>
                        <td><h4>{{ucfirst($monitor->user->name)}}</h4></td>
                        <td><img src="{{asset('images/class_election/'.$monitor->image)}}" width="125"></td>
                        <td><input type="radio" id="html" name="v_monitor" value="{{$monitor->id}}"></td>
                      </tr>
                      @empty
                      <td colspan="3"class="text text-danger"><center><b>No Candidates Selected Yet</b></center></td> 
                      @endforelse
  
                     </table>
                     <button class="btn btn-primary">Submit</button>
                 </form>
                </div>
            </div>
        </div>
    
    @else
    <div  style = "background-image: url({{asset('images/rising.jpg')}}); width:100%; height:500px; background-position: center;
    background-repeat: no-repeat;
    background-size: cover;opacity: 0.85;">
      {{-- <div class="row"> --}}
        <center>
        <h1 style="" class="text text-primary"></h1>
        {{-- <h1 style="" class="text text-primary"> Students Login</h1> --}}
        <br>)
        <a href="{{route('login')}}"><button class="btn btn-primary" style="margin-bottom:11.1em;margin-top:12em;opacity:1;"> Students Login</button>
        </center>
      {{-- </div> --}}
      </div>
    @endauth
@endsection