<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
Use Auth;

class FriendController extends Controller
{
    public function friend()
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }else
        {
        $users = User::where("class","=",Auth::user()->class)->where('id','!=', Auth::user()->id)->get();
        $user = User::where("class","=",Auth::user()->class)->where('id','!=', Auth::user()->id)->count();
        return view('user.friends',compact('users','user'));
        }
    }

    public function user($id,$name)
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }else
        {
        
        $users = User::find($id);
        if( Auth::user()->class != $users->class)
        {
            return abort(404);
        }else{
        return view('user.profile',Compact('users'));
        }
        }
    }

    // public function profile()
    // {
    //     $users = User::where("id","=",Auth::user()->id)->get();
    //     return view('user.profile',Compact('users'));
    // }

    public function useredit($id)
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }
        else
        {
            $user = User::find($id);
            if(Auth::user()->id == $user->id)
            {
                $user = User::find($id);
                return view('user.profileedit',compact('user'));
            }else
            {
                return abort(404);
            }
        }
    }
    public function usereditsave(Request $request,$id)
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }
        else
        {
            $user = User::find($id);
            if(Auth::user()->id == $user->id)
            {
                $user = User::find($id);
                //For Image
                if ($request->hasFile('image')){
                    $file = $request->file('image');
                    $extension = $file->getClientOriginalExtension();
                    $filename= time().'.'.$extension;
                    $file->move('images/student/',$filename);
                    $user->image = $filename;
                }
                $user->description = $request->description;
                $user->save();
                return redirect()->back();
            }
        }
    }

    public function postedit($uid,$id)
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }
        else
        {
            $p = Post::find($id);
            if($p->user_id != Auth::user()->id)
            {
                return abort(404);
            }else{
                $post = Post::find($id);
                return view('user.postedit',compact('post'));
            }
        }
    }

    public function posteditsave(Request $request,$id)
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }
        else
        {
            $p = Post::find($id);
            if($p->user_id != Auth::user()->id)
            {
                return abort(404);
            }else{
                $post = Post::find($id);
                //For Image
                if ($request->hasFile('image')){
                    $file = $request->file('image');
                    $extension = $file->getClientOriginalExtension();
                    $filename= time().'.'.$extension;
                    $file->move('images/post/',$filename);
                    $post->image = $filename;
                }
                $post->description = $request ->description;
                $post->save();
                return redirect(route('user',[$post->user->id,$post->user->name]))
                    ->with('message',ucfirst($post->user->name).' your post has been updated successfully');
            }
        }

    }

    public function postdelete($id)
    {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }
        else
        {
            $p = Post::find($id);
            if($p->user_id != Auth::user()->id)
            {
                return abort(404);
            }else{

                Post::where('id',$id)->delete();
                return redirect()->back()->with('message','Your post has been deleted Successfully');
            }
        }
    }
}
