<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;

class SettingsController extends Controller
{
    /**
     * Show business settings page.
     */
    public function index()
    {
        $business = auth()->user()->business;
        return view('app.settings.index', compact('business'));
    }

    /**
     * Update business settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name'        => 'required|min:2|max:255',
            'category'    => 'required|min:2|max:255',
            'brand_color' => 'nullable|max:20',
            'timezone'    => 'required',
            'logo'        => 'nullable|image|max:2048',
        ]);

        $business = auth()->user()->business;

        // -------------------------------
        // FIX: Upload logo to public/uploads/logos
        // -------------------------------
        if ($request->hasFile('logo')) {

            // Ensure folder exists
            $uploadPath = public_path('uploads/logos');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $file = $request->file('logo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Move file to public folder
            $file->move($uploadPath, $filename);

            // Save correct public path
            $business->logo_path = 'uploads/logos/' . $filename;
        }

        // Save other settings
        $business->name        = $request->name;
        $business->category    = $request->category;
        $business->brand_color = $request->brand_color;
        $business->timezone    = $request->timezone;

        $business->save();

        return back()->with('success', 'Settings updated successfully!');
    }
}
