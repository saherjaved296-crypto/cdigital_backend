<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\GlobalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use Carbon\Carbon;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return response()->json(['login successfully'],200);

    }

    public function getUser(Request $request){
        // $user = $request->user()->with('company');
        $user = $request->user();
        $roles = $user->getRoleNames();
        $permissions = $user->getAllPermissions();

        $globalSetting=GlobalSetting::first();
        $currentDate = now();
        $dateBeforeAccountingDays = $currentDate->copy()->subDays($globalSetting->accounting_days);

        if($user && $user->company_id){
            $globalSetting = GlobalSetting::where('company_id', $user->company_id)->first();
            $dateBeforeAccountingDays = $currentDate->copy()->subDays($globalSetting->accounting_days);
        }


        // Transform permissions into abilityRules
        if($user->hasRole('Super Admin') || $user->hasRole('Admin') || $user->hasRole('Company Admin')){
            $abilityRules = [
                [
                    'action' => 'manage',
                    'subject' => 'all',
                ],

            ];
        }else{
            $abilityRules = collect($permissions)->map(function ($permission) {
                $parts = explode('-', $permission->name, 2);
                return [
                    'action' => $parts[0] ?? '',
                    'subject' => ucfirst($parts[1] ?? ''),
                ];
            })->toArray();
        }
        $user->globalSetting = $globalSetting;
        $user->dateBeforeAccountingDays = $dateBeforeAccountingDays;

        // $abilityRules = [
        //     [
        //         'action' => 'manage',
        //         'subject' => 'all',
        //     ],

        // ];


        return response()->json([
            'user' => $user,
            'roles' => $roles,
            'companyData'=>$user->company,
            'abilityRules' => $abilityRules,
        ], 200);


    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = User::where('email',$request->email)->first();
            if (! $token = Auth::attempt($credentials, ['exp' => Carbon::now()->addDays(365)->timestamp])) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            $roles = $user->getRoleNames();
            $permissions = $user->getAllPermissions();

            $token = $user->createToken('cdigital_accounts')->plainTextToken;
            return response()->json([
                'token'=>$token,
                'user'=>$user,
                'roles'=>$roles,
                'permissionss'=>$permissions,
            ],200);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        // Auth::guard('web')->logout();

        // $request->session()->invalidate();

        // $request->session()->regenerateToken();

        // return redirect('/');

        // Vue
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
