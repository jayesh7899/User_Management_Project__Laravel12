<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Website;
use Illuminate\Support\Facades\Auth;

class WebsiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $project=Website::where('user_id',Auth::id())->paginate(5);

        $search=$request->input('search',null);

        if ($search){
            $project=Website::where('project_title','like','%'.$search.'%')
            ->orWhere('project_title','like','%'.$search.'%')
            ->orWhere('department','like','%'.$search.'%')
            ->orWhere('used_languages','like','%'.$search.'%')
            ->orWhere('description','like','%'.$search.'%')
            ->orWhere('status','like','%'.$search.'%')
            ->where('user_id',Auth::id())
            ->paginate('5');
        }
        return view('website.list', compact('project','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        
        return view('website.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());

        // $validate=$request->validate(
        //     [
        //         'project_title'=>'required|max:25|min:3',
                
        //         'used_languages'=>'required|max:25|min:3',
        //         'description'=>'required|max:30|min:10',
        //         'phone'=>'required|digits:10|integer',

        //     ]
        // );

        $project=new Website;
        $project->user_id=Auth::id();
        $project->project_title=$request->project_title;
        $project->department=$request->department;
        $project->used_languages=$request->used_languages;
        $project->description=$request->description;
        $project->status=$request->status;
        $project->save();

        return redirect('website/list')->with('success','Project Added Successfully...');;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $project=Website::find($id);
        return view('website.show',compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        // echo $id;
        $project=Website::find($id);
        return view('website.edit',compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,String $id)
    {
        //
        $project=Website::find($id);
        //in update route also pass this id and form field also like action="{{ url('website/update',$project->id) }}"
        $project->project_title=$request->project_title;
        $project->department=$request->department;
        $project->used_languages=$request->used_languages;
        $project->description=$request->description;
        $project->status=$request->status;
        $project->save();

        return redirect('website/list')->with('success','Project Updated Successfully...');;
   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $project=Website::find($id);
        
        $project->delete();

        return redirect('website/list')->with('success','Project Deleted Successfully...');
    }
}
