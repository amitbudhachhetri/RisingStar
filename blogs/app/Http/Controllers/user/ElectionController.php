<?php
namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\ClassElection;
use App\Models\Setting;
use App\Models\User;
use Auth;

class ElectionController extends Controller
{
    public function celection()
    {
        $a = "class_monitor".Auth::user()->class;
        $s =  Setting::find(1);
        $setting = $s -> $a;
        // dd($setting);
        $c=Auth::user()->class;

        if($c == 6 ||$c == 7 || $c == 8 || $c == 9|| $c== 10)
        {
            if(Auth::user()->password_changed_at == null)
            {
                return redirect(route('changepassword'));
            }
            else
            {
                if(Auth::check())
                {
                    if($setting == 1)
                    {
                        if(Auth::user()->voted_class == 0)
                        {
                            if(Auth::user()->sec == "A")
                            {
                                $monitors = ClassElection::where('c_post',"=",'m')->whereHas('user', function($query){$query->where('sec', 'A');})->whereHas('user', function($query){$query->where('class', Auth::user()->class);})->get();
                                $vicemonitors = ClassElection::where('c_post',"=",'vm')->whereHas('user', function($query){$query->where('sec', 'A');})->whereHas('user', function($query){$query->where('class', Auth::user()->class);})->get();
                                return view('user.election.class_election',compact('monitors','vicemonitors'));
                            }
                            elseif(Auth::user()->sec == "B")
                            {
                                $monitors = ClassElection::where('c_post',"=",'m')->whereHas('user', function($query){$query->where('sec', 'B');})->get();
                                $vicemonitors = ClassElection::where('c_post',"=",'vm')->whereHas('user', function($query){$query->where('sec', 'B');})->get();
                                return view('user.election.class_election',compact('monitors','vicemonitors'));
                            }else
                            {
                                dd('section not defined');
                            }
                        } else
                        {
                            //make a setting for vote class like publish the vote count in dashboard who become the 
                            //monitor and all show pause thevoting proces and show who is monitor
                            return view('user.election.voted_page');
                        }
                    }
                    else
                    {
                        $userms = User::where('class',Auth::user()->class)->where('sec',Auth::user()->sec)->where('stu_post','m')->get()->toarray();
                        $uservms = User::where('class',Auth::user()->class)->where('sec',Auth::user()->sec)->where('stu_post','vm')->get()->toarray();
                    //    dd($userms,$uservms);
                        return view('user.election.elec_result',compact('userms','uservms'));
                    }
                }
            return view('user.election.class_election');
            }    
        }
        else
        {
            return view('user.election.noelection')->with('message','This Feature is Currently off For You');
        }    
    }

    public function vote(Request $request)
    {
        $this->validate($request,[
            'monitor'=>'required',
            'v_monitor'=>'required',
        ]);

        if(Auth::user()->voted_class == 0)
        {
            $id = Auth::user()->id;
            $student = User::find($id);
            $student-> voted_class = 1 ;
            $student-> voted_id_class = json_encode(['monitor_id'=> $request->monitor, 'vice_monitor_id'=> $request->v_monitor]);
            // $data->product_details = json_encode(['ProductType'=>$request->product_type,'ProductPrice'=>$request->product_price,'ProductDescription'=>$request->product_description]);
            $student -> save();

            
            $monitor_id = $request->monitor;
            $monitor = ClassElection::find($monitor_id);
            $count = $monitor->vote_count;
            $monitor-> vote_count = $count + 1 ;
            $monitor -> save();

            $monitor_id = $request->v_monitor;
            $monitor = ClassElection::find($monitor_id);
            $count = $monitor->vote_count;
            $monitor-> vote_count = $count + 1 ;
            $monitor -> save();(route('welcome'));
            return redirect()->back();
        }
        else
        {
            return redirect()->back();
        }
    }
}
