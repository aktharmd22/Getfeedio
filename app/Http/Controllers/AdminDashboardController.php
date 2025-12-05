<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Business;
use App\Models\Question;
use App\Models\Response;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $businessesCount = Business::count();
        $questionsCount = Question::count();
        $responsesCount = Response::count();

        // simple recent activity: last 8 questions/responses
        $recentActivity = Question::latest()->take(5)->get()->map(function ($q) {
            return (object)[
                'title' => "Question created: {$q->title}",
                'created_at' => $q->created_at,
            ];
        });

        return view('admin.dashboard', compact('usersCount','businessesCount','questionsCount','responsesCount','recentActivity'));
    }
}
