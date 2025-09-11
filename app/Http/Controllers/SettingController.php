<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pharmacy_name' => 'required|string|max:255',
            'license_no'    => 'required|string|max:255',
            'address'       => 'required|string',
            'phone'         => 'required|string|max:20',
        ]);

        Setting::create($validated);

        return redirect()->route('settings.index')
                     ->with('success', 'Pharmacy profile saved successfully!')
                     ->with('resetForm', true);
    }
}
