@extends('layouts.dashboard')
@section('title', $questionnaire->title . ' — Kuesioner')

@section('content')

<div class="flex items-center gap-3 mb-7">
    <a href="{{ route('member.questionnaires.index') }}"
       class="flex items-center gap-1.5 text-sm text-olive font-medium
              hover:text-olive-mid transition-colors">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M9 2L4 7l5 5" stroke="currentColor"
                  stroke-width="1.4" stroke-linecap="round"
                  stroke-linejoin="round"/>
        </svg>
        Kuesioner
    </a>
    <span class="text-stone text-sm">/</span>
    <span class="text-olive font-medium truncate max-w-xs">
        {{ $questionnaire->title }}
    </span>
</div>

<div class="grid gap-5" style="grid-template-columns: 1fr 260px; align-items: start;">

    {{-- FORM --}}
    <div>
        {{-- Header --}}
        <div class="card mb-5">
            <div class="h-1.5 -mt-6 -mx-6 mb-5 rounded-t-[14px]"
                 style="background:#3D4A20;margin-top:-1.5rem;
                        margin-left:-1.5rem;margin-right:-1.5rem;
                        border-radius:14px 14px 0 0;"></div>
            <h1 class="font-display text-[26px] font-semibold text-olive mb-2">
                {{ $questionnaire->title }}
            </h1>
            @if ($questionnaire->description)
            <p class="text-[13.5px] text-muted font-light leading-relaxed">
                {{ $questionnaire->description }}
            </p>
            @endif
            <div class="flex items-center gap-3 mt-3 text-[11.5px] text-stone font-light">
                <span>{{ $questionnaire->questions->count() }} pertanyaan</span>
                @if ($questionnaire->closes_at)
                <span>&middot;</span>
                <span class="{{ $questionnaire->closes_at->diffInDays(now()) <= 1
                    ? 'text-red-700 font-medium' : '' }}">
                    Tutup: {{ $questionnaire->closes_at->format('d M Y, H:i') }}
                </span>
                @endif
            </div>
        </div>

        {{-- Validasi error --}}
        @if ($errors->any())
        <div class="mb-5 px-5 py-4 bg-red-50 border border-red-200 rounded-xl">
            <p class="text-[13px] font-semibold text-red-700 mb-2">
                Ada pertanyaan yang belum dijawab:
            </p>
            <ul class="text-[12.5px] text-red-600 space-y-1">
                @foreach ($errors->all() as $err)
                <li class="flex items-center gap-2">
                    <span class="w-1 h-1 rounded-full bg-red-500 shrink-0"></span>
                    {{ $err }}
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- FORM --}}
        <form method="POST"
              action="{{ route('member.questionnaires.submit', $questionnaire) }}"
              id="questionForm">
        @csrf

        <div class="space-y-4">
            @foreach ($questionnaire->questions as $i => $q)
            <div class="card {{ $errors->has("answers.{$q->id}")
                ? 'border-red-300 bg-red-900/[.01]' : '' }}">

                {{-- Nomor + pertanyaan --}}
                <div class="flex items-start gap-3 mb-4">
                    <div class="w-7 h-7 bg-olive rounded-[6px] flex items-center
                                justify-center text-[11px] font-bold text-white shrink-0 mt-0.5">
                        {{ $i + 1 }}
                    </div>
                    <div>
                        <div class="text-[14px] font-semibold text-olive leading-snug">
                            {{ $q->question_text }}
                            @if ($q->is_required)
                            <span class="text-red-600 text-[12px] ml-0.5">*</span>
                            @endif
                        </div>
                        <div class="text-[11px] text-stone font-light mt-0.5">
                            {{ $q->type_label }}
                        </div>
                    </div>
                </div>

                {{-- ── Teks ────────────────────────────── --}}
                @if ($q->type === 'text')
                <textarea name="answers[{{ $q->id }}]"
                          rows="3"
                          placeholder="Tulis jawaban Anda di sini..."
                          {{ $q->is_required ? 'required' : '' }}
                          class="form-input resize-none ml-10
                                 @error("answers.{$q->id}") border-red-400 @enderror">{{ old("answers.{$q->id}") }}</textarea>

                {{-- ── Pilihan Tunggal (radio) ──────────── --}}
                @elseif ($q->type === 'radio')
                <div class="space-y-2 ml-10">
                    @foreach ($q->options ?? [] as $opt)
                    <label class="flex items-center gap-3 p-3 rounded-lg border
                                  border-cream-deep cursor-pointer
                                  hover:border-olive hover:bg-cream-dark transition-all
                                  has-[:checked]:border-olive has-[:checked]:bg-olive/[.04]">
                        <input type="radio"
                               name="answers[{{ $q->id }}]"
                               value="{{ $opt }}"
                               class="accent-olive"
                               {{ old("answers.{$q->id}") === $opt ? 'checked' : '' }}
                               {{ $q->is_required ? 'required' : '' }}>
                        <span class="text-[13.5px] text-[#1A1A14] font-light">
                            {{ $opt }}
                        </span>
                    </label>
                    @endforeach
                </div>

                {{-- ── Pilihan Ganda (checkbox) ─────────── --}}
                @elseif ($q->type === 'checkbox')
                <div class="space-y-2 ml-10">
                    @foreach ($q->options ?? [] as $opt)
                    <label class="flex items-center gap-3 p-3 rounded-lg border
                                  border-cream-deep cursor-pointer
                                  hover:border-olive hover:bg-cream-dark transition-all
                                  has-[:checked]:border-olive has-[:checked]:bg-olive/[.04]">
                        <input type="checkbox"
                               name="answers[{{ $q->id }}][]"
                               value="{{ $opt }}"
                               class="accent-olive"
                               {{ in_array($opt, old("answers.{$q->id}", [])) ? 'checked' : '' }}>
                        <span class="text-[13.5px] text-[#1A1A14] font-light">
                            {{ $opt }}
                        </span>
                    </label>
                    @endforeach
                </div>

                {{-- ── Skala 1–5 ────────────────────────── --}}
                @elseif ($q->type === 'scale')
                <div class="ml-10">
                    <div class="flex gap-2.5">
                        @for ($s = 1; $s <= 5; $s++)
                        <label class="flex-1 cursor-pointer">
                            <input type="radio"
                                   name="answers[{{ $q->id }}]"
                                   value="{{ $s }}"
                                   class="sr-only scale-radio"
                                   {{ old("answers.{$q->id}") == $s ? 'checked' : '' }}
                                   {{ $q->is_required ? 'required' : '' }}>
                            <div class="scale-btn h-12 rounded-xl border-2 border-cream-deep
                                        flex items-center justify-center
                                        font-display text-[22px] font-semibold text-stone
                                        hover:border-olive hover:text-olive cursor-pointer
                                        transition-all">
                                {{ $s }}
                            </div>
                        </label>
                        @endfor
                    </div>
                    <div class="flex justify-between text-[10.5px] text-stone mt-1.5 font-light">
                        <span>Sangat Tidak Setuju</span>
                        <span>Sangat Setuju</span>
                    </div>
                </div>
                @endif

            </div>
            @endforeach
        </div>

        {{-- Submit --}}
        <div class="flex items-center justify-between mt-6 pt-5
                    border-t border-cream-deep">
            <a href="{{ route('member.questionnaires.index') }}"
               class="btn-outline text-sm px-5 py-2.5 rounded-lg">
                Batalkan
            </a>
            <button type="submit"
                    class="btn-primary text-sm px-8 py-2.5 rounded-lg">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M2.5 7l4 4 5-6" stroke="white"
                          stroke-width="1.5" stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
                Kirim Jawaban
            </button>
        </div>

        </form>
    </div>

    {{-- SIDEBAR --}}
    <div class="space-y-4">
        {{-- Progress --}}
        <div class="card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-3">
                Progress Pengisian
            </div>
            <div class="text-center mb-3">
                <div class="font-display text-[40px] font-semibold text-olive leading-none"
                     id="progressPct">0%</div>
                <div class="text-[12px] text-stone font-light mt-1">
                    <span id="progressAnswered">0</span>
                    dari {{ $questionnaire->questions->count() }} pertanyaan
                </div>
            </div>
            <div class="h-2 bg-cream-dark rounded-full overflow-hidden">
                <div id="progressBar"
                     class="h-full bg-olive rounded-full transition-all duration-300"
                     style="width:0%"></div>
            </div>
        </div>

        {{-- Info --}}
        <div class="card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-3">
                Informasi
            </div>
            <div class="space-y-2.5 text-[12.5px]">
                <div class="flex justify-between">
                    <span class="text-stone">Total Pertanyaan</span>
                    <span class="font-medium text-olive">
                        {{ $questionnaire->questions->count() }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone">Wajib Dijawab</span>
                    <span class="font-medium text-olive">
                        {{ $questionnaire->questions->where('is_required', true)->count() }}
                    </span>
                </div>
                @if ($questionnaire->closes_at)
                <div class="flex justify-between">
                    <span class="text-stone">Batas Waktu</span>
                    <span class="font-medium text-olive">
                        {{ $questionnaire->closes_at->format('d M Y') }}
                    </span>
                </div>
                @endif
                <div class="pt-2 border-t border-cream-deep text-[11px] text-stone font-light">
                    Jawaban hanya dapat dikirim satu kali. Pastikan semua jawaban sudah benar sebelum mengirim.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const total = {{ $questionnaire->questions->count() }};

    // ── Scale button styling ──────────────────────────────
    function updateScaleButtons() {
        document.querySelectorAll('.scale-radio').forEach(radio => {
            const btn = radio.nextElementSibling;
            if (!btn) return;
            if (radio.checked) {
                btn.classList.add('border-olive', 'bg-olive/[.06]', 'text-olive');
                btn.classList.remove('border-cream-deep', 'text-stone');
            } else {
                btn.classList.remove('border-olive', 'bg-olive/[.06]', 'text-olive');
                btn.classList.add('border-cream-deep', 'text-stone');
            }
        });
        updateProgress();
    }

    document.querySelectorAll('.scale-radio').forEach(r => {
        r.addEventListener('change', updateScaleButtons);
    });

    // ── Progress tracker ──────────────────────────────────
    function updateProgress() {
        let answered = 0;

        @foreach ($questionnaire->questions as $q)
        @if ($q->type === 'text')
        const t{{ $q->id }} = document.querySelector('[name="answers[{{ $q->id }}]"]');
        if (t{{ $q->id }}?.value?.trim()) answered++;
        @elseif ($q->type === 'radio' || $q->type === 'scale')
        if (document.querySelector('[name="answers[{{ $q->id }}]"]:checked')) answered++;
        @elseif ($q->type === 'checkbox')
        if (document.querySelector('[name="answers[{{ $q->id }}][]"]:checked')) answered++;
        @endif
        @endforeach

        const pct = total > 0 ? Math.round((answered / total) * 100) : 0;
        const bar = document.getElementById('progressBar');
        const pctEl = document.getElementById('progressPct');
        const answEl = document.getElementById('progressAnswered');

        if (bar)    bar.style.width = pct + '%';
        if (pctEl)  pctEl.textContent = pct + '%';
        if (answEl) answEl.textContent = answered;
    }

    // Listen semua input perubahan
    document.getElementById('questionForm')?.addEventListener('input', updateProgress);
    document.getElementById('questionForm')?.addEventListener('change', updateProgress);

    updateProgress();
    updateScaleButtons();
});
</script>
@endpush