@extends('layouts.main')
@section('body')
<div class="container">
    @include('includes.messages')
    <form role="form" action="{{route('usereditsave',$user->id)}}" method="post" enctype="multipart/form-data" >
        {{ csrf_field() }}
        {{method_field('post')}} 
    <div class="row">

        <div class="col-md-4">
            <div class="form-group" style="margin-top:2em;margin-bottom:2em;">
                <input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)" style="display: none;">
                 <label for="file" class="btn btn-primary" style="cursor: pointer;" target="_blank">Upload Image</label></br>
                <img id="output" width="200" style="border-radius:50%;" />

                @if($user->image != '')
                <div class="form-group">
                    <p><label for="file" style="cursor: pointer;">Previous Image</label></p>
                  <p><img id="output" width="200" src= "{{asset('images/student/'.$user->image)}}" style="border-radius:50%"/></p>
                    </div>
                @else
                @endif
            </div>
        </div>

        <div class="col-md-8">
            
            <div  Style="margin-top:1em;">
                <label for="exampleInputEmail1" class="form-label">Name</label>
                <input type="text" class="form-control" id="end" name="name" value=" {{ucfirst( $user->name)}}" readonly >
            </div>

            <div style="margin-top:1em;margin-bottom:2em;">
                <label for="exampleInputEmail1" class="form-label">About You</label>
                <textarea type="text" class="form-control" id="end" name="description" >{{ucfirst( $user->description)}}</textarea>
            </div>

            <div class="col-lg-6" style="margin-top:2em;margin-bottom:2em;">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href='{{route('user',[$user->id,$user->name])}}' class="btn btn-warning">Back</a>
            </div>

        </div>

    </div>
</form>
</div>
<script>
    var loadFile = function(event) {
        var image = document.getElementById('output');
        image.src = URL.createObjectURL(event.target.files[0]);
    };
</script>
@endsection
@section('script')
    
@endsection