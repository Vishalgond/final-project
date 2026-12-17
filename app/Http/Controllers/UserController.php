<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Slider;
use App\Models\Vehicle;
use Hash;
use Session;

class UserController extends Controller
{
    public function signUp(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                'name'=>'required',
                'email'=>'required|email',
                'phone'=>'required',
                'password'=>'required|min:8',
                'c_password'=>'required|min:8|same:password'
            ]);
            $user = new User;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->password = Hash::make($req->password);
            $user->role = 'user';
            $user->save();
            return redirect()->back()->withSuccess('Your Account created Successfully.You can login for other');
        }else{
            return view('signup');
        }
    }

    public function login(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                'username'=>'required|email',
                'password'=>'required|min:8',
            ]);
            $user = User::where('email',$req->username)->first();
            if($user){
                if(Hash::check($req->password,$user->password)){
                    $req->session()->put('logined',$user);
                    if($user->role == 'admin' || $user->role == "user"){
                        return redirect()->route('admin');
                    }
                }else{
                    return redirect()->back()->withFail('Password is wrong'); 
                }
            }else{
                 return redirect()->back()->withFail('Username is not matched'); 
            }

        }else{
            return view('login');
        }
    }

    public function logout(){
        Session::pull('logined');
        return redirect()->route('login');
    }

    public function index(){
        $slider = Slider::all();
        $vehicle = Vehicle::select('*')->limit(4)->get();
        return view('index',['slider'=>$slider,'vehicle'=>$vehicle]);
    }

    public function vehicles(){
        $vehicle = Vehicle::all();
        return view('blog',['vehicle'=>$vehicle]);
    }

    public function productDetails(Request $req){
        $vehicle = Vehicle::find($req->productId);
        $seller = User::find($vehicle->owner_id);
        return view('product-details',['vehicle'=>$vehicle,'seller'=>$seller]);
    }
}
