<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\UserWelcomeMail;
use App\Models\User;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(){
        $users = User::with('detail')->get();
        return view('admin.users.index', compact('users'));
    }
    public function create(){
        return view('admin.users.create');
    }
    public function edit($id){
        $user = User::with('detail')->findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'status'      => 'required|in:1,0',
            'phone'       => 'required|unique:user_details,phone',
            'employee_id' => 'sometimes|unique:user_details,employee_id',
        ]);

        DB::beginTransaction();
        $password = Str::random(10);
        $employeeId = IdGenerator::generate([
            'table' => 'user_details',
            'field' => 'employee_id',
            'length' => 10,
            'prefix' => 'MBD'
        ]);
        
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($password),
                'status' => $request->status, // status যোগ করুন
            ]);

            $user->detail()->create([
                'phone' => $request->phone,
                'employee_id' => $employeeId,
            ]);

            // Send welcome email
            Mail::to($user->email)->send(new UserWelcomeMail($user, $password, $employeeId));
            DB::commit();
            
            return response()->json([
                'message' => 'User created successfully',
                'user' => $user->load('detail')
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User creation failed: ' . $e->getMessage());
            return response()->json([
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 422);
        }
    }

    public function update(Request $request, $id)
    {
        // validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'status' => 'required|in:1,0',
        ]);

        $user = User::findOrFail($id);

        // update
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
            'status' => $request->status,
        ]);

        // return JSON response (AJAX)
        return response()->json([
            'status' => 'success',
            'message' => 'User updated successfully'
        ]);
    }
}
