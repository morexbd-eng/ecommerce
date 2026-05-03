<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class AuthController extends Controller
{
    public function showRegister(){
        return view('admin.auth.register');
    }
    public function showLogin(){
        return view('admin.auth.login');
    }


    public function register(Request $request)
    {   // register new user
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|confirmed',
            'phone' => 'nullable|string|max:15',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $employee_id = IdGenerator::generate([
                'table' => 'user_details',
                'field' => 'employee_id',
                'length' => 10,
                'prefix' => 'EMP'
            ]);

            $user->detail()->create([
                'employee_id' => $employee_id,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'You have registered successfully',
                'employee_id' => $employee_id,
                'success' => true
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {   // login user
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'User logged in successfully',
                'user' => Auth::user(),
                'success' => true
            ], 200);
        } else {
            return response()->json([
                'message' => 'Invalid credentials',
                'success' => false
            ], 401);
        }
    }

    public function logout()
    {   // logout user
        Auth::logout();
        return response()->json([
            'message' => 'User logged out successfully',
            'success' => true
        ], 200);
    }
}
