<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::query()
            ->where('user_id', $request->user()->id)
            ->with(['contracts' => fn ($q) => $q->orderByDesc('starts_on')])
            ->orderBy('nickname')
            ->get();

        return view('properties.index', ['properties' => $properties]);
    }

    public function create(): View
    {
        return view('properties.form', ['property' => null]);
    }

    public function store(PropertyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['state'] = strtoupper($data['state']);

        Property::query()->create($data);

        return redirect()->route('properties.index')->with('status', 'Imóvel cadastrado.');
    }

    public function edit(Property $property): View
    {
        $this->authorize('view', $property);

        return view('properties.form', ['property' => $property]);
    }

    public function update(PropertyRequest $request, Property $property): RedirectResponse
    {
        $this->authorize('update', $property);

        $data = $request->validated();
        $data['state'] = strtoupper($data['state']);
        $property->update($data);

        return redirect()->route('properties.index')->with('status', 'Imóvel atualizado.');
    }
}
