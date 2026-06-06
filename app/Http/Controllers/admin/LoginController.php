<?php

namespace App\Http\Controllers\admin;

use App\Models\User; 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //This method show admin login page
    public function index(){
        return view('admin.login');
    }
    
    //This method will authenticate admin user
    public function authenticate(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if($validator->passes()){
             if(Auth::guard('admin')->attempt(['email'=> $request->email,'password'=>$request->password])){
                if(Auth::guard('admin')->user()->role != "admin"){
                    Auth::guard('admin')->logout();
                     return redirect()->route('admin.login')->with('error','You are not authorized to access this page');
                } 
                return redirect()->route('admin.dashboard');
             }
             else{
                return redirect()->route('admin.login')->with('error','Either email or password is incorrect.');
             }
        } 
        else{
            return redirect()->route('admin.login')->withInput()->withErrors($validator);
        }
    }

   // logout admin
    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
   

   //new password for admin
    public function newpasswordcreate($email){
          return view('admin.newpasswordcreate', compact('email'));
    }

    public function newpasswordprocess(Request $request){
        $validator = Validator::make($request->all(), [
           'email' => 'required|email',
           'password' => 'required|confirmed|min:5',
        ]);

        if ($validator->fails()) {
           return redirect()->back()->withErrors($validator)->withInput();
        }

         $user = User::where('email', $request->email)
                ->where('role', 'admin')
                ->first();

        if ($user) {
           $user->password = Hash::make($request->password);
           $user->save();
           return redirect()->route('admin.login')->with('success', 'You have successfully changed your password.');
        } 
        else {
           return redirect()->back()->with('error', 'User not found.');
        }
    }
   

    //forgot password for admin
    public function forgotadminpassword(){
         return view('admin.forgot_password');
    }

    public function forgotprocess(Request $request){
    $validator = Validator::make($request->all(),[
        'email'=>'required|email'
    ]); 

    if ($validator->fails()) {
        if(Auth::guard('admin')->attempt(['email'=> $request->email,'password'=>$request->password])){
        return redirect()->route('admin.forgotadminpassword')
                         ->withErrors($validator)
                         ->withInput();
        }
    }
    $user = User::where('email', $request->email)
                ->where('role', 'admin')
                ->first();

    if ($user) {
        return redirect()->route('admin.newpasswordcreate', ['email' => $request->email])
                         ->with('success', 'Email exists. Proceed to reset password.');
    } else {
        return redirect()->route('admin.forgotadminpassword')
                         ->with('error','Email is incorrect.');
    }
}

}

