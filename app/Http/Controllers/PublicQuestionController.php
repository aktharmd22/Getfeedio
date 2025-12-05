<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Response;

class PublicQuestionController extends Controller
{
    /**
     * Show a public survey / question page.
     */
    public function show($slug)
    {
        $question = Question::where('slug', $slug)
            ->where('active', 1)
            ->firstOrFail();

        $business = $question->business;

        // Decode config JSON to array
        $config = $question->config ? json_decode($question->config, true) : null;

        return view('public.question', [
            'question' => $question,
            'config'   => $config,
            'business' => $business,
        ]);
    }


    /**
     * Handle public submission (multi-question supported).
     */
    public function submit(Request $request, $slug)
    {
        $question = Question::where('slug', $slug)
            ->where('active', 1)
            ->firstOrFail();

        $config = $question->config ? json_decode($question->config, true) : null;

        // For multi-question form
        if ($config && isset($config['fields'])) {

            $answers = [];

            foreach ($config['fields'] as $field) {
                $fieldId = $field['id'];    // b_XXXX
                $fieldType = $field['type'];

                // Get submitted value
                $value = $request->input($fieldId);

                // Convert multiple checkboxes → array
                if ($fieldType === 'checkboxes') {
                    $value = $request->input($fieldId, []); // always array
                }

                $answers[$fieldId] = [
                    'type'  => $fieldType,
                    'label' => $field['label'] ?? '',
                    'value' => $value,
                ];
            }

            Response::create([
                'question_id' => $question->id,
                'value'       => json_encode($answers, JSON_UNESCAPED_UNICODE),
                'created_at'  => now(),
            ]);

            return view('public.thankyou', [
                'business' => $question->business,
                'message'  => $question->thank_you_message ?: $question->business->thank_you_message,
            ]);
        }

        // For old single-question
        $request->validate([
            'response' => 'required|min:1|max:2000',
        ]);

        Response::create([
            'question_id' => $question->id,
            'value'       => json_encode(['text' => $request->response]),
        ]);

        return view('public.thankyou', [
            'business' => $question->business,
            'message'  => $question->thank_you_message ?: $question->business->thank_you_message,
        ]);
    }
}
