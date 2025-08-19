<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SendPhoneVerification;
use Illuminate\Http\Request;

class PhoneVerificationController extends Controller
{
    public function sendVerificationForm()
    {
        return view('send-verification');
    }
    public function sendVerification(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|unique:users,phone',
        ]);

        $code = rand(100000, 999999);

        session([
            'phone_verification_code' => $code,
            'phone_number' => $request->phone,
        ]);

        $user = new User();
        $user->phone = $request->phone;
        $user->notify(new SendPhoneVerification($code));

        // return response()->json(['message' => 'Verification code sent']);
        return redirect()->route('verify-code');
    }

    public function VerifyCodeForm()
    {
        return view('verify-code', ['token' => csrf_token()]);
    }
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $storedCode = session('phone_verification_code');
        $storedPhone = session('phone_number');

        if (!$storedCode || !$storedPhone) {
            return response()->json(['message' => 'Session expired or invalid.'], 400);
        }

        if ($request->code == $storedCode) {
            session()->forget(['phone_verification_code', 'phone_number']);
            return response()->json(['message' => 'Phone number verified successfully.']);
            
        }

        return response()->json(['message' => 'Invalid verification code.'], 400);
    }
}
