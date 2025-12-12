<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    //
    public function register(Request $request){

        $validate=$request->validate(
            [
                'first_name'=>'required|max:25|min:3',
                'last_name'=>'required|max:25|min:3',
                'email'=>'required|email|unique:users',
                'password'=>'required|max:16|min:6',
                'phone'=>'required|digits:10|integer',

            ]
        );
        
        if($request->file('image')){

            $image=$request->file('image');
            $img_name=rand(100000,99999).time().$image->getClientOriginalName();
            $image->move('image', $img_name);
            $img_name='image/'.$img_name;
        }

        $user=new User;
        $user->first_name=$request->first_name;
        $user->last_name=$request->last_name;
        $user->email=$request->email;
        $user->gender=$request->gender;
        $user->password=Hash::make($request->password);
        $user->phone=$request->phone;
        $user->city_id=$request->city_id;
        $user->hobby=($request->hobby) ? implode(',',$request->hobby) : null; //aarry to string use implode
        $user->image=isset($img_name) ? $img_name : null;
        $user->save();

        return redirect('/')->with('success','User Created Successfully...');
    }
}
