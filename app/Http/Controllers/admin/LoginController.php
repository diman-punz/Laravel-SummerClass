<?php

namespace App\Http\Controllers\Admin;

use Throwable;
use App\Models\User;
Use Carbon\Carbon;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\Validator;
Use App\Http\Controllers\Controller;
Use Illuminate\Support\Facades\Auth;
Use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    public function index(){
        if (Auth::check()) {
            return redirect()->route('admin.dashboard.index');
        }
        return view('admin.login.index');
    }
    
    public function check(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|min:6',
            ]);

            if ($validator->fails()) {
                flash()->warning('Please check your form and try again.');
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            } 
            if (auth()->attempt(['email' => $request->email, 'password' => $request->password])) {
                flash()->success('Login successful!');
                return redirect()->route('admin.dashboard.index');
            } else {
                flash()->error('Invalid credentials, please try again.');
                return redirect()->back()->withInput($request->input());
            }
    }catch (throwable $e) {
            flash()->error('An error occurred while processing your request. Please try again later.');
            return redirect()->back()->withInput($request->input());
        }
    }
    public function verification($token)
    {
        $tokenExists = User::where('email_verification_token', $token)->first();

        if ($tokenExists) {
            $tokenExists->update([
            'email_verified_at' => Carbon::now(),
            'verification_token' => null,
        ]);
            flash()->success('Email verified successfully!');
        }else {
            flash()->error('Invalid verification token.');
        }
        return redirect()->route('admin.login.index');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        flash()->success('You have been logged out successfully.');
        return redirect()->route('admin.login.index');
    }
}




