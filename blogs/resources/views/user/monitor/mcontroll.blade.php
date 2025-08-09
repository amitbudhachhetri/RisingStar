@extends('layouts.main')
@section('body')
<div class="container">
    <h4 class="text text-primary" style="margin-top:1em;"> Being Monitor You check the post of others and controll who can post and who can comment</h4>

   <center> <table border=2 style="margin-top:1em;margin-bottom:3em;">
        <tr>
            <th>S.N</th>
            <th>Name</th>
            <th>class</th>
            <th>sec</th>
            <th>can post</th>
            <th>Can Comment</th>
            <th>Edit</th>
        </tr>
        @forelse ($users as $user)
            <tr>
                <td>{{$loop->index + 1}}</td>
                <td>{{$user->name}}</td>
                <td>{{$user->class}}</td>
                <td>{{$user->sec}}</td>
                <td> 
                    @if($user->can_post == 1)
                    <p class="text text-primary"> Can Post</p>
                    @else
                    <p class="text text-danger">Cannot Post</p>
                    @endif
                 </td>
                <td>
                    @if($user->can_comment == 1)
                    <p class="text text-primary"> Can Comment</p>
                    @else
                    <p class="text text-danger">Cannot Comment</p>
                    @endif
                </td>
                <td><a href="{{route('mcontroll.edit',[$user->id,Auth::user()->id])}}"><i class="fa fa-edit"></i></a></td>
                <form>
            </tr>
        @empty
            
        @endforelse
        
    </table></center>
    
</div>
@endsection