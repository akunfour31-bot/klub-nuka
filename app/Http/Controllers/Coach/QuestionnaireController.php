<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuestionnaireController extends Controller
{
    public function index(): View
    {
        $questionnaires = Questionnaire::with(['author', 'responses'])
            ->withCount('questions')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalMembers = User::where('role', 'member')->count();

        $stats = [
            'total'  => $questionnaires->count(),
            'active' => $questionnaires->where('is_active', true)->count(),
            'draft'  => $questionnaires->where('is_active', false)->count(),
        ];

        return view('coach.questionnaires.index', compact(
            'questionnaires', 'totalMembers', 'stats'
        ));
    }

    public function create(): View
    {
        return view('coach.questionnaires.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title'                         => ['required', 'string', 'max:200'],
            'description'                   => ['nullable', 'string', 'max:1000'],
            'closes_at'                     => ['nullable', 'date', 'after:now'],
            'questions'                     => ['required', 'array', 'min:1'],
            'questions.*.text'              => ['required', 'string', 'max:500'],
            'questions.*.type'              => ['required', 'in:text,radio,checkbox,scale'],
            'questions.*.options'           => ['nullable', 'array'],
            'questions.*.options.*'         => ['nullable', 'string', 'max:200'],
        ], [
            'title.required'            => 'Judul kuesioner wajib diisi.',
            'questions.required'        => 'Tambahkan minimal 1 pertanyaan.',
            'questions.min'             => 'Tambahkan minimal 1 pertanyaan.',
            'questions.*.text.required' => 'Teks pertanyaan wajib diisi.',
        ]);

        $questionnaire = Questionnaire::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'closes_at'   => $request->closes_at ?: null,
            'is_active'   => $request->input('action') === 'activate',
        ]);

        foreach ($request->questions as $index => $q) {
            // Filter opsi kosong untuk radio/checkbox
            $options = null;
            if (in_array($q['type'], ['radio', 'checkbox'])) {
                $options = collect($q['options'] ?? [])
                    ->filter(fn($o) => ! empty(trim($o)))
                    ->values()
                    ->toArray();
                if (empty($options)) $options = null;
            }

            Question::create([
                'questionnaire_id' => $questionnaire->id,
                'question_text'    => $q['text'],
                'type'             => $q['type'],
                'options'          => $options,
                'is_required'      => isset($q['required']),
                'order'            => $index,
            ]);
        }

        $msg = $request->input('action') === 'activate'
            ? 'Kuesioner berhasil dibuat dan diaktifkan.'
            : 'Kuesioner berhasil disimpan sebagai draf.';

        return redirect()->route('coach.questionnaires.index')
                         ->with('success', $msg);
    }

    public function toggle(Questionnaire $questionnaire): RedirectResponse
    {
        $questionnaire->update([
            'is_active' => ! $questionnaire->is_active,
        ]);

        $msg = $questionnaire->is_active
            ? "Kuesioner \"{$questionnaire->title}\" diaktifkan."
            : "Kuesioner \"{$questionnaire->title}\" dinonaktifkan.";

        return back()->with('success', $msg);
    }

    public function results(Questionnaire $questionnaire): View
    {
        $questionnaire->load([
            'questions',
            'responses.member',
            'responses.answers.question',
        ]);

        $totalMembers = User::where('role', 'member')->count();
        $responses    = $questionnaire->responses;

        // Statistik per pertanyaan
        $questionStats = $questionnaire->questions->map(function ($q) {
            return [
                'question' => $q,
                'stats'    => $q->getAnswerStats(),
            ];
        });

        return view('coach.questionnaires.results', compact(
            'questionnaire', 'responses',
            'totalMembers', 'questionStats'
        ));
    }

    public function destroy(Questionnaire $questionnaire): RedirectResponse
    {
        $title = $questionnaire->title;
        $questionnaire->delete();

        return back()->with('success', "Kuesioner \"{$title}\" berhasil dihapus.");
    }
}