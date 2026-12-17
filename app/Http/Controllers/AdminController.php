<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Slider;
use App\Models\Vehicle;
use Hash;

class AdminController extends Controller
{
    public function userForm(){
        return view('admin.add-users');
    }
    public function sliderForm(){
        return view('admin.add-slider');
    }

    public function dashboard(){
        return view('admin.index');
    }
    public function postUsers(Request $request){
        $request->validate([
            "name"=>"required",
            "email"=>"required|email|unique:users",
            "phone"=>"required|min:10|max:12",
            "password"=>"required|min:8",
            "role"=>"required",
        ]);
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();
        return redirect()->back()->withSuccess('Users Created Successfully');
    }

    public function getUsers(){
        $user = User::paginate(10);
        return view('admin.users',['user'=>$user]);
    }

    public function updateUsers(Request $request){
        if($request->isMethod('post')){
            $request->validate([
                "name"=>"required",
                "email"=>"required|email",
                "phone"=>"required|min:10|max:12",
                "role"=>"required",
            ]);
            $user = User::find($request->id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->role = $request->role;
            $user->save();
            return redirect()->route('get-users')->withSuccess('Users Updated Successfully');
        }else{
            $user = User::where('id',$request->id)->first();
            return view('admin.update-users',['user'=>$user]);
        }
    }

    public function deleteUsers(Request $request){
        User::where('id',$request->id)->delete();
        return redirect()->back()->withSuccess('Users Deleted Successfully');
    }

    public function postSlider(Request $req){
        $req->validate([
            'heading'=>'required',
            'desc'=>'required',
            'image'=>'required'
        ]);

        $slider = new Slider;
        $slider->heading = $req->heading;
        $slider->desc = $req->desc;
        $image = $req->file('image')->store('slider','public');
        $slider->image = $image;
        $slider->save();
        return redirect()->back()->withSuccess('Slider Added Successfully');
    }

    public function getSlider(){
        $user = Slider::paginate(10);
        return view('admin.slider',['slider'=>$user]);
    }

    public function deleteSlider(Request $req){
        Slider::where('id',$req->id)->delete();
        return redirect()->back()->withSuccess('Slider Deleted Successfully');
    }

    public function getVehicles(){
        if(session('logined')->role == 'user'){
            $vehicle = Vehicle::where('owner_id',session('logined')->id)->paginate(10);
        }else{
            $vehicle = Vehicle::paginate(10);
        }
        
        return view('admin.vehicles-list',['vehicle'=>$vehicle]);
    }

    public function addVehicles(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                'vehicle_name'=>'required',
                'brand'=>'required',
                'model'=>'required',
                'year'=>'required',
                'images'=>'required',
                'origin'=>'required',
                'condition'=>'required',
                'odometer'=>'required',
                'mileage'=>'required',
                'color'=>'required',
                'fuel_type'=>'required',
                'vehicle_no'=>'required',
            ]);
            foreach($req->images as $image){
                $images[]=$image->store('vehicles','public');
            }
            $vehicle = new Vehicle;
            $vehicle->vehicle_name = $req->vehicle_name;
            $vehicle->brand = $req->brand;
            $vehicle->model = $req->model;
            $vehicle->year = $req->year;
            $vehicle->origin = $req->origin;
            $vehicle->condition = $req->condition;
            $vehicle->odometer = $req->odometer;
            $vehicle->mileage = $req->mileage;
            $vehicle->color = $req->color;
            $vehicle->fuel_type = $req->fuel_type;
            $vehicle->vehicle_no = $req->vehicle_no;
            $vehicle->images = json_encode($images);
            $vehicle->owner_id = session('logined')->id;
            $vehicle->save();
            return redirect()->back()->withSuccess('Vehicles Added Successfully');
        }else{
            return view('admin.vehicles');
        }
    }

    public function updateVehicles(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                'vehicle_name'=>'required',
                'brand'=>'required',
                'model'=>'required',
                'year'=>'required',
                'origin'=>'required',
                'condition'=>'required',
                'odometer'=>'required',
                'mileage'=>'required',
                'color'=>'required',
                'fuel_type'=>'required',
                'vehicle_no'=>'required',
            ]);
            $images=[];
            if($req->hasfile('images')){
                foreach($req->images as $image){
                    $images=$image->store('vehicles','public');
                }
            }
            $vehicle = Vehicle::find($req->id);
            $vehicle->vehicle_name = $req->vehicle_name;
            $vehicle->brand = $req->brand;
            $vehicle->model = $req->model;
            $vehicle->year = $req->year;
            $vehicle->origin = $req->origin;
            $vehicle->condition = $req->condition;
            $vehicle->odometer = $req->odometer;
            $vehicle->mileage = $req->mileage;
            $vehicle->color = $req->color;
            $vehicle->fuel_type = $req->fuel_type;
            $vehicle->vehicle_no = $req->vehicle_no;
            $vehicle->images = $images ? json_encode($images) : $vehicle->images;
            $vehicle->save();
            return redirect()->route('get-vehicles')->withSuccess('Vehicles Added Successfully');
        }else{
            $vehicle = Vehicle::find($req->id);
            return view('admin.vehicles-update',['vehicle'=>$vehicle]);
        }
    }
}
