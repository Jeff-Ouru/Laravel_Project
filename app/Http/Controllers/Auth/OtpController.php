<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OtpController extends Controller
{
    // After login, generate OTP
    public function sendOtp()
    {
        $user = Auth::user();

        $otp = rand(100000, 999999);

        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        $user->notify(new \App\Notifications\SendOtpNotification($otp));

        return redirect()->route('otp.form')
            ->with('success', 'OTP sent to your email');
    }

    // Show OTP form
    public function showOtpForm()
    {
        return view('auth.verify-otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric'
        ]);

        $user = Auth::user();

        if (
            $user->otp === $request->otp &&
            Carbon::now()->lt($user->otp_expires_at)
        ) {
            $user->otp = null;
            $user->otp_expires_at = null;
            $user->is_verified = true;
            $user->save();

            return redirect('/dashboard')->with('success', 'Verification successful');
        }

        return back()->with('error', 'Invalid or expired OTP');
    }
}
