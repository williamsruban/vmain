<?php

namespace App\Http\Controllers;

use App\Mail\AccountVerifyMail;
use App\Mail\PasswordResetMail;
use App\Models\PasswordReset;
use App\Models\User;
use App\Models\UserLink;
use App\Models\UserMailingPrefrence;
use App\Models\UserRegistrationInfo;
use App\Models\UserVerify;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Session;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    
function index()
{
        return view('admin.auth.login');
}

function login(Request $request)
{
     
     $data =  User::where('email',$request->email)->where('role_type','ADMIN')->where('status','ACTIVE')->first();
    if($data){
        if(Hash::check($request->password , $data->password  )){
              
            session()->put($data->role_type,$data);
            return redirect('admin/homepage/edit');
        
     }else{
        session()->put('error','Password Error');
        return redirect()->back();
     }
    }else{
        session()->put('error','Login Failed');
        return redirect()->back();
    }    
}

function logout()
{
    if(session()->has('ADMIN')){
        session()->forget('ADMIN');
        session()->put('success','Logged out Successfully');
        return redirect('admin/login');
    }
    
}
 
function verifyUser($code){
   
    $data =  UserVerify::where('code', $code)->where('status', 1)->first();
       
    if ($data) {
        $email = $data->user_email;
        User::where('email',$email)->update(array('status' => 'ACTIVE'));    
        UserVerify::where('code', $code)->update(array('status' => 0));

        //Activate all Mailing Prefrences
         $user_data =  User::where('email',$email)->where('status' , 'ACTIVE')->first();  

         $rec = new UserMailingPrefrence();
         $rec->user_id = $user_data->id;
         $rec->save();


        session()->put('success', 'Verification Success.. Please Login to your account');
        return redirect('admin/login');
    } else {
        session()->put('error', 'Contact Support to resend verification email');
        return redirect('admin/login');
    }
}   

function verifyEmail(Request $request)
{
    $userdata = User::where(['email' => $request->email])->first();

    if ($userdata) {
        $code = sha1(uniqid());
        $rec = new PasswordReset();
        $rec->email = $request->email;
        $rec->token = $code;
        $rec->reset_status = 1;
        $rec->save();

        $details = [
            'token' =>  $code,
        ];
        Mail::to($request->email)->send(new PasswordResetMail($details));
        session()->put('success', 'Reset Code Sent on Email');
    } else {
        session()->put('error', 'Email Not Found');
    }
    return redirect()->back();
}

function verifyResetToken($code)
{
    $data =  PasswordReset::where('token', $code)->where('reset_status', 1)->first();
    if ($data) {
        return view('auth.password-reset', ['data' => $data]);
    } else {
        session()->put('info', 'Invalid Code ..Reset Again');
        return view('auth.forgot-password');
    }
}


function updatePassword(Request $request)
{
    $pass = Hash::make($request->password);

    User::where('email', $request->email)->update(array('password' => $pass, 'updated_at' => Carbon::now(),));
    PasswordReset::where('email', $request->email)->where('reset_status', 1)->update(array('reset_status' => 0));
    session()->put('success', 'Reset Sucessful');
    return redirect('client/user-login');
}



 

}