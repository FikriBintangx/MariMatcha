<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name' => config('app.name', 'MariMatcha'),
            'company_email' => 'hello@marimatcha.com',
            'company_phone' => '+81 3-1234-5678',
            'address' => 'Uji, Kyoto, Japan',
            'currency' => '$',
            'theme' => 'light',
            'tax_rate' => 8,
            'shipping_fee' => 5.50,
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // For a demo/real app, we'd save to DB or .env
        // Here we'll just simulate success
        return redirect()->back()->with('success', 'Settings updated successfully!');
    }
}
