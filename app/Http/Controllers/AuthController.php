<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\UserLogin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        if(!empty(Auth::check()))
        {
            return redirect('dashboard');
        }

        // dd(Hash::make('golden123'));
         
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = !empty($request->remember) ? true : false;

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember))
        {
            $notification = array(
                'message' => 'Successfully login',
                'alert-type' => 'success'
            );

           return redirect('dashboard')->with($notification);
        }
        else{
            $notification = array(
                'message' => 'Invalid Email or Password',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }

    public function logout()
    {
        Auth::logout();

        $notification = array(
            'message' => 'You have Successfully Logout of the system',
            'alert-type' => 'info'
        );

        return redirect(url(''))->with($notification);


    }
}
