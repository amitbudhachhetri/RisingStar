<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $students = User::paginate(15);
        return view('admin.student.table',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.student.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $users = User::find($id);
        $user = $users->id;
        $posts = Post::whereHas('user', function($query) use($user){$query->where('class', $user);})->paginate(5);
        return view('admin.student.show',compact('posts','users'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function changepassword($id)
    {
        $user = User::find($id);
        return view('admin.student.cpassword',compact('user'));
    }
    public function changepasswordpost(Request $request)
    {
        $validatedData = $request->validate([
            'new-password' => 'required|string|min:10|confirmed',
        ]);
        $id = $request->id;
        //Change Password
        $user = User::find($id);
        $user->password = bcrypt($request->get('new-password'));
        $user->password_changed_at = null;
        $user->save();

        return redirect(route('students.index'))->with('message',ucfirst($user->name)." 's ".' Password changed successfully');
    }
}
