<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'surface_area' => 'nullable|integer|min:0',
            'current_energy_bill' => 'nullable|numeric|min:0',
            'message' => 'nullable|string|max:5000',
        ]);

        $validated['source'] = 'website';
        $validated['status'] = 'new';

        Lead::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Votre demande a bien été envoyée. Notre équipe vous contactera dans les plus brefs délais.');
    }
}
