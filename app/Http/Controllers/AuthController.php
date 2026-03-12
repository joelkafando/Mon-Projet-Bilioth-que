<?php
namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\Registered;
use Illuminate\View\View;

class AuthController extends Controller
{
    private function getCurrentMember(): Member
    {
        $user = Auth::guard('member')->user() ?? Auth::user();
        if (!$user) abort(401, 'Non authentifié.');
        if ($user instanceof Member) return $user;
        return Member::where('email', $user->email)->firstOrFail();
    }

    public function showLoginForm()
    {
        if (Auth::guard('member')->check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('member')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            /** @var \App\Models\Member $member */
            $member = Auth::guard('member')->user();

            if ($member->isSuspended()) {
                Auth::guard('member')->logout();
                return back()->withErrors([
                    'email' => 'Votre compte est suspendu. Contactez l\'administrateur.',
                ]);
            }

            if ($member->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

   public function register(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name'     => [
            'required',
            'string',
            'max:100',
            'regex:/^[a-zA-Z\s\-À-ÿ]+$/', // Lettres, espaces, tirets, accents
        ],
        'email'    => [
            'required',
            'email',
            'unique:members,email',
            'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', // Format email strict
        ],
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
        ],
        'phone'    => [
    'nullable',
    'string',
    'max:20',
    'regex:/^(\+226)?[0-9\s]+$/', // Accepte +226 optionnel + chiffres + espaces
],
        'address'  => 'nullable|string|max:500',
    ], [
        // Messages personnalisés en français
        'name.required' => 'Le nom est obligatoire.',
        'name.regex' => 'Le nom ne doit contenir que des lettres et des espaces.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'Veuillez entrer un email valide.',
        'email.unique' => 'Cet email est déjà utilisé.',
        'email.regex' => 'Format d\'email invalide.',
        'password.required' => 'Le mot de passe est obligatoire.',
        'password.min' => 'Le mot de passe doit faire au moins 8 caractères.',
        'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        'password.regex' => 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial.',
        'phone.regex' => 'Le numéro de téléphone n\'est pas valide.',
    ]);

    // Nettoyer le numéro de téléphone (optionnel)
    if ($request->filled('phone')) {
        $validated['phone'] = $this->formatPhoneNumber($validated['phone']);
    }

    $member = Member::create([
        'name'       => $validated['name'],
        'email'      => $validated['email'],
        'password'   => Hash::make($validated['password']),
        'phone'      => $validated['phone'] ?? null,
        'address'    => $validated['address'] ?? null,
        'role'       => 'member',
        'status'     => 'active',
        'late_count' => 0,
    ]);

    event(new Registered($member));
    Auth::guard('member')->login($member);

    return redirect()->route('dashboard')
        ->with('success', 'Inscription réussie ! Bienvenue parmi nous.');
}

/**
 * Formater le numéro de téléphone
 */
private function formatPhoneNumber($phone)
{
    // Enlever tous les caractères non numériques
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Si c'est un numéro burkinabè (8 chiffres), ajouter +226
    if (strlen($phone) === 8) {
        $phone = '+226' . $phone;
    }
    
    return $phone;
}
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }

    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker('members')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Lien de réinitialisation envoyé !')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(string $token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::broker('members')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Member $member, string $password) {
                $member->forceFill(['password' => Hash::make($password)])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Mot de passe réinitialisé !')
            : back()->withErrors(['email' => __($status)]);
    }

    public function verifyEmail(Request $request)
    {
        $member = $this->getCurrentMember();
        $member->markEmailAsVerified();

        return redirect()->route('dashboard')
            ->with('success', 'Email vérifié avec succès.');
    }

    public function resendVerificationEmail(Request $request): RedirectResponse
    {
        $member = $this->getCurrentMember();

        if ($member->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $member->sendEmailVerificationNotification();

        return back()->with('success', 'Lien de vérification renvoyé.');
    }

public function profile()
{
        // Afficher toutes les erreurs PHP
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    try {
        $member = $this->getCurrentMember();
        
        // TEST 1: Vérifier que le membre existe
        if (!$member) {
            dd('Erreur: Membre non trouvé');
        }
        
        // TEST 2: Vérifier que les relations existent
        $activeLoans = $member->activeLoans()->with('book')->get();
        $reservations = $member->activeReservations()->with('book')->get();
        $favorites = $member->favorites()->with('book')->latest()->take(5)->get();
        $digitalLoans = $member->activeDigitalLoans()->with('book')->get();
        
        // TEST 3: Afficher les données pour vérification
        // dd($activeLoans, $reservations, $favorites, $digitalLoans);
        
        return view('auth.profile', compact(
            'member', 'activeLoans', 'reservations', 'favorites', 'digitalLoans'
        ));
        
    } catch (\Exception $e) {
        dd('ERREUR: ' . $e->getMessage() . ' dans ' . $e->getFile() . ' ligne ' . $e->getLine());
    }
}

 /**
 * Afficher le formulaire d'édition du profil
 */
public function editProfile()
{
    $member = $this->getCurrentMember();
    return view('auth.profile-edit', compact('member'));
}

    public function updateProfile(Request $request): RedirectResponse
    {
        $member = $this->getCurrentMember();

        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $member->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $member = $this->getCurrentMember();

        $request->validate([
            'current_password' => [
                'required',
                function ($attribute, $value, $fail) use ($member) {
                    if (!Hash::check($value, $member->password)) {
                        $fail('Le mot de passe actuel est incorrect.');
                    }
                },
            ],
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $member->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Mot de passe changé avec succès.');
    }

    /**
 * Dashboard - Redirige vers le bon dashboard selon le rôle
 * 
 * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
 */
   public function dashboard()
   {
    $member = $this->getCurrentMember();
    
    if ($member->isAdmin()) {
        return app(MemberController::class)->adminDashboard();
    }
    
    return app(MemberController::class)->dashboard();
   }
   public function showChangePasswordForm()
{
    $member = $this->getCurrentMember();
    return view('auth.change-password', compact('member'));
}
}