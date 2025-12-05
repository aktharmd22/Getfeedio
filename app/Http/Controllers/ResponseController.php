<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Question;

class ResponseController extends Controller
{
    /**
     * Show list of all responses grouped by question.
     */
    public function index()
    {
        $businessId = auth()->user()->business->id;

        $questions = Question::where('business_id', $businessId)
            ->withCount('responses')
            ->get();

        return view('app.responses.index', compact('questions'));
    }


    /**
     * Show all responses for a single question.
     */
    public function show($question_id)
    {
        $question = Question::where('business_id', auth()->user()->business->id)
            ->findOrFail($question_id);

        $responses = Response::where('question_id', $question->id)
            ->latest()
            ->get();

        return view('app.responses.view', compact('question', 'responses'));
    }
    public function analytics($question_id)
    {
        $business = auth()->user()->business;
    
        $question = Question::where('business_id', $business->id)
                            ->findOrFail($question_id);
    
        $responses = $question->responses;
    
        $totalResponses = $responses->count();
    
        // -------------------------
        // Average Rating (1–5)
        // -------------------------
        $ratingValues = [];
        foreach ($responses as $res) {
            foreach (json_decode($res->value, true) as $field) {
                if (($field['type'] ?? null) === 'rating') {
                    $ratingValues[] = (int) $field['value'];
                }
            }
        }
    
        $averageRating = count($ratingValues)
            ? round(array_sum($ratingValues) / count($ratingValues), 1)
            : 0;
    
        // -------------------------
        // Rating Distribution
        // -------------------------
        $ratingDistribution = array_fill(1, 5, 0);
        foreach ($ratingValues as $r) {
            if ($r >= 1 && $r <= 5) {
                $ratingDistribution[$r]++;
            }
        }
    
        // -------------------------
        // NPS (0–10)
        // -------------------------
        $npsValues = [];
        foreach ($responses as $res) {
            foreach (json_decode($res->value, true) as $field) {
                if (($field['type'] ?? null) === 'nps') {
                    $npsValues[] = (int) $field['value'];
                }
            }
        }
    
        $detractors = 0;
        $passives  = 0;
        $promoters = 0;
    
        foreach ($npsValues as $score) {
            if ($score >= 0 && $score <= 6) $detractors++;
            elseif ($score <= 8) $passives++;
            else $promoters++;
        }
    
        if (count($npsValues)) {
            $npsScore = round((($promoters - $detractors) / count($npsValues)) * 100);
        } else {
            $npsScore = 0;
        }
    
        $npsBreakdown = [
            'detractors' => $detractors,
            'passives' => $passives,
            'promoters' => $promoters,
        ];
    
        // -------------------------
        // Return to View
        // -------------------------
        return view('app.responses.analytics', [
            'question'           => $question,
            'totalResponses'     => $totalResponses,
            'averageRating'      => $averageRating,
            'ratingDistribution' => $ratingDistribution,
            'npsScore'           => $npsScore,
            'npsBreakdown'       => $npsBreakdown,
        ]);
    }


}
