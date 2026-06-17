<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\QuestionnaireResponse;
use App\Models\QuestionAnswer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuestionnaireController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $questionnaires = Questionnaire::active()
            ->with(['questions', 'author'])
            ->get()
            ->map(function ($q) use ($user) {
                $q->already_answered = $q->hasBeenAnsweredBy($user->id);
                return $q;
            });

        // Kuesioner yang sudah dijawab (history)
        $answered = QuestionnaireResponse::where('user_id', $user->id)
            ->with('questionnaire.author')
            ->orderBy('completed_at', 'desc')
            ->get();

        return view('member.questionnaires.index', compact(
            'questionnaires', 'answered'
        ));
    }

    public function fill(Questionnaire $questionnaire): View|RedirectResponse
    {
        abort_if(! $questionnaire->is_open, 404);

        // Jika sudah mengisi, redirect ke halaman response
        $existing = QuestionnaireResponse::where([
            'questionnaire_id' => $questionnaire->id,
            'user_id'          => auth()->id(),
        ])->first();

        if ($existing) {
            return redirect()->route('member.questionnaires.response', $existing->id)
                ->with('info', 'Anda sudah mengisi kuesioner ini sebelumnya.');
        }

        $questionnaire->load('questions');

        return view('member.questionnaires.fill', compact('questionnaire'));
    }

    public function submit(Request $request, Questionnaire $questionnaire): RedirectResponse
    {
        abort_if(! $questionnaire->is_open, 404);

        // Cegah double submit
        if ($questionnaire->hasBeenAnsweredBy(auth()->id())) {
            return redirect()->route('member.questionnaires.index')
                ->with('info', 'Anda sudah mengisi kuesioner ini.');
        }

        // Validasi required questions
        $rules    = [];
        $messages = [];

        foreach ($questionnaire->questions as $q) {
            if ($q->is_required) {
                $key             = "answers.{$q->id}";
                $rules[$key]     = ['required'];
                $messages["$key.required"] =
                    "Pertanyaan no. " . ($q->order + 1) . " wajib dijawab.";
            }
        }

        $request->validate($rules, $messages);

        // Buat response
        $response = QuestionnaireResponse::create([
            'questionnaire_id' => $questionnaire->id,
            'user_id'          => auth()->id(),
            'completed_at'     => now(),
        ]);

        // Simpan setiap jawaban
        foreach ($questionnaire->questions as $q) {
            $raw = $request->input("answers.{$q->id}");
            if ($raw === null) continue;

            QuestionAnswer::create([
                'response_id'    => $response->id,
                'question_id'    => $q->id,
                'answer_text'    => in_array($q->type, ['text', 'radio', 'scale'])
                                        ? $raw
                                        : null,
                'answer_options' => $q->type === 'checkbox'
                                        ? (is_array($raw) ? $raw : [$raw])
                                        : null,
            ]);
        }

        return redirect()->route('member.questionnaires.response', $response->id)
            ->with('success', 'Terima kasih! Jawaban Anda berhasil disimpan.');
    }

    public function response(QuestionnaireResponse $response): View
    {
        // Pastikan hanya milik user sendiri
        abort_if($response->user_id !== auth()->id(), 403);

        $response->load([
            'questionnaire.questions',
            'answers.question',
        ]);

        return view('member.questionnaires.response', compact('response'));
    }
}