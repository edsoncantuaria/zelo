<?php

namespace App\Http\Controllers;

use App\Http\Requests\OnboardingRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->properties()->exists()) {
            return redirect()->route('dashboard');
        }

        return view('onboarding');
    }

    public function store(OnboardingRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $user->update([
            'name' => $data['name'],
            'cpf' => $data['cpf'] ?? null,
            'city' => $data['landlord_city'] ?? null,
        ]);

        Property::query()->create([
            'user_id' => $user->id,
            'nickname' => $data['nickname'],
            'address' => $data['address'],
            'city' => $data['property_city'],
            'state' => strtoupper($data['state']),
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('status', 'Tudo pronto. Seu primeiro imóvel foi cadastrado.');
    }
}
