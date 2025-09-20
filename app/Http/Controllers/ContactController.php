<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Envoi de l'e-mail à l'admin
        Mail::to('mbeteadoumn@gmail.com')->send(new ContactMessage($validated));

        return response()->json(['message' => 'Message envoyé avec succès !']);
    }
}
