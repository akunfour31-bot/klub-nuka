@extends('layouts.dashboard')
@section('title', 'Edit Berita — Klub Nuka')

@section('content')

<div class="flex justify-between items-center mb-7">
    <div class="flex items-center gap-3">
        <a href="{{ route('coach.news.index') }}"
           class="flex items-center gap-1.5 text-sm text-olive font-medium
                  hover:text-olive-mid transition-colors">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                <path d="M9 2L4 7l5 5" stroke="currentColor"
                      stroke-width="1.4" stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
            Berita
        </a>
        <span class="text-stone text-sm">/</span>
        <span class="font-display text-xl font-normal text-olive">
            Edit Berita
        </span>
    </div>
</div>

<form method="POST" action="{{ route('coach.news.update', $news) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-5 items-start">

    {{-- KIRI — Konten Utama --}}
    <div class="space-y-4">

        {{-- Judul --}}
        <div class="card">
            <div class="f-label mb-2">Judul Berita <span class="text-red-600">*</span></div>
            <input type="text" name="title"
                   value="{{ old('title', $news->title) }}"
                   placeholder="Tulis judul yang menarik dan informatif..."
                   maxlength="200"
                   class="form-input text-[16px] font-medium
                          @error('title') border-red-400 @enderror"
                   id="titleInput"
                   oninput="updateCount(this,'titleCount',200)"
                   required>
            <div class="flex justify-between mt-1.5">
                @error('title')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @else
                    <span></span>
                @enderror
                <span id="titleCount"
                      class="text-[11px] text-stone font-light">
                    0 / 200
                </span>
            </div>
        </div>

        {{-- Gambar/Poster --}}
        <div class="card">
            <div class="f-label mb-2">Gambar/Poster Berita</div>
            @if($news->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($news->image))
                <div class="mb-3">
                        <img src="{{ asset('storage/' . $news->image) }}" alt="Current image" class="max-h-48 rounded-lg"
                             loading="lazy" onerror="this.style.display='none'">
                    <p class="text-xs text-stone mt-2">Gambar saat ini</p>
                </div>
            @else
                <div class="mb-3 text-stone text-sm">No image</div>
            @endif
            <div class="relative border-2 border-dashed border-cream-deep rounded-lg p-4 text-center cursor-pointer
                        hover:border-olive hover:bg-cream-dark transition-all"
                 id="imageDropZone">
                <input type="file" name="image" id="imageInput" accept="image/*" class="hidden"
                       @error('image') class="border-red-400" @enderror>
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" class="mx-auto mb-2 text-olive/50">
                    <path d="M16 2v12m0 0l-4-4m4 4l4-4M4 14v10a2 2 0 002 2h16a2 2 0 002-2v-10" 
                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="text-sm text-olive font-medium mb-1">Klik atau drag gambar ke sini</div>
                <div class="text-xs text-stone">Format: JPG, PNG, GIF | Ukuran maksimal: 2MB</div>
                <div id="imagePreview" class="mt-3"></div>
            </div>
            @error('image')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Isi Berita --}}
        <div class="card">
            <div class="f-label mb-2">Isi Berita <span class="text-red-600">*</span></div>
            <textarea name="content" id="contentInput" rows="14"
                      placeholder="Tulis isi berita di sini. Tekan Enter untuk baris baru.&#10;&#10;Contoh:&#10;Halo member Klub Nuka yang berbahagia!&#10;&#10;Kami dengan bangga mengumumkan..."
                      class="form-input resize-none leading-relaxed
                             @error('content') border-red-400 @enderror"
                      oninput="updateCount(this,'contentCount',null)"
                      required>{{ old('content', $news->content) }}</textarea>
            <div class="flex justify-between mt-1.5">
                @error('content')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @else
                    <span class="text-[11px] text-stone font-light">
                        Tips: Tekan Enter 2× untuk paragraf baru
                    </span>
                @enderror
                <span id="contentCount"
                      class="text-[11px] text-stone font-light">
                    0 kata
                </span>
            </div>
        </div>

    </div>

    {{-- KANAN — Pengaturan --}}
    <div class="space-y-4">

        {{-- Kategori --}}
        <div class="card">
            <div class="f-label mb-3">Kategori <span class="text-red-600">*</span></div>
            <div class="space-y-2">
                @foreach ([
                    ['info',  'Informasi',     'Pengumuman & info umum', 'chip-green'],
                    ['tips',  'Tips Kesehatan','Edukasi & saran sehat',  'chip-teal'],
                    ['promo', 'Promosi',       'Penawaran & diskon',     'chip-yellow'],
                    ['event', 'Acara',         'Jadwal & kegiatan',      'chip-blue'],
                ] as [$val, $lbl, $desc, $color])
                <label class="flex items-center gap-3 p-3 rounded-lg border
                              border-cream-deep cursor-pointer
                              hover:border-olive hover:bg-cream-dark
                              transition-all has-[:checked]:border-olive
                              has-[:checked]:bg-olive/[.04]">
                    <input type="radio" name="category"
                           value="{{ $val }}"
                           class="accent-olive"
                           {{ old('category', $news->category) === $val ? 'checked' : '' }}>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[13px] font-medium text-olive">
                                {{ $lbl }}
                            </span>
                            <span class="chip {{ $color }} text-[10px]">
                                {{ $lbl }}
                            </span>
                        </div>
                        <div class="text-[11px] text-stone font-light mt-0.5">
                            {{ $desc }}
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
            @error('category')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Preview --}}
        <div class="card">
            <div class="f-label mb-3">Preview Singkat</div>
            <div class="bg-cream-dark rounded-lg p-3 border border-cream-deep">
                <div class="text-[12px] font-semibold text-olive mb-1.5
                            leading-snug" id="previewTitle">
                    Judul akan muncul di sini
                </div>
                <div class="text-[11px] text-muted font-light leading-relaxed"
                     id="previewExcerpt">
                    Cuplikan isi berita akan ditampilkan di sini setelah Anda
                    mulai mengetik...
                </div>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="card">
            <div class="f-label mb-3">Aksi</div>
            <div class="space-y-2.5">
                <button type="submit"
                        class="w-full btn-primary justify-center py-3 rounded-lg text-sm">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <circle cx="6.5" cy="6.5" r="4.5"
                                stroke="white" stroke-width="1.3"/>
                        <path d="M4.5 6.5l1.5 1.5 2.5-2.5"
                              stroke="white" stroke-width="1.3"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Update Berita
                </button>
                <a href="{{ route('coach.news.index') }}"
                   class="w-full btn-outline justify-center py-3 rounded-lg text-sm">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <path d="M9 2L4 7l5 5" stroke="currentColor"
                              stroke-width="1.3" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    Batal
                </a>
            </div>
        </div>

    </div>
</div>

</form>

<script>
function updateCount(el, countId, maxLength) {
    const count = el.value.length;
    const countEl = document.getElementById(countId);

    if (maxLength) {
        countEl.textContent = count + ' / ' + maxLength;
    } else {
        const wordCount = el.value.trim().split(/\s+/).filter(w => w.length > 0).length;
        countEl.textContent = wordCount + ' kata';
    }

    // Update preview
    if (el.id === 'titleInput') {
        document.getElementById('previewTitle').textContent = 
            el.value || 'Judul akan muncul di sini';
    } else if (el.id === 'contentInput') {
        const text = el.value.substring(0, 100);
        document.getElementById('previewExcerpt').textContent = 
            text || 'Cuplikan isi berita akan ditampilkan di sini setelah Anda mulai mengetik...';
    }
}

// Initialize counters on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCount(document.getElementById('titleInput'), 'titleCount', 200);
    updateCount(document.getElementById('contentInput'), 'contentCount', null);
    
    // Image upload handling
    const imageDropZone = document.getElementById('imageDropZone');
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    // Click to upload
    imageDropZone.addEventListener('click', () => imageInput.click());

    // Drag and drop
    imageDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        imageDropZone.classList.add('border-olive', 'bg-cream-dark');
    });

    imageDropZone.addEventListener('dragleave', () => {
        imageDropZone.classList.remove('border-olive', 'bg-cream-dark');
    });

    imageDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        imageDropZone.classList.remove('border-olive', 'bg-cream-dark');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            handleImageChange();
        }
    });

    // File input change
    imageInput.addEventListener('change', handleImageChange);

    function handleImageChange() {
        const file = imageInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" 
                         class="mx-auto max-h-48 rounded-lg">
                    <p class="text-xs text-stone mt-2">${file.name} (${(file.size / 1024).toFixed(2)} KB)</p>
                `;
            };
            reader.readAsDataURL(file);
        }
    }
});
</script>

@endsection
