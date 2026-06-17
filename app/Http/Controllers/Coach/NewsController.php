<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::with('author')
                    ->orderBy('created_at', 'desc')
                    ->get();

        $stats = [
            'total'     => $news->count(),
            'published' => $news->where('is_published', true)->count(),
            'draft'     => $news->where('is_published', false)->count(),
        ];

        return view('coach.news.index', compact('news', 'stats'));
    }

    public function create(): View
    {
        return view('coach.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'    => ['required', 'string', 'max:200'],
            'content'  => ['required', 'string', 'min:20'],
            'category' => ['required', 'in:info,promo,event,tips'],
            'image'    => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif'],
        ], [
            'title.required'   => 'Judul berita wajib diisi.',
            'title.max'        => 'Judul maksimal 200 karakter.',
            'content.required' => 'Isi berita wajib diisi.',
            'content.min'      => 'Isi berita minimal 20 karakter.',
            'category.required'=> 'Kategori wajib dipilih.',
            'image.image'      => 'File harus berupa gambar.',
            'image.max'        => 'Ukuran gambar maksimal 2MB.',
        ]);

        $validated['user_id'] = auth()->id();

        // Handle image upload with optimization
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $validated['image'] = $this->processAndStoreImage($file);
        }

        // Dua tombol: "Simpan Draf" atau "Publish"
        if ($request->input('action') === 'publish') {
            $validated['is_published'] = true;
            $validated['published_at'] = now();
            $msg = 'Berita berhasil dipublikasikan.';
        } else {
            $validated['is_published'] = false;
            $msg = 'Berita berhasil disimpan sebagai draf.';
        }

        News::create($validated);

        return redirect()->route('coach.news.index')->with('success', $msg);
    }

    /**
     * Process and optimize image upload
     * Resize tanpa crop - mempertahankan gambar utuh
     */
    private function processAndStoreImage($file): string
    {
        // Initialize image manager
        $manager = new ImageManager(driver: new GdDriver());
        
        // Read image
        $image = $manager->read($file);
        
        // Resize to fit maksimal width 1200px, maintain aspect ratio (NO CROP)
        $maxWidth = 1200;
        
        // Resize width ke maksimal 1200px, height akan auto adjust maintain ratio
        if ($image->width() > $maxWidth) {
            $image->scaleDown(width: $maxWidth);
        }
        
        // Optimize quality and compress
        $image->toJpeg(quality: 85);
        
        // Generate filename
        $filename = 'news_' . time() . '_' . uniqid() . '.jpg';
        
        // Store in public disk
        Storage::disk('public')->put('news/' . $filename, $image->encode());
        
        return 'news/' . $filename;
    }

    public function edit(News $news): View
    {
        return view('coach.news.edit', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $request->validate([
            'title'    => ['required', 'string', 'max:200'],
            'content'  => ['required', 'string', 'min:20'],
            'category' => ['required', 'in:info,promo,event,tips'],
            'image'    => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif'],
        ], [
            'title.required'    => 'Judul berita wajib diisi.',
            'content.required'  => 'Isi berita wajib diisi.',
            'content.min'       => 'Isi berita minimal 20 karakter.',
            'category.required' => 'Kategori wajib dipilih.',
            'image.image'       => 'File harus berupa gambar.',
            'image.max'         => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Handle image upload with optimization
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
            $validated['image'] = $this->processAndStoreImage($request->file('image'));
        }

        if ($request->input('action') === 'publish' && ! $news->is_published) {
            $validated['is_published'] = true;
            $validated['published_at'] = now();
            $msg = 'Berita berhasil diperbarui dan dipublikasikan.';
        } elseif ($request->input('action') === 'draft' && $news->is_published) {
            $validated['is_published'] = false;
            $validated['published_at'] = null;
            $msg = 'Berita dikembalikan ke draf.';
        } else {
            $msg = 'Berita berhasil diperbarui.';
        }

        $news->update($validated);

        return redirect()->route('coach.news.index')->with('success', $msg);
    }

    public function toggle(News $news): RedirectResponse
    {
        $wasPublished = $news->is_published;

        $news->update([
            'is_published' => ! $wasPublished,
            'published_at' => ! $wasPublished ? now() : null,
        ]);

        $msg = $wasPublished
            ? "Berita \"{$news->title}\" disembunyikan."
            : "Berita \"{$news->title}\" berhasil dipublikasikan.";

        return back()->with('success', $msg);
    }

    public function destroy(News $news): RedirectResponse
    {
        $title = $news->title;
        $news->delete();

        return back()->with('success', "Berita \"{$title}\" berhasil dihapus.");
    }
}