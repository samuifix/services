<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;

/**
 * Affiliate email verification (link from email). No auth required.
 */
class AffiliateVerifyController extends Controller
{
    /**
     * Verify affiliate email via token from link. Redirect to frontend.
     */
    public function verifyEmail(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');
        $frontend = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:3000')), '/');

        if (empty($token) || empty($email)) {
            return redirect($frontend . '/affiliate-program/verify-success?error=invalid');
        }

        $user = User::where('email', $email)
            ->where('email_verify_token', $token)
            ->where('user_type', 0)
            ->first();

        if (!$user) {
            return redirect($frontend . '/affiliate-program/verify-success?error=invalid');
        }

        $user->email_verified = 1;
        $user->email_verify_token = null;
        $user->save();

        $user->ensureReferralCode();

        return redirect($frontend . '/affiliate-program/verify-success?verified=1');
    }
}
