<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    private function isApiRequest(): bool
    {
        $host = request()->getHost();

        return request()->expectsJson()
            || str_contains($host, 'api.')
            || request()->is('api/*'); // covers api routes without subdomain
    }

    public function register(Request $request, UserRepository $userRepo)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|unique:users|max:255',
            'password'  => 'required|confirmed|min:6'
        ]);
        if ($validator->fails()) {
            if ($this->isApiRequest()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }
        $user = $userRepo->create($request->all());
        if ($this->isApiRequest()) {
            return response()->json([
                'success' => true,
                'user' => $user,
            ]);
        }
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ]);
        }

        $user = Auth::user();

        // For API — issue a Passport token
        if ($this->isApiRequest()) {
            $token = $user->createToken('api-token')->accessToken;
            return response()->json([
                'success' => true,
                'user' => $user,
                'token' => $token,
            ]);
        }

        // For web — redirect to dashboard
        return redirect()->route('dashboard');
    }
    public function logout()
    {
        if ($this->isApiRequest()) {
            return response()->json([
                'success'   => false,
                'error'     => $e->getMessage()
            ]);
        }
        return redirect()->route('login');
    }
}
