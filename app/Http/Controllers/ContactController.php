<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'tel'       => 'nullable|string|max:30',
            'empresa'   => 'nullable|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'subject'   => 'required|string',
            'message'   => 'required|string|min:5',
        ]);

        // 2. Persistence (matches schema exactly)
        Contact::create($validated);

        // 3. Response
        return back()->with('success', '¡Gracias! Su mensaje ha sido enviado correctamente.');
    }
}
