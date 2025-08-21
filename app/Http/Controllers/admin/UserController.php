<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Log;
use Throwable;


class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();   
        return view('admin.users.index', compact('users'));
    }
    public function create()
    {
        return view('admin.users.create');
    }
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'age' => 'required|numeric',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ]);

            if ($validator->fails()) {
                flash()->warning('Please check your form and try again.');
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            }

            User::create($request->all());

            try {
                Mail::to($request->email)->send(new WelcomeEmail([
                    'name' => $request->name,
                ]));
            } catch (Throwable $th) {
                Log::debug('Error while sending email.');
            }

            flash()->success('Operation completed successfully.');
            return redirect()->route('admin.users.index');
        } catch (Throwable $th) {
            flash()->error('Operation failed.');
            return redirect()->route('admin.users.index');
        }
    }
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'age' => 'required|numeric',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
        ]);

        if ($validator->fails()) {
            session()->flash('warning', 'Please fill all fields correctly');

            return redirect()->back()
                ->withInput($request->input())
                ->withErrors($validator->errors());
        }

        $user->update($request->all());
        flash()->success('User updated successfully');
        return redirect()->route('admin.users.index');
    }
    public function destroy(User $user)
    {
        $user->delete();
        flash()->success('User deleted successfully');  
        return redirect()->route('admin.users.index');
    }
    
}



