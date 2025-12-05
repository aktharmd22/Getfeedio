<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Question;
use App\Models\Response;

class BusinessDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Auto-create business if missing
        if (!$user->business) {
            $business = Business::create([
                'user_id' => $user->id,
                'name' => $user->name . "'s Business",
            ]);
        } else {
            $business = $user->business;
        }

        // Counts for dashboard
        $questionsCount = Question::where('business_id', $business->id)->count();
        $responsesCount = Response::whereIn(
            'question_id',
            Question::where('business_id', $business->id)->pluck('id')
        )->count();

        $activeLinks = Question::where('business_id', $business->id)->where('active', 1)->count();

        $questions = Question::where('business_id', $business->id)
            ->withCount('responses')
            ->latest()
            ->get();

        return view(
            'app.dashboard',
            compact('questionsCount', 'responsesCount', 'activeLinks', 'questions')
        );
    }
}
