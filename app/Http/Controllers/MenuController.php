<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class MenuController extends Controller
{
    private const CATEGORIES = ['Makanan', 'Minuman', 'Dessert'];

    public function index(): View
    {
        return view('admin.menus.index', [
            'menus' => Menu::query()->latest('created_at')->get(),
        ]);
    }

    public function publicIndex(Request $request): View
    {
        $query = Menu::query()->latest('created_at');
        $category = $request->query('kategori');
        $search = trim((string) $request->query('q', ''));

        if (in_array($category, self::CATEGORIES, true)) {
            $query->where('kategori', $category);
        } else {
            $category = '';
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_menu', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        return view('public.menus.index', [
            'menus' => $query->get(),
            'categories' => self::CATEGORIES,
            'selectedCategory' => $category,
            'search' => $search,
        ]);
    }

    public function publicShow(Menu $menu): View
    {
        return view('public.menus.show', compact('menu'));
    }

    public function create(): View
    {
        return view('admin.menus.create', ['categories' => self::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $validated['gambar'] = $request->hasFile('gambar')
            ? $this->storePublicImage($request->file('gambar'))
            : null;

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Data menu berhasil ditambahkan.');
    }

    public function show(Menu $menu): View
    {
        return view('admin.menus.show', compact('menu'));
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $oldImage = $menu->gambar;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storePublicImage($request->file('gambar'));
        } else {
            unset($validated['gambar']);
        }

        $menu->update($validated);

        if (isset($validated['gambar']) && $oldImage) {
            $this->deletePublicImage($oldImage);
        }

        return redirect()->route('admin.menus.edit', $menu)
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $image = $menu->gambar;
        $menu->delete();

        if ($image) {
            $this->deletePublicImage($image);
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Data menu berhasil dihapus.');
    }

    public function exportPdf()
    {
        $menus = Menu::query()->orderBy('kategori')->orderBy('nama_menu')->get();

        return Pdf::loadView('admin.menus.pdf', compact('menus'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-menu-restoran.pdf');
    }

    private function rules(): array
    {
        return [
            'nama_menu' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:'.implode(',', self::CATEGORIES)],
            'harga' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max' => 'Nama menu maksimal 150 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori harus Makanan, Minuman, atau Dessert.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'deskripsi.max' => 'Deskripsi maksimal 2000 karakter.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function storePublicImage(UploadedFile $file): string
    {
        $path = $file->store('menus', 'public');
        $publicPath = public_path('storage/'.$path);
        $directory = dirname($publicPath);

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            Storage::disk('public')->delete($path);
            throw new RuntimeException('Tidak dapat membuat direktori gambar publik.');
        }

        if (file_put_contents($publicPath, Storage::disk('public')->get($path)) === false) {
            Storage::disk('public')->delete($path);
            throw new RuntimeException('Tidak dapat menyalin gambar ke direktori publik.');
        }

        return $path;
    }

    private function deletePublicImage(string $path): void
    {
        Storage::disk('public')->delete($path);

        $publicPath = public_path('storage/'.$path);
        if (is_file($publicPath) && !unlink($publicPath)) {
            throw new RuntimeException('Tidak dapat menghapus gambar publik.');
        }
    }
}
