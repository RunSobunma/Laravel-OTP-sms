<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Notifications\SendPhoneVerification;
use Illuminate\Http\Request;

abstract class Controller
{

public function sendVerification(Request $request)
{
    $request->validate([
        'phone' => 'required|numeric|unique:users,phone',
    ]);

    // Generate random 6-digit code
    $code = rand(100000, 999999);

    // Store in session or DB
    session(['phone_verification_code' => $code, 'phone_number' => $request->phone]);

    // Fake user instance just for notification
    $user = new User();
    $user->phone = $request->phone;
    $user->notify(new SendPhoneVerification($code));

    return response()->json(['message' => 'Verification code sent']);
}



public function verifyCode(Request $request)
{
    // ✅ Validate code
    $request->validate([
        'code' => 'required|numeric',
    ]);

    // ✅ Retrieve code from session
    $storedCode = session('phone_verification_code');
    $storedPhone = session('phone_number');

    if (!$storedCode || !$storedPhone) {
        return response()->json(['message' => 'Session expired or invalid.'], 400);
    }

    // ✅ Compare codes
    if ($request->code == $storedCode) {
        // 🎉 Success: code is correct
        // You can now store $storedPhone in the database if needed

        // (Optional) Create or update user record
        // $user = User::create(['phone' => $storedPhone]);

        // Clear session
        session()->forget(['phone_verification_code', 'phone_number']);

        return response()->json(['message' => 'Phone number verified successfully.']);
    }

    // ❌ Failed
    return response()->json(['message' => 'Invalid verification code.'], 400);
}


}
