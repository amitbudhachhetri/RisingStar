@extends('layouts.main')
@section('body')
<div class="container">
    <center><h1 class="text text-primary">Result for Class 8</h1></center>
    <div class="row">
        <div class="col-md-12">
           <center> <table border="1" style ="margin-bottom:3em;">
               <tr>
                <th class="text text-success" colspan=14> <center>Result Of Class{{Auth::user()->class}}</center> </th>
               </tr>
                <tr>
                <th>S.N.</th>
                <th>Name</th>
                <th>Class</th>
                <th>Section</th>
                <th>science</th>
                <th>Social</th>
                <th>English</th>
                <th>Health</th>
                <th>Nepali</th>
                <th>Math</th>
                <th>Computer</th>
                <th>O.P.T Math</th>
                <th>Total</th>
                <th>Division</th>
                </tr>
                @foreach ($results as $result )
                <tr>
                    <td>{{$loop->index+1}}</td>
                    <td>{{ucfirst($result->name)}}</td>
                    <td>{{$result->class}}</td>
                    <td>{{$result->sec}}</td>
                    <td>{{$result->sci}}</td>
                    <td>{{$result->sco}}</td>
                    <td>{{$result->eng}}</td>
                    <td>{{$result->hep_oep}}</td>
                    <td>{{$result->nep}}</td>
                    <td>{{$result->math}}</td>
                    <td>{{$result->comp}}</td>
                    <td>{{$result->optmath}}</td>
                    <td>{{$result->total}}</td>
                    <td>{{$result->div}}</td>
                </tr>
                @endforeach
            </table></center>
        </div>
    </div>
</div>
@endsection