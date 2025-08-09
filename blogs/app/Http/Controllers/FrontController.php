<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Rpost;
use App\Models\Post;
use App\Models\Like;
use App\Models\User;
use App\Models\Comment;
use Auth;
use Carbon\Carbon;

class FrontController extends Controller
{
    public function index()
    {
            $posts = Rpost::orderby('created_at','desc')->where('publish','1')->get()->take(5);
            $sliders = Slider::orderby('created_at','desc')->where('publish','1')->get();
            return view('welcome',compact('sliders','posts'));
        
    }

    public function rpost()
    {
        $posts = Rpost::orderby('created_at','desc')->where('publish','1')->paginate(6);
        return view('user.recentpost.rpost',compact('posts'));
        
    }

    public function singlerpost($id,$slug)
    {
        $post = Rpost::find($id);
        $c = $post->views;
        // dd($c);
        $post ->views = $c + 1;
        $post->save();
        return view('user.recentpost.singlerpost',compact('post'));
        
    }

    public function contact()
    {

    }

    public function cpassword()
    {
        return view('auth.changepassword');
    }
    public function cpasswordchange(Request $request)
    {
        if (!(\Hash::check($request->get('current-password'), Auth::user()->password))) {
            // The passwords matches
            return redirect()->back()->with("error","Your current password does not matches with the password.");
        }

        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            // Current password and new password same
            return redirect()->back()->with("error","New Password cannot be same as your current password.");
        }

        $validatedData = $request->validate([
            'current-password' => 'required',
            'new-password' => 'required|string|min:10|confirmed',
        ]);

        //Change Password
        $user = Auth::user();
        $user->password = bcrypt($request->get('new-password'));
        $user->password_changed_at = Carbon::now();
        $user->save();

        return redirect(('/'))->with('message','Your Password changed successfully');
    }

    public function readnotification($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();
        $notification->markAsRead();
        // $notification->save();
    }

    public function like($id)
    {
        $post = Post::find($id);
        $like = $post->likes()->where('user_id',auth()->user()->id)->first();
        //if not liked then like
                if(!$like)
                {
                    Like::create([
                        'post_id' => $id,
                        'user_id' => auth()->user()->id
                    ]);

                    return redirect()->back()->with('message','Liked');
                }
                else{
                 //else dislike it
                $like->delete();

                return redirect()->back()->with('message','Disliked');
                }

    }

    public function comment(Request $request,$id)
    {
        if(Auth::user()->can_comment ==1)
        {
        $post = Post::find($id);

        $cmt = new Comment;
        $cmt -> user_id = Auth::user()->id;
        $cmt -> post_id = $id;
        $cmt -> comment = $request -> comment;
        $cmt->save();
        //Notifying the corresponding user
        $uid = Auth::user()->id;
        $cuser = User::find($uid);
        $a = $post->user->id;
        $puser = User::find($a);
            if($post->user->id != $uid)
            {
                $comment_data = [
                    'body' => $cuser->name."has commented in your post",
                    'url' => "",
                ];
            Notification::send($puser, new MonitorNotification($comment_data));
            }

        return redirect()->back()->with('message','Your Comment has been submitted Successfully');
        }
        return redirect()->back()->with('message','you are restricted from commenting in the post');
    }

    public function monitorcontroll($id)
    {
        $ids = User::find($id);

        $class = Auth::user()->class;
        $sec = Auth::user()->sec;
        if($ids->stu_post=='m')
        {
        $users = User::where('class',$class)->where('sec',$sec)->get();
        return view('user.monitor.mcontroll',compact('users'));
        }
        else
        {
            return abort(404);
        }
    }

    public function monitorcontrolledit($userid,$monid)
    {
        $ids = User::find($monid);
        $userids = User::find($userid);

        if($ids->stu_post =='m' && $ids->class == $userids->class && $ids->sec == $userids->sec)
        {
        $users = User::find($userid);
        
        return view('user.monitor.pedit',compact('users'));
        }
        else{
            return abort(404);
        }
    } 

    public function monitorcontrollsubmit($userid,$monid,Request $request)
    {
        $ids = User::find($monid);

        $class = Auth::user()->class;
        $sec = Auth::user()->sec;
        if($ids->stu_post=='m'&& $ids->class == $userids->class && $ids->sec == $userids->sec)
        {
            $user = User::find($userid);
            $user->can_post = $request-> post;
            $user->can_comment = $request-> comment;
            $user ->save();
            return redirect(route('mcontrol',$monid));
        }
        else
        {
            return abort(404);
        }

    }
}
