@extends('layouts.dashboard')
@section('title', 'Buat Kuesioner — Klub Nuka')

@section('content')

<div class="flex items-center gap-3 mb-7">
    <a href="{{ route('coach.questionnaires.index') }}"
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
    <span class="font-display text-xl font-normal text-olive">Buat Kuesioner Baru</span>
</div>

<form method="POST" action="{{ route('coach.questionnaires.store') }}" id="mainForm">
@csrf

<div class="grid grid-cols-1 xl:grid-cols-[1fr_296px] gap-5 items-start">

    {{-- ── KIRI: Info + Builder --}}
    <div class="space-y-4">

        {{-- Info Kuesioner --}}
        <div class="card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-4">
                Informasi Kuesioner
            </div>
            <div class="space-y-4">
                <div>
                    <label class="f-label">
                        Judul Kuesioner <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Kuesioner Kepuasan Member Mei 2026"
                           class="form-input @error('title') border-red-400 @enderror"
                           required>
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="f-label">Deskripsi (Opsional)</label>
                    <textarea name="description" rows="2"
                              placeholder="Jelaskan tujuan kuesioner ini kepada member..."
                              class="form-input resize-none">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="f-label">Batas Waktu (Opsional)</label>
                    <input type="datetime-local" name="closes_at"
                           value="{{ old('closes_at') }}"
                           min="{{ now()->format('Y-m-d\TH:i') }}"
                           class="form-input">
                    <p class="mt-1 text-[10.5px] text-stone">
                        Kosongkan jika tidak ada batas waktu
                    </p>
                </div>
            </div>
        </div>

        {{-- Question Builder --}}
        <div class="card">
            <div class="flex justify-between items-center mb-5">
                <div class="text-[10.5px] font-bold uppercase tracking-[.09em] text-stone">
                    Daftar Pertanyaan
                </div>
                <span id="questionCounter"
                      class="text-[12px] text-stone font-light">
                    0 pertanyaan
                </span>
            </div>

            @error('questions')
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200
                            rounded-lg text-red-700 text-sm">
                    {{ $message }}
                </div>
            @enderror

            {{-- Container pertanyaan --}}
            <div id="questionsContainer" class="space-y-4 mb-5">
                {{-- Pertanyaan ditambahkan via JS --}}
            </div>

            {{-- Empty state --}}
            <div id="emptyState"
                 class="py-10 text-center border-2 border-dashed border-cream-deep
                        rounded-xl">
                <div class="text-[13px] text-stone font-light mb-3">
                    Belum ada pertanyaan
                </div>
                <button type="button" onclick="addQuestion()"
                        class="btn-primary text-sm px-5 py-2.5 rounded-lg">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <path d="M6.5 1.5v10M1.5 6.5h10" stroke="white"
                              stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    Tambah Pertanyaan Pertama
                </button>
            </div>

            {{-- Tombol tambah (muncul jika ada pertanyaan) --}}
            <div id="addBtnRow" class="hidden">
                <button type="button" onclick="addQuestion()"
                        class="w-full py-3 border-2 border-dashed border-cream-deep
                               rounded-xl text-[13px] text-stone font-light
                               hover:border-olive hover:text-olive transition-colors
                               flex items-center justify-center gap-2">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M7 1.5v11M1.5 7h11" stroke="currentColor"
                              stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    Tambah Pertanyaan
                </button>
            </div>
        </div>
    </div>

    {{-- ── KANAN: Aksi --}}
    <div class="space-y-4">

        {{-- Panduan tipe --}}
        <div class="card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-3">
                Tipe Pertanyaan
            </div>
            <div class="space-y-2.5">
                @foreach ([
                    ['T',  'text',     'Isian Teks',     'Jawaban bebas dari member'],
                    ['◉',  'radio',    'Pilihan Tunggal','Satu jawaban dari beberapa pilihan'],
                    ['☑',  'checkbox', 'Pilihan Ganda',  'Boleh memilih lebih dari satu'],
                    ['★',  'scale',    'Skala 1–5',      'Rating kepuasan atau persetujuan'],
                ] as [$ico, $val, $lbl, $desc])
                <div class="flex items-start gap-2.5">
                    <div class="w-7 h-7 bg-olive/[.07] rounded-[6px] flex items-center
                                justify-center text-[13px] text-olive shrink-0 mt-0.5">
                        {{ $ico }}
                    </div>
                    <div>
                        <div class="text-[12.5px] font-semibold text-olive">{{ $lbl }}</div>
                        <div class="text-[11px] text-stone font-light">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Aksi --}}
        <div class="card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-3">Publikasi</div>
            <div class="space-y-2.5">
                <button type="submit" name="action" value="activate"
                        class="w-full btn-primary justify-center py-3 rounded-lg text-sm">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <circle cx="6.5" cy="6.5" r="4.5"
                                stroke="white" stroke-width="1.3"/>
                        <path d="M4.5 6.5l1.5 1.5 2.5-2.5"
                              stroke="white" stroke-width="1.3"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Aktifkan Kuesioner
                </button>
                <button type="submit" name="action" value="draft"
                        class="w-full btn-outline justify-center py-3 rounded-lg text-sm">
                    Simpan sebagai Draf
                </button>
            </div>
            <p class="text-[10.5px] text-stone font-light mt-3 leading-relaxed">
                Kuesioner aktif langsung terlihat dan bisa diisi oleh seluruh member.
            </p>
        </div>
    </div>
</div>
</form>

@endsection

@push('scripts')
<script>
let questionIndex = 0;

function updateUI() {
    const container = document.getElementById('questionsContainer');
    const empty     = document.getElementById('emptyState');
    const addBtn    = document.getElementById('addBtnRow');
    const counter   = document.getElementById('questionCounter');
    const count     = container.querySelectorAll('.question-block').length;

    empty.classList.toggle('hidden', count > 0);
    addBtn.classList.toggle('hidden', count === 0);
    counter.textContent = count + ' pertanyaan';
}

function addQuestion() {
    const idx  = questionIndex++;
    const wrap = document.createElement('div');
    wrap.className = 'question-block bg-cream-dark rounded-xl p-4 border border-cream-deep';
    wrap.dataset.index = idx;

    wrap.innerHTML = `
    <div class="flex items-start justify-between gap-3 mb-3">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 bg-olive/[.08] rounded-[6px] flex items-center
                        justify-center text-[11px] font-bold text-olive shrink-0"
                 id="typeIcon_${idx}">T</div>
            <span class="text-[12px] font-semibold text-olive"
                  id="typeLabel_${idx}">Pertanyaan ${idx + 1}</span>
        </div>
        <button type="button" onclick="removeQuestion(this)"
                class="text-[11px] text-stone hover:text-red-700
                       transition-colors font-medium">
            Hapus
        </button>
    </div>

    <div class="space-y-3">
        {{-- Teks pertanyaan --}}
        <div>
            <label class="f-label text-[10px]">
                Teks Pertanyaan <span class="text-red-600">*</span>
            </label>
            <input type="text" name="questions[${idx}][text]"
                   placeholder="Tulis pertanyaan di sini..."
                   class="form-input bg-white text-[13px]"
                   required>
        </div>

        {{-- Tipe --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="f-label text-[10px]">Tipe Jawaban</label>
                <div class="relative">
                    <select name="questions[${idx}][type]"
                            class="form-select bg-white text-[13px] pr-8"
                            onchange="handleTypeChange(this, ${idx})">
                        <option value="text">Isian Teks</option>
                        <option value="radio">Pilihan Tunggal</option>
                        <option value="checkbox">Pilihan Ganda</option>
                        <option value="scale">Skala 1–5</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-2.5
                                flex items-center">
                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none">
                            <path d="M2 4l3.5 3.5L9 4" stroke="#9E9E8C"
                                  stroke-width="1.3" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2 cursor-pointer text-[12.5px]
                              text-muted font-light pb-3">
                    <input type="checkbox" name="questions[${idx}][required]"
                           checked class="accent-olive">
                    Wajib dijawab
                </label>
            </div>
        </div>

        {{-- Pilihan (untuk radio/checkbox) --}}
        <div id="optionsWrap_${idx}" class="hidden">
            <label class="f-label text-[10px]">Pilihan Jawaban</label>
            <div id="optionsList_${idx}" class="space-y-2 mb-2">
                <div class="flex gap-2">
                    <input type="text" name="questions[${idx}][options][]"
                           placeholder="Pilihan 1"
                           class="form-input bg-white text-[13px] flex-1">
                    <button type="button"
                            onclick="this.closest('.flex').remove()"
                            class="w-9 h-9 rounded-lg border border-cream-deep
                                   flex items-center justify-center
                                   hover:border-red-400 hover:bg-red-50
                                   transition-colors shrink-0">
                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none">
                            <path d="M2.5 5.5h6" stroke="#8B2635"
                                  stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                <div class="flex gap-2">
                    <input type="text" name="questions[${idx}][options][]"
                           placeholder="Pilihan 2"
                           class="form-input bg-white text-[13px] flex-1">
                    <button type="button"
                            onclick="this.closest('.flex').remove()"
                            class="w-9 h-9 rounded-lg border border-cream-deep
                                   flex items-center justify-center
                                   hover:border-red-400 hover:bg-red-50
                                   transition-colors shrink-0">
                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none">
                            <path d="M2.5 5.5h6" stroke="#8B2635"
                                  stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>
            <button type="button"
                    onclick="addOption(${idx})"
                    class="text-[12px] text-olive font-medium
                           hover:text-olive-mid transition-colors
                           flex items-center gap-1.5">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M6 2v8M2 6h8" stroke="currentColor"
                          stroke-width="1.3" stroke-linecap="round"/>
                </svg>
                Tambah Pilihan
            </button>
        </div>

        {{-- Preview skala --}}
        <div id="scalePreview_${idx}" class="hidden">
            <label class="f-label text-[10px]">Preview Tampilan Skala</label>
            <div class="flex gap-2">
                ${[1,2,3,4,5].map(n => `
                <div class="flex-1 h-10 bg-white border-2 border-cream-deep rounded-lg
                            flex items-center justify-center text-[14px] font-semibold
                            text-stone">${n}</div>`).join('')}
            </div>
            <div class="flex justify-between text-[10px] text-stone mt-1">
                <span>Sangat Tidak Setuju</span>
                <span>Sangat Setuju</span>
            </div>
        </div>
    </div>`;

    document.getElementById('questionsContainer').appendChild(wrap);
    updateUI();
    wrap.querySelector('input[type="text"]')?.focus();
}

function removeQuestion(btn) {
    btn.closest('.question-block').remove();
    updateUI();
}

const typeIcons  = { text:'T', radio:'◉', checkbox:'☑', scale:'★' };
const typeLabels = {
    text:'Isian Teks', radio:'Pilihan Tunggal',
    checkbox:'Pilihan Ganda', scale:'Skala 1–5'
};

function handleTypeChange(sel, idx) {
    const type = sel.value;
    const icon = document.getElementById('typeIcon_' + idx);
    if (icon) {
        icon.textContent = typeIcons[type] || 'T';
    }

    const optWrap    = document.getElementById('optionsWrap_' + idx);
    const scalePrev  = document.getElementById('scalePreview_' + idx);

    optWrap?.classList.toggle('hidden', ! ['radio','checkbox'].includes(type));
    scalePrev?.classList.toggle('hidden', type !== 'scale');
}

function addOption(idx) {
    const list = document.getElementById('optionsList_' + idx);
    if (!list) return;
    const count = list.children.length + 1;
    const row   = document.createElement('div');
    row.className = 'flex gap-2';
    row.innerHTML = `
        <input type="text" name="questions[${idx}][options][]"
               placeholder="Pilihan ${count}"
               class="form-input bg-white text-[13px] flex-1">
        <button type="button" onclick="this.closest('.flex').remove()"
                class="w-9 h-9 rounded-lg border border-cream-deep flex items-center
                       justify-center hover:border-red-400 hover:bg-red-50
                       transition-colors shrink-0">
            <svg width="11" height="11" viewBox="0 0 11 11" fill="none">
                <path d="M2.5 5.5h6" stroke="#8B2635"
                      stroke-width="1.3" stroke-linecap="round"/>
            </svg>
        </button>`;
    list.appendChild(row);
    row.querySelector('input')?.focus();
}

// Tambah satu pertanyaan default saat buka
addQuestion();
</script>
@endpush