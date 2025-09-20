<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use App\Mail\ResetCodeMail;
use App\Models\User;

class PasswordCodeController extends Controller
{
    /*-----------------------------------------------------
     * 1) /api/password/forgot  -> génère + envoie le code
     *----------------------------------------------------*/
    public function forgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Générer un code à 6 chiffres puis le HACHER
        $code   = random_int(100000, 999999);
        $hashed = Hash::make($code);

        // Un seul code actif par e‑mail
        DB::table('password_reset_codes')
            ->updateOrInsert(
                ['email' => $request->email],
                ['code' => $hashed, 'created_at' => now()]
            );

        // Envoyer le mail en file d’attente
        Mail::to($request->email)->queue(new ResetCodeMail($code));

        return response()->json(['message' => 'Code envoyé.'], 200);
    }

    /*-----------------------------------------------------
     * 2) /api/password/verify  -> vérifie e‑mail + code
     *----------------------------------------------------*/
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|digits:6',
        ]);

        $row = DB::table('password_reset_codes')
                 ->where('email', $request->email)
                 ->first();

        $expired = $row
            ? Carbon::parse($row->created_at)->addMinutes(15)->isPast()
            : true;

        if (! $row || $expired || ! Hash::check($request->code, $row->code)) {
            return response()->json(['message' => 'Code invalide ou expiré.'], 422);
        }

        // On marque l’e‑mail comme “vérifié” pour 15 min
        Cache::put('verified:' . $request->email, true, now()->addMinutes(15));

        return response()->json(['message' => 'Code vérifié.']);
    }

    /*-----------------------------------------------------
     * 3) /api/password/reset   -> change le mot de passe
     *----------------------------------------------------*/
    public function reset(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email',
            'password'              => 'required|min:8|confirmed',
        ]);

        // Autorisé uniquement si /verify a réussi
        if (! Cache::pull('verified:' . $request->email)) {
            return response()->json(['message' => 'Code non vérifié.'], 403);
        }

        // Mise à jour du mot de passe
        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Nettoyage : codes + jetons d’accès
        DB::table('password_reset_codes')
            ->where('email', $request->email)
            ->delete();

        User::where('email', $request->email)
            ->first()
            ?->tokens()->delete();      // si vous utilisez Sanctum ou Passport

        return response()->json(['message' => 'Mot de passe réinitialisé.']);
    }
}
