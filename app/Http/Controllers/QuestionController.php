<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use Illuminate\Support\Str;

class QuestionController extends Controller
{
    /**
     * Helper: get business
     */
    private function business()
    {
        return auth()->user()->business;
    }

    /**
     * List questions (unchanged).
     */
    public function index()
    {
        $questions = Question::where('business_id', $this->business()->id)
            ->withCount('responses')
            ->latest()
            ->get();

        return view('app.questions.index', [
            'questions'      => $questions,
            'questionsCount' => $questions->count(),
        ]);
    }

    /**
     * Show builder to create a new survey (form).
     */
    public function create()
    {
        // provide available block types to the view
        $blockTypes = $this->availableBlockTypes();

        return view('app.questions.create', compact('blockTypes'));
    }

    /**
     * Store new question (single-question or form).
     * We accept 'config' as JSON string from builder.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:2|max:255',
            'thank_you_message' => 'nullable|string',
            'config' => 'nullable|string', // JSON
        ]);

        // if config exists, ensure valid JSON
        $config = null;
        if ($request->filled('config')) {
            $decoded = json_decode($request->config, true);
            if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['config' => 'Invalid config data'])->withInput();
            }
            $config = $decoded;
        }

        Question::create([
            'business_id' => $this->business()->id,
            'title'       => $request->title,
            'thank_you_message' => $request->thank_you_message,
            'type'        => $config ? 'form' : 'text', // form if config present
            'config'      => $config ? json_encode($config, JSON_UNESCAPED_UNICODE) : null,
            'slug'        => Str::slug($request->title) . '-' . Str::random(5),
            'share_code'  => Str::random(8),
            'active'      => 1,
        ]);

        return redirect()
            ->route('business.questions')
            ->with('success', 'Question / Survey created successfully!');
    }

    /**
     * Show edit builder with existing config loaded.
     */
    public function edit($id)
    {
        $question = Question::where('business_id', $this->business()->id)
            ->findOrFail($id);

        $blockTypes = $this->availableBlockTypes();

        // Pass decoded config to the view (array or null)
        $config = $question->config ? json_decode($question->config, true) : null;

        return view('app.questions.edit', compact('question', 'config', 'blockTypes'));
    }

    /**
     * Update question and config.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:2|max:255',
            'thank_you_message' => 'nullable|string',
            'config' => 'nullable|string', // JSON
        ]);

        $question = Question::where('business_id', $this->business()->id)
            ->findOrFail($id);

        $config = null;
        if ($request->filled('config')) {
            $decoded = json_decode($request->config, true);
            if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['config' => 'Invalid config data'])->withInput();
            }
            $config = $decoded;
        }

        $question->update([
            'title' => $request->title,
            'thank_you_message' => $request->thank_you_message,
            'type'  => $config ? 'form' : 'text',
            'config'=> $config ? json_encode($config, JSON_UNESCAPED_UNICODE) : null,
        ]);

        return redirect()
            ->route('business.questions')
            ->with('success', 'Question / Survey updated successfully!');
    }

    /**
     * Delete question.
     */
    public function destroy($id)
    {
        $question = Question::where('business_id', $this->business()->id)
            ->findOrFail($id);

        $question->delete();

        return redirect()
            ->route('business.questions')
            ->with('success', 'Question deleted.');
    }

    /**
     * Available block types and their editable properties.
     * Frontend relies on these keys.
     */
    private function availableBlockTypes(): array
    {
        return [
            [
                'key' => 'short_text',
                'label' => 'Short Text',
                'icon' => 'bi-type',
                'defaults' => [
                    'label' => 'Short answer',
                    'placeholder' => '',
                ],
            ],
            [
                'key' => 'long_text',
                'label' => 'Long Text',
                'icon' => 'bi-file-text',
                'defaults' => [
                    'label' => 'Your response',
                    'placeholder' => '',
                ],
            ],
            [
                'key' => 'rating',
                'label' => 'Star Rating',
                'icon' => 'bi-star',
                'defaults' => [
                    'label' => 'Rate us',
                    'max' => 5
                ],
            ],
            [
                'key' => 'yesno',
                'label' => 'Yes / No',
                'icon' => 'bi-hand-thumbs-up',
                'defaults' => [
                    'label' => 'Was this helpful?',
                ],
            ],
            [
                'key' => 'single_choice',
                'label' => 'Multiple Choice (single)',
                'icon' => 'bi-list-ul',
                'defaults' => [
                    'label' => 'Choose one',
                    'options' => ['Option 1', 'Option 2']
                ],
            ],
            [
                'key' => 'checkboxes',
                'label' => 'Checkboxes (multi)',
                'icon' => 'bi-check2-square',
                'defaults' => [
                    'label' => 'Select options',
                    'options' => ['Option 1', 'Option 2']
                ],
            ],
            [
                'key' => 'nps',
                'label' => 'NPS (0–10)',
                'icon' => 'bi-graph-up',
                'defaults' => [
                    'label' => 'How likely to recommend (0-10)?',
                ],
            ],
            [
                'key' => 'divider',
                'label' => 'Divider / Section',
                'icon' => 'bi-dash-lg',
                'defaults' => [
                    'label' => 'Section Title'
                ],
            ],
        ];
    }
}
