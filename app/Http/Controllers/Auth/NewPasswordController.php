<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        $token = $request->route('token');
        $email = $request->query('email') ?: session()->getOldInput('email');

        $tokenInvalid = false;
        if (! $token || ! $email) {
            $tokenInvalid = true;
        } else {
            $user = User::where('email', $email)->first();
            if (! $user || ! Password::broker()->tokenExists($user, $token)) {
                $tokenInvalid = true;
            }
        }

        return view('auth.reset-password', [
            'request' => $request,
            'email' => $email,
            'token' => $token,
            'tokenInvalid' => $tokenInvalid,
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal :min karakter.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Password::broker()->tokenExists($user, $request->token)) {
            return redirect()
                ->route('password.reset', ['token' => $request->token, 'email' => $request->email])
                ->withInput($request->only('email'))
                ->withErrors(['token' => 'Link reset password tidak valid, sudah kedaluwarsa, atau sudah pernah digunakan. Silakan minta link baru.']);
        }

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password berhasil direset! Silakan masuk menggunakan password baru Anda.');
        }

        return redirect()
            ->route('password.reset', ['token' => $request->token, 'email' => $request->email])
            ->withInput($request->only('email'))
            ->withErrors(['token' => 'Link reset password tidak valid atau sudah kedaluwarsa. Silakan minta link baru.']);
    }
}
