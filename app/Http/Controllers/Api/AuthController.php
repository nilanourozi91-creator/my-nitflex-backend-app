<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
     public function register(Request $request)
    {
       try {
         $validated = $request->validate([
            'name' => 'required', 'string', 'max:255',
            'email' =>'required','email','max:255','unique:users,email',
            'password' => 'required','string','min:8','confirmed',
            'phoneNumber' => 'required','number','min:10','confirmed',
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phoneNumber' => $validated['phoneNumber'],
            'password' => Hash::make($validated['password']),
        ]);
         if ($user && hash::check($request->password,$user->password)) {
             $token =$user->createToken('auth_token')->plainTextToken;
    
        return response()->json([
             'success' => true,
            'data' => $token,
        ]);
         }
         else {
             return response()->json([
            // 'massege'=>$error,
             'success' => false,
            'massege' => 'someting went wrong',
        ]);
         }
       } catch (Exception $error) {
         return response()->json([
            'massege'=>$error,
            //  'success' => false,
            // 'massege' => 'someting went wrong',
        ]);
       }
    }
    // login section
        public function login(Request $request)
    {
       try {
         $validated = $request->validate([
            'email' => 'required', 'email',
            'password' => 'required', 'string','min:8',
        ],[
            'email.required'=>'the email is required',
            'email.email'=>'the email should have @ and .com',
            'password.required'=>'the password is required',
            'password.min'=>'the password should be at least of 8',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
        $token = $user->createToken('freshstock')->plainTextToken;
        return response()->json([
            'success' => true,
            'data' => $token,
        ]);
       } catch (Exception $error) {
         return response()->json([
            // 'massege'=>$error->getMessage(),
            'success' => false,
            'data' => 'someting went wrong',
         ]);
       }
    }
    // logout section
        public function logout(Request $request)
    {
       try {
        if ($request->user()&& $request->user()->currentAccessToken()) {
            $request->user()->token()->delete();
        }
        $founduser= $request->user();
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.'.$founduser,
        ]);
       } catch (Exception $error) {
          return response()->json([
            'massege'=>$error->getMessage(),
          ]);
       }
    }

    public function show( string $token){
        $user=User::where('remember_token',$token)->first();
        return response()->json([
            'data'=>$user
        ]);
    }
}
