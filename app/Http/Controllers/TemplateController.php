<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Template;
use App\Models\Question;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    // List templates (global + business)
    public function index()
    {
        $business = auth()->user()->business;
        $templates = Template::where(function($q) use ($business) {
            $q->whereNull('business_id')
              ->orWhere('business_id', $business->id);
        })->latest()->get();

        return view('app.templates.index', compact('templates'));
    }

    // Show a single template (optional)
    public function show($id)
    {
        $template = Template::findOrFail($id);
        return view('app.templates.show', compact('template'));
    }

    // Use a template to create a Question for this business
    public function apply(Request $request, $id)
    {
        $template = Template::findOrFail($id);
        $business = auth()->user()->business;

        // create a new Question from template
        $question = Question::create([
            'business_id' => $business->id,
            'title'       => $template->title . ' (copy)',
            'thank_you_message' => $template->description ?? null,
            'type'        => $template->type ?? 'form',
            'config'      => $template->config ? json_encode($template->config, JSON_UNESCAPED_UNICODE) : null,
            'slug'        => Str::slug($template->title) . '-' . Str::random(5),
            'share_code'  => Str::random(8),
            'active'      => 1,
        ]);

        return redirect()->route('business.questions.edit', $question->id)
                         ->with('success', 'Template applied. Edit the survey and save.');
    }

    // Save current question as template (business-level)
    public function storeFromQuestion(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $question = Question::findOrFail($request->question_id);
        $business = auth()->user()->business;

        $template = Template::create([
            'business_id' => $business->id,
            'title' => $request->title,
            'slug'  => Str::slug($request->title) . '-' . Str::random(5),
            'type'  => $question->type,
            'description' => $request->description,
            'config'      => $question->config,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Template saved.');
    }

    // Optional: create new custom template
    public function create()
    {
        return view('app.templates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'config' => 'nullable|string',
        ]);

        $business = auth()->user()->business;

        Template::create([
            'business_id' => $business->id,
            'title' => $request->title,
            'slug'  => Str::slug($request->title) . '-' . Str::random(5),
            'description' => $request->description,
            'config' => $request->config ? json_decode($request->config, true) : null,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('templates.index')->with('success','Template created.');
    }
    
    public function edit($id)
    {
        $template = Template::findOrFail($id);
    
        $existingFields = [];
    
        if ($template->config) {
    
            // If config is already array (Laravel cast)
            if (is_array($template->config)) {
                $existingFields = $template->config;
            }
    
            // If config is JSON string
            elseif (is_string($template->config)) {
                $decoded = json_decode($template->config, true);
                $existingFields = $decoded ?: [];
            }
        }
    
        return view('app.templates.edit', compact('template', 'existingFields'));
    }



    
    public function update(Request $request, $id)
    {
        $template = Template::findOrFail($id);
    
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'nullable|string',
            'config'      => 'nullable',
        ]);
    
        // Ensure config is always saved as array -> json
        $cleanConfig = [];
    
        if ($request->config) {
            // If config arrives as array (Alpine data)
            if (is_array($request->config)) {
                $cleanConfig = $request->config;
            }
    
            // If config string contains JSON
            elseif (is_string($request->config)) {
                $decoded = json_decode($request->config, true);
                $cleanConfig = $decoded ?: [];
            }
        }
    
        // Update template
        $template->update([
            'title'       => $request->title,
            'description' => $request->description,
            'config'      => $cleanConfig,
        ]);
    
        return redirect()
            ->route('templates.edit', $template->id)
            ->with('success', 'Template updated successfully.');
    }

    
    public function destroy($id)
    {
        $template = Template::findOrFail($id);
    
        // Only delete templates owned by this business
        if ($template->business_id != auth()->user()->business->id) {
            abort(403, 'Unauthorized');
        }
    
        $template->delete();
    
        return back()->with('success', 'Template deleted successfully.');
    }



}
