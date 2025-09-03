<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Models\Otp;
use Carbon\Carbon;

class OtpController extends Controller
{
    // Step 1: Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $otp = rand(100000, 999999);

        // Save OTP with expiry (5 minutes)
        Otp::updateOrCreate(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
            ]
        );

        // Send email
        Mail::to($request->email)->send(new OtpMail($otp));

        return back()
        ->with('success', 'OTP sent to ' . $request->email)
        ->with('otp_sent', true);
    }

    // Step 2: Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $record = Otp::where('email', $request->email)
                     ->where('otp', $request->otp)
                     ->first();

        if (!$record) {
            return back()->with('error', 'Invalid OTP');
        }
        if (now()->greaterThan($record->expires_at)) {
        return back()->with('error', 'OTP has expired');
    }

    // ✅ OTP is valid → log in user using session
    session(['user_email' => $request->email]);

    return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
        if (Carbon::now()->greaterThan($record->expires_at)) {
            return back()->with('error', 'OTP has expired');
        }

        // ✅ OTP is valid: log user in (demo purpose, you can integrate with Auth)
        return back()->with('success', 'You are logged in successfully!');
    }
}
