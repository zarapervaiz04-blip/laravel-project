<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::latest()->get();

        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.questions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|in:OOP,DSA,PF',
            'topic' => 'required|string|max:100',
            'question_text' => 'required|string',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_option' => 'required|in:A,B,C,D',
            'difficulty' => 'required|integer|min:800|max:1250',
            'explanation' => 'nullable|string',
        ]);

        Question::create($data);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question added successfully.');
    }
}
