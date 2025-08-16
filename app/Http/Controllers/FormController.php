<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['answer', 'submitAnswer']);
    }

    public function index()
    {
        $forms = Form::withCount('responses')
            ->latest()
            ->cursorPaginate(15);
        return view('forms.index', compact('forms'));
    }

    public function create()
    {
        return view('forms.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields' => 'nullable', // accept JSON string or array from JS builder
        ]);

        // Normalize fields: accept JSON string or array
        $rawFields = $request->input('fields');
        if (is_string($rawFields)) {
            $decoded = json_decode($rawFields, true);
            $fields = is_array($decoded) ? $decoded : [];
        } elseif (is_array($rawFields)) {
            $fields = $rawFields;
        } else {
            $fields = [];
        }

        $form = Form::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'fields' => $fields,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('forms.index')->with('success', 'Form created');
    }

    public function show(Form $form)
    {
        return view('forms.show', compact('form'));
    }

    public function edit(Form $form)
    {
        return view('forms.edit', compact('form'));
    }

    public function update(Request $request, Form $form)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields' => 'nullable',
        ]);

        $rawFields = $request->input('fields');
        if (is_string($rawFields)) {
            $decoded = json_decode($rawFields, true);
            $fields = is_array($decoded) ? $decoded : [];
        } elseif (is_array($rawFields)) {
            $fields = $rawFields;
        } else {
            $fields = [];
        }

        $form->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'fields' => $fields,
        ]);

        return redirect()->route('forms.index')->with('success', 'Form updated');
    }

    public function destroy(Form $form)
    {
        $form->delete();
        return redirect()->route('forms.index')->with('success', 'Form deleted');
    }

    // Finalize a form - only owner
    public function finalize(Form $form)
    {
        if (! auth()->check() || auth()->id() !== $form->user_id) {
            abort(403);
        }

        $form->update(['finalized' => true]);
        return redirect()->route('forms.index')->with('success', 'Form telah difinalisasi.');
    }

    // Public - show form to answer
    public function answer(Form $form)
    {
        // determine if current user (or guest via session) already answered
        $hasAnswered = false;
        $existingResponse = null;

        if (auth()->check()) {
            $existingResponse = FormResponse::where('form_id', $form->id)
                ->where('user_id', auth()->id())
                ->latest()
                ->first();
            $hasAnswered = (bool) $existingResponse;
        } else {
            $answered = session()->get('answered_forms', []);
            if (is_array($answered) && array_key_exists($form->id, $answered)) {
                $respId = $answered[$form->id];
                $existingResponse = FormResponse::find($respId);
                $hasAnswered = (bool) $existingResponse;
            }
        }

        return view('forms.answer', compact('form', 'hasAnswered', 'existingResponse'));
    }

    // Store a response
    public function submitAnswer(Request $request, Form $form)
    {
        // Validate answers as array
        $data = $request->validate([
            'answers' => 'required|array',
        ]);

        // Prevent multiple submissions
        if (auth()->check()) {
            $exists = FormResponse::where('form_id', $form->id)
                ->where('user_id', auth()->id())
                ->exists();
            if ($exists) {
                return redirect()->route('forms.answer', $form)->with('error', 'Anda sudah menjawab form ini.');
            }
        } else {
            $answered = session()->get('answered_forms', []);
            if (is_array($answered) && array_key_exists($form->id, $answered)) {
                return redirect()->route('forms.answer', $form)->with('error', 'Anda sudah menjawab form ini.');
            }
        }

        $response = FormResponse::create([
            'form_id' => $form->id,
            'user_id' => Auth::id(),
            'answers' => $data['answers'],
        ]);

        // If guest, remember in session to prevent repeat submissions
        if (! auth()->check()) {
            $answered = session()->get('answered_forms', []);
            if (! is_array($answered)) {
                $answered = [];
            }
            $answered[$form->id] = $response->id;
            session()->put('answered_forms', $answered);
        }

        return redirect()->route('forms.answer', $form)->with('success', 'Jawaban disimpan');
    }

    // View responses for a form (auth)
    public function responses(Form $form)
    {
        $responses = $form->responses()
            ->with('user')
            ->latest()
            ->cursorPaginate(20);

        return view('forms.responses.index', compact('form', 'responses'));
    }
}
