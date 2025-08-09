<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Result;
use Auth;

class ResultController extends Controller
{
    public function result()
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }else
        {
        $results = Result::where('class','=',Auth::user()->class)->where('term',"c")->get();
        $results1 = Result::where('class','=',Auth::user()->class)->where('term',"f")->get();
        $results2 = Result::where('class','=',Auth::user()->class)->where('term',"first")->get();
        return view('user.result',compact('results'));
        }
    }
}
