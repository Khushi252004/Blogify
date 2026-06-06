<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //this method will show login page for user
    public function index(){
       return view('login');
    }

    //This method will authenticate user
    public function authenticate(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if($validator->passes()){
             if(Auth::attempt(['email'=> $request->email,'password'=>$request->password])){
                 return redirect()->route('account.dashboard');
             }
             else{
                return redirect()->route('account.login')->with('error','Either email or password is incorrect.');
             }
        } 
        else{
            return redirect()->route('account.login')->withInput()->withErrors($validator);
        }
    }
    
    //this method will show register for user
    public function register(){
       return view('register');
    }

    public function processRegister(Request $request){
        
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed|min:5',
            'password_confirmation'=>'required'
        ]);
        if($validator->passes()){
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->role = 'user';
            $user->save();
            return redirect()->route('account.login')->with('success','you have successfully registered ');

        } 
        else{
            return redirect()->route('account.register')->withInput()->withErrors($validator);
        }
    }

    //logout
    public function logout(){
        Auth::logout();
            return redirect()->route('account.login');
    }

    //new password
     public function newpasswordcreate($email){
          return view('newpasswordcreate', compact('email'));
    }

    public function newpasswordprocess(Request $request){
        $validator = Validator::make($request->all(), [
           'email' => 'required|email',
           'password' => 'required|confirmed|min:5',
        ]);

        if ($validator->fails()) {
           return redirect()->back()->withErrors($validator)->withInput();
        }
         $user = User::where('email', $request->email)->where('role', 'user')->first();
        // $user = User::where('email', $request->email)->first();

        if ($user) {
           $user->password = Hash::make($request->password);
           $user->save();
           return redirect()->route('account.login')->with('success', 'You have successfully changed your password.');
        } 
        else {
           return redirect()->back()->with('error', 'User not found.');
        }
    }
   

    //forgot password
    public function forgotpassword(){
         return view('forgot_password');
    }

    public function forgotprocess(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email'
        ]);
         $user = User::where('email', $request->email)->where('role', 'user')->first();
        // $user = User::where('email', $request->email)->first();
        if($validator->passes()){
           if ($user) {
             // Email found in database
             return redirect()->route('account.newpasswordcreate', ['email' => $request->email])->with('success', 'Email exists. Proceed to reset password.');
           }
           else{
                return redirect()->route('account.forgotpassword')->with('error','Email is incorrect.');
             }
        } 
        else{
            return redirect()->route('account.register')->withInput()->withErrors($validator);
        }
    }
}
