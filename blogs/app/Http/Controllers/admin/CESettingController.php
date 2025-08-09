<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\ClassElection;
use App\Models\ClassElectionRecord;
use App\Models\User;
use Auth;
use Notification;
use App\Notifications\MonitorNotification;
use Illuminate\Http\Request;

class CESettingController extends Controller
{
    public function setting()
    {
        $setting = Setting::find(1);
        $setting->get()->toarray();
        return view('admin.setting.classelection',compact('setting'));
    }
    public function settingpost($class)
    {
        $setting = Setting::find(1);
        $a = "class_monitor".$class;
        $value = $setting ->$a;
        // dd($setting ->$a);
        if($value == 0)
        {
            $setting ->$a = 1;

        }
        else
        {
            $setting -> $a = 0;
        }
        $setting->save();
        return redirect()->back();
    }

    public function showresult($class)
    {
        $setting = Setting::find(1);
        $a = "class_monitor".$class;
        $value = $setting ->$a;
        if($value == 1)
        {
            $Acandidates = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->whereHas('user', function($query){$query->where('sec', 'A');})->get();
            $Bcandidates = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->whereHas('user', function($query){$query->where('sec', 'B');})->get();
            $totalstudnt = User::where('class',$class)->count();
            $totalvote = User::where('class',$class)->where('voted_class',1)->count();
            $totalvoteA = User::where('class',$class)->where('sec','A')->where('voted_class',1)->count();
            $totalvoteB = User::where('class',$class)->where('sec','B')->where('voted_class',1)->count();
            // dd($Acandidates ,$Bcandidates );
            return view('admin.setting.showelectionresult',compact('Acandidates','Bcandidates','totalvote','totalvoteA','totalvoteB','totalstudnt','class'));
        }
        else
        {
            return abort(404);
        }
    }

    public function endelection($class)
    {
        $totalstudnt = User::where('class',$class)->count();
        $totalvote = User::where('class',$class)->where('voted_class',1)->count();
        $percent = $totalvote/$totalstudnt * 100;
        // dd($percent);
        if ($percent > 90)
        {
            //Assigned the monitor
            $hvmA = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->whereHas('user', function($query){$query->where('sec', 'A');})->where('c_post','m')->orderBy('vote_count','Desc')->first();
            $hvmB = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->whereHas('user', function($query){$query->where('sec', 'B');})->where('c_post','m')->orderBy('vote_count','Desc')->first();
            $hvvmA = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->whereHas('user', function($query){$query->where('sec', 'A');})->where('c_post','vm')->orderBy('vote_count','Desc')->first();
            $hvvmB = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->whereHas('user', function($query){$query->where('sec', 'B');})->where('c_post','vm')->orderBy('vote_count','Desc')->first();
            // dd($hvmA->user_id);
            //saving/Assigning sec A monitor 
            $usrpst = User::find($hvmA->user_id);
            $usrpst ->stu_post = 'm';
            $usrpst->save();
            //saving/Assigning sec B monitor 
            $usrpst = User::find($hvmB->user_id);
            $usrpst ->stu_post = 'm';
            $usrpst->save();
            //saving/Assigning sec A  vice-monitor 
            $usrpst = User::find($hvvmA->user_id);
            $usrpst ->stu_post = 'vm';
            $usrpst->save();
            //saving/Assigning sec A  vice-monitor 
            $usrpst = User::find($hvvmB->user_id);
            $usrpst ->stu_post = 'vm';
            $usrpst->save();

            $data = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->get();
            // Created/updated the data in the records
            $data_records = new ClassElectionRecord;
            $data_records-> class = $class;
            $data_records-> admin_detail = ['id' => Auth::user()->id,'name'=>Auth::user()->name];
            $finalArray = array();
            
            foreach($data as $dat)
                {
                    array_push($finalArray, array(
                            'id'=>$dat->id,
                            'user_id'=>$dat->user_id,
                            'image'=>$dat->image,
                            'vote_count'=>$dat->vote_count,
                            'c_post' =>$dat->c_post,
                            'created_at'=>$dat->created_at,
                            'updated_at'=>$dat->updated_at,
                    ), 
                );};
            $data_records-> candidates_data = $finalArray;
            $data_records->save();
            $data = ClassElection::whereHas('user', function($query)use($class){$query->where('class', $class);})->get('id');
                
            //Notifying the corresponding user
            $user = User::where('class',$class)->get();
            $notify_data = [
                'body' => "Your class monitor election has been ended successfully.Click to check out result",
                'url' => route('classelection'),
            ];
            Notification::send($user, new MonitorNotification($notify_data));
            
            //deleted the candidated
            ClassElection::wherein('id',$data)->delete();
            // dd($data);
            
            //turning off the election
            $setting = Setting::find(1);
            $a = "class_monitor".$class;
            $value = $setting ->$a;
            if($value == 1)
            {
                $setting -> $a = 0;
            }

            returnredirect(route('admin.dashboard'))->with('message','You class '.$class.' Monitor and Vice-monitor has been assigned successfully and all the students of class has been notified ');
            redirect(route('admin.dashboard'))->with('message','You class '.$class.' Monitor and Vice-monitor has been assigned successfully and all the students of class has been notified ');

        }
        else
        {
            return redirect()->back()->with('message','The total voting Percent Must Be Above 90');
        }
             
    }
}