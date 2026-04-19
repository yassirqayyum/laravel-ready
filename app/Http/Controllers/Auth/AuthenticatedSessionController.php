<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Flasher\Prime\FlasherInterface;

class AuthenticatedSessionController extends Controller
{

    public function create(): View|RedirectResponse
    {

        if ( Auth::guard('web')->check() ) {
            return redirect()->route('backend.dashboard');
        }

        if ( Auth::guard('applicant')->check() ) {
            return redirect()->route('applicant.dashboard');
        }

        return view('auth.login');
    }


    public function store( LoginRequest $request, FlasherInterface $flasher ): RedirectResponse
    {
        try {
            $credentials = $request->only('email', 'password');

            if ( Auth::guard('web')->attempt($credentials) ) {

                $request->session()->regenerate();

                Auth::shouldUse('web');

                $user = Auth::guard('web')->user();

                $flasher->success("Welcome back {$user->name}");

                return redirect()->route('backend.dashboard');
            }


            if ( Auth::guard('applicant')->attempt($credentials) ) {

                $request->session()->regenerate();

                Auth::shouldUse('applicant');

                $applicant = Auth::guard('applicant')->user();

                $flasher->success("Welcome back {$applicant->name}");

                return redirect()->route('applicant.dashboard');
            }

            throw ValidationException::withMessages([
                'email' => 'Invalid email or password'
            ]);

        } catch ( ValidationException $e ) {

            $message = collect($e->errors())->flatten()->first();

            $flasher->error($message);

            return back()
                ->withErrors($e->errors())
                ->onlyInput('email');

        } catch ( \Throwable $e ) {

            $flasher->error('System error. Please try again.');

            return back()->onlyInput('email');
        }
    }

    public function destroy( Request $request ): RedirectResponse
    {

        if ( Auth::guard('web')->check() ) {
            Auth::guard('web')->logout();
        }

        if ( Auth::guard('applicant')->check() ) {
            Auth::guard('applicant')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
