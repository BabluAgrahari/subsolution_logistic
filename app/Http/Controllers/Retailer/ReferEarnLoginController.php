<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ReferEarnLoginController extends Controller
{

    public function login($id)
    {
        try {

            $checkExist = User::where('retailer_id', $id)->first();
            if (!empty($checkExist)) {
                $credentials = ['email' => $checkExist->email, 'password' => 'Staf@123f'];
                Auth::logout();
                if (Auth::attempt($credentials)) {
                    return redirect()->intended('staff/dashboard')
                        ->withSuccess('Signed in');
                }
            }

            $user = User::with('Outlet')->find($id);

            $save = new User();
            $save->role             = 'staff';
            $save->retailer_id      = $id;
            $save->name             = $user->full_name;
            $save->email            = 'staff_' . $user->email;
            $save->phone            = $user->mobile_number;
            $save->address          = $user->Outlet->outlet_address ?? '';
            $save->city             = $user->Outlet->city ?? '';
            $save->pincode          = $user->Outlet->pincode ?? '';
            $save->state            = $user->Outlet->state;
            $save->country          = $user->Outlet->country;
            $save->password         = Hash::make('Staf@123f');
            $save->status           = 1;

            if ($save->save()) {
                $credentials = ['email' => $save->email, 'password' => 'Staf@123f'];
                Auth::logout();
                if (Auth::attempt($credentials)) {
                    return redirect()->intended('staff/dashboard')
                        ->withSuccess('Signed in');
                }
            }
        } catch (Exception $e) {
            return redirect('500');
        }
    }

    public function retailerLogin($id)
    {
        try {
            $checkExist = User::find($id);
            if (!empty($checkExist)) {
                Auth::logout();
                if (Auth::loginUsingId($id)) {
                    return redirect()->intended('retailer/dashboard')
                        ->withSuccess('Signed in');
                }
            }
        } catch (Exception $e) {
            return redirect('500');
        }
    }
    public function store(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:6|max:16',
            ]);

            $remember_me = $request->has('remember_me') ? true : false;
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                return redirect()->intended('retailer/dashboard')
                    ->withSuccess('Signed in');
            }
            return redirect()->back()->with('success', 'Invalid credentials!');
        } catch (Exception $e) {
            return redirect('500');
        }
    }


    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
