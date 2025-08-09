<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rpost;

class RecentPostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Rpost::orderby('created_at','desc')->paginate(5);
        return view('admin.recentpost.show',compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.recentpost.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         
        $this->validate($request,[
            'title'=>'required',
        ]);
     
 
        $rpost = new Rpost;
        //forimage
        if ($request->hasFile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename= time().'.'.$extension;
            $file->move('images/rpost/',$filename);
            $rpost->image = $filename;
        }
       
        $rpost->title = $request->title;
        $rpost->slug = \Str::slug($request->title);
        $rpost->description = \Str::ucfirst($request->description);
        $rpost->publish = $request->publish;
        $rpost->save();
        
        return redirect(route('recentpost.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = Rpost::find($id);
        return view('admin.recentpost.edit',compact('post'));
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
        
        $rpost = Rpost::find($id);
        //forimage
        if ($request->hasFile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename= time().'.'.$extension;
            $file->move('images/rpost/',$filename);
            $rpost->image = $filename;
        }
       
        $rpost->title = $request->title;
        $rpost->slug = \Str::slug($request->title);
        $rpost->description = \Str::ucfirst($request->description);
        $rpost->publish = $request->publish;
        $rpost->save();
        
        return redirect(route('recentpost.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Rpost::where('id',$id)->delete();
        return redirect()->back();
    }
}
