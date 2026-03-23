<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ForgotPasswordController extends Controller
{

    public function showForgetPasswordForm()
    {
        return view('admin.password.email');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function submitForgetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
        ], [
            'email.exists' => 'Email address is not found in our records!'
        ]);

        $pass = DB::table('password_resets')->where('email', $request->email)->first();

        if (!isset($pass)) {
            $token = \Str::random(64);
            DB::table('password_resets')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now()
            ]);
        } else {
            $token = $pass->token;
        }

        $arrayEmailsTo = [];
        $arrayEmailsCc = [];
        $arrayEmailsBcc = [];
        $arrayEmailsTo['to'][]['email'] = $request->email;
        $thirdArray = array_merge($arrayEmailsTo, $arrayEmailsCc, $arrayEmailsBcc);

        $url =  url(route('reset.password.get', [
            'token' => $token,
            'email' => $request->email,
        ], false));

        $html = view('admin.password.reset_email', compact('url'))->render();
        $apiKey = env("SENDGRID_API_KEY");
        $url = 'https://api.sendgrid.com/v3/mail/send';
        $plainMessage = strip_tags($html);
        $dataMail = array(
            "personalizations" => array(
                $thirdArray,
            ),
            'from' => array(
                'email' => 'webforms@veuz.sa',
                'name' => 'Password Reset Form',
            ),
            'subject' => 'Password Reset Form',
            'content' => array(
                array(
                    'type' => 'text/plain',
                    'value' => $plainMessage
                ),
                array(
                    'type' => 'text/html',
                    'value' => $html
                )
            )
        );
        $payload = json_encode($dataMail);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ));
        $response = curl_exec($ch);
        curl_close($ch);
        return back()->with('message', 'We have e-mailed your password reset link!');
    }
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function showResetPasswordForm(Request $request, $token)
    {
        return view('admin.password.forgotpasswordform', ['token' => $token, 'email' => $request['email']]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function submitResetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => (!isset($request->id) && empty($request->id)) ? ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()->symbols()->uncompromised()] : '',
        ]);

        $updatePassword = DB::table('password_resets')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ])
            ->first();

        if (!$updatePassword) {
            return back()->withInput()->with('error', 'Invalid token!');
        }

        User::where('email', $request->email)->where("is_admin", 1)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        return redirect('/')->with('message', 'Your password has been changed!');
    }
}
