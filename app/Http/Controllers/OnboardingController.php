<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;

class OnboardingController extends Controller
{
    // -----------------------------------------------------
    // STEP 1: Business Info
    // -----------------------------------------------------
    public function step1()
    {
        $user = auth()->user();

        // If business exists & category filled, skip onboarding
        if ($user->business && $user->business->category) {
            return redirect('/app');
        }

        return view('onboarding.step1');
    }

    public function storeStep1(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:2',
            'category' => 'required',
            'logo'     => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();

        // Create or update business record
        $business = Business::updateOrCreate(
            ['user_id' => $user->id],
            [
                'name'     => $request->name,
                'category' => $request->category,
            ]
        );

        // Upload logo
        if ($request->hasFile('logo')) {
            $path = $request->logo->store('logos', 'public');
            $business->update(['logo_path' => $path]);
        }

        return redirect('/app/onboarding/branding');
    }


    // -----------------------------------------------------
    // STEP 2: Branding
    // -----------------------------------------------------
    public function step2()
    {
        return view('onboarding.step2');
    }

    public function storeStep2(Request $request)
    {
        $request->validate([
            'brand_color'      => 'nullable|string|max:20',
            'welcome_message'  => 'nullable|string|max:1000',
            'thank_you_message'=> 'nullable|string|max:1000',
        ]);

        $biz = auth()->user()->business;

        $biz->update([
            'brand_color'      => $request->brand_color,
            'welcome_message'  => $request->welcome_message,
            'thank_you_message'=> $request->thank_you_message,
        ]);

        return redirect('/app/onboarding/finish');
    }


    // -----------------------------------------------------
    // STEP 3: Finish Screen
    // -----------------------------------------------------
    public function finish()
    {
        return view('onboarding.finish');
    }
}
