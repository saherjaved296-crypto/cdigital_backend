<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Auth\LoginRequest;

class AuthController extends Controller
{
    public function login(LoginRequest $loginRequest )
    {
        $credentials = $loginRequest->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return ResponseHelper::error('Unauthorized', 401);
        }

        $user = Auth::user(); 
        $data['accessToken'] =  $user->createToken('MyApp')->plainTextToken; 
        $data['user'] = $user;

        return ResponseHelper::success($data, 200, 'Login successfully');

    }
}
