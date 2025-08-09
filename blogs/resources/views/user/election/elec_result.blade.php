@extends('layouts.main')
@section('body')

<div class="container">
    <div style="margin-top:16em;margin-bottom:12em;" >
        <center>
            <h1 style="color:green">The result is Given Below</h1>
            <h1>Your Current Monitor is 
                @foreach ( $userms as $userm)
                     {{ucfirst($userm['name'])}} <br>
                {{-- @empty --}}
                    
                @endforeach
                <h1>Your Current Vice Monitor is 
                    @foreach ( $uservms as $userm)
                         {{ucfirst($userm['name'])}} <br>
                    {{-- @empty --}}
                        
                    @endforeach
            </h1>
                    </center>
        </h1>
    </div>
</div>
@endsection