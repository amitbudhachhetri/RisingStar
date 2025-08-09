<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Auth;

class PostController extends Controller
{
     public function post()
     {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }else
        { 
            $class = Auth::user()->class;
            // orderby('created_at','desc')->where('user_class',"=",Auth::user()->class)->paginate(5);
            $posts = Post::whereHas('user', function($query) use($class){$query->where('class', $class);})->orderby('created_at','desc')->withCount('comments','likes')
            ->with('likes',function($like)
                { 
                    return $like->where('user_id',auth()->user()->id)
                    ->select('id','user_id','post_id')->get();
                })->paginate(5);
            // dd($posts); //;get()->toarray()
            return view('user.posts',compact('posts'));
            
        }
     }
     public function create()
     {

        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }else
        {
            if(Auth::user()->can_post ==1 ){
            return view('user.createpost');
            }
            else
            {
                return redirect()->back()->with('message','You are Restricted From Creating post !');
            }
        }
     }
     public function store(Request $request)
     {
        if(Auth::user()->password_changed_at == null)
        {
            return redirect(route('changepassword'));
        }
        else
        {
            if(Auth::user()->can_post ==1 ){
                $this->validate($request,[
                    'description'=>'required',
                ]);
            
        
                $post = new Post;
                //forimage
                if ($request->hasFile('image')){
                    $file = $request->file('image');
                    $extension = $file->getClientOriginalExtension();
                    $filename= time().'.'.$extension;
                    $file->move('images/post/',$filename);
                    $post->image = $filename;
                }
            
                $post->description = $request->description;
                $post->user_id = Auth::user()->id;
                $post->user_name = Auth::user()->name;
                $post->user_class = Auth::user()->class;
                $post->save();
                return redirect(('/posts'));
            }
            else{
                return redirect()->back()->with('message','You are Restricted From Creating post !');
            }
        }
     }
}
