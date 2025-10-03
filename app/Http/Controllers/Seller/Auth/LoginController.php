<?php

namespace App\Http\Controllers\Seller\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        try {
            if ($request->isMethod('post')) {
                $request->validate([
                    'email' => 'required|string|email|max:255',
                    'password' => 'required|string',
                ]);

                $seller = Seller::where('email', $request->email)->first();

                if ($seller) {
                    if ($seller->status === 'disapproved') {
                        return redirect()->route('seller.login')
                            ->with('alert', Helper::customMessage('danger', 'Error', 'Your account has been disabled. Please contact the administrator.'));
                    }

                    if (Auth::guard('seller')->attempt($request->only('email', 'password'))) {

                        return redirect()->route('seller.dashboard')
                            ->with('alert', Helper::customMessage('success', 'Success!', 'You have logged in successfully.'));
                    }

                    return redirect()->route('seller.login')
                        ->with('alert', Helper::customMessage('danger', 'Error', 'Invalid email or password.'));
                }

                return redirect()->route('seller.login')
                    ->with('alert', Helper::customMessage('danger', 'Error', 'Invalid email or password.'));
            }

            return view('seller.auth.login');
        } catch (\Exception $ex) {
            return redirect()->route('seller.login')
                ->with('alert', Helper::messageErrorException($ex));
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('seller.login');
    }
}
