<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Validation\LoginRequest as ValidationLoginRequest;
use Exception;
use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

// use Tymon\JWTAuth\JWTAuth;

class LoginController extends Controller
{

    public function store(ValidationLoginRequest $request)

    {
        try {

            $credentials = $request->only('email', 'password');

            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Login credentials are invalid.',
                ], 400);
            }
        } catch (JWTException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Could not create token.',
            ], 500);
        }

        //Token created, return with success response and jwt token
        return $this->createNewToken($token);
    }

    protected function createNewToken($token)
    {
        $user['name'] = auth()->user()->full_name;
        $user['email'] = auth()->user()->email;

        return response()->json([
            'status' => true,
            'access_token' => $token,
            'token_type' => 'bearer',
            // 'expires_in' => auth('api')->factory()->getTTL() * 60,
            // 'user' => $user
        ]);
    }


    public function webLoginFunction(ValidationLoginRequest $request)
    {
        try {
            $token = uniqCode(100);
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {

                if (Auth::user()->role == 'retailer') {
                    $outlet = Outlet::find(Auth::user()->outlet_id);
                    if (empty($outlet->account_status)) {
                        Auth::logout();
                        return response(['status' => false, 'msg' => 'Account is Inactive, Please Contact to support team.']);
                    }
                }

                $user = User::where('_id', Auth::user()->_id)->first();
                $user->web_login_token = $token;
                $user->save();
                return response(['status' => true, 'token' => $token, 'msg' => 'Token Generated']);
            }
            return response(['status' => false, 'msg' => 'Invalid credentials!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
