<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class usercontroller extends Controller
{
    //
    public function store(Request $request) {
        $validator = Validator::make($request->all(),[
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|min:11|max:15|unique:users,phone|regex:/^0[789][01]\d{8}$/',
            'password' => 'required|string|max:8|same:confirmPassword',
            'dob' => 'required|date',
            'gender' => 'nullable|in:male,female,others',
            'address' => 'nullable|string',
            'bvn' => 'nullable|numeric|max:10|min:10',
            'nin' => 'nullable|numeric|max:16|min:16',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:3072',
        ]);

        if($validator->fails()) {
            return response()->json([
                'errors'=> $validator->errors(),
                'message' => 'Registration Failed',
            ], 400);
        }
        try {
            $otp =rand(100000, 999999);
            $user = new User;
            $user->firstname = $request->input('firstname');
            $user->middlename = $request->input('middlename');
            $user->lastname = $request->input('lastname');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            $user->otp = $otp;
            $user->password = $request->input('password');
            $user->dob = $request->input('dob');
            if(empty($request->input('gender'))) {
                $user->gender = 'male';
            } else {
                $user->gender = $request->input('gender');
            }
            $user->address = $request->input('address');
            $user->bvn = $request->input('bvn');
            $user->nin = $request->input('nin');
            if($request->hasfile('profile_picture')) {
                $user->profile_picture = $request->file('profile_picture')->store('users_pictures', 'public');
            }
            Mail::send('emails.email-verification',[
                'firstname' => $user->firstname,
                'otp' => $otp,
                'link' =>env('FRONTEND_URL') . '/api/user/verify',
            ], function ($message) use ($user){
                $message->to($user->email)->subject('Email Verification');
            });
            $user->save();
    
            return response()->json([
                'user' => $user,
                'message' => 'Registration Successful with OTP sent to your email address',
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'error'=> $error->getMessage(),
                'message' => 'Registration Failed',
            ],501);
        }
    }

    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'=> 'required|email',
            'otp'=> 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Verification Failed',
            ], 401);
        }

        try {
            $user = User::where('email', $request->input('email'))->first();
            if($user == null) { 
                return response()->json([
                    'errors' => 'user does not exist',
                    'message' => 'Verification Failed',
                ], 401);
            }

            if($user->otp != $request->input('otp')) {
                return response()->json([
                    'errors' => 'Invalid OTP',
                    'message' => 'Verification failed',
                ], 401);
            }

            User::where('email', $request->input('email'))->update([
                'email_verified_at' => now(),
                'otp' => null,
            ]);
            // $user->update([
            //     'email_verified_at' => now(),
            //     'otp' => null,
            // ]); 

            // $user->email_verified_at = now();
            // $user->otp = null;
            $user->save();

            return response()->json([
                'user' => $user,
                'message' => 'Verification Successful',
            ], 200);

        } catch (\Exception $error) {
            return response()->json([
                'error' => $error->getMessage(),
                'message' => 'Verification Failed',
            ], 501);
        }
    }

    public function show() {
        $users = User::all();
        return response()->json([
            'users' => $users,
        ],200);
    }

    public function login(Request $request) {
        $validator = Validator::make($request->all(),[
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors(),
                'message' => 'Login Failed',
            ], 401);
        }

        try{
            $user = User::where('email', $request->input('email'))->first();
            if(!$user) {
                return response()->json([
                    'errors' => 'Invalid Credentials',
                    'message' => 'Login Failed',
                ], 401);
            }

            if($user && Hash::check($request->input('password'),$user->password)) {
                $token = $user->createToken('premium')->plainTextToken;
                return response()->json([
                    'user' => $user,
                    'token' => $token,
                    'message' => 'Login Successful',
                ], 200);
            }

            return response()->json([
                    'errors' => 'Invalid Credentials',
                    'message' => 'Login Failed',
            ], 401);

        } catch (\Exception $error) {
            return response()->json([
                'error' => $error->getMessage(),
                'message' => 'Login Failed',
            ], 501);
        }
    }
}
