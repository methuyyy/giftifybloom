<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::withCount('products');
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            });
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('is_aktif', $status === 'aktif');
        }

        $categories = $query->orderBy('nama')->paginate(15)->withQueryString();
        $totalCategories = Category::count();
        $activeCategories = Category::where('is_aktif', true)->count();

        return view('admin.categories.manage', compact(
            'categories',
            'totalCategories',
            'activeCategories'
        ));
    }

    public function create(): RedirectResponse
    {
        // Redirect ke index — form sekarang ada di modal
        return redirect()->route('admin.categories.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:categories,nama'],
            'icon' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'is_aktif' => ['required', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['nama']).'-'.Str::random(5);

        $category = Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori "'.$category->nama.'" berhasil ditambahkan.');
    }

    public function edit(Category $category): RedirectResponse
    {
        // Redirect ke index — edit sekarang ada di modal
        return redirect()->route('admin.categories.index');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('categories', 'nama')->ignore($category->id)],
            'icon' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string|max:500',
            'is_aktif' => ['required', 'boolean'],
        ]);

        if ($category->nama !== $validated['nama']) {
            $validated['slug'] = Str::slug($validated['nama']).'-'.Str::random(5);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori "'.$category->nama.'" berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori "'.$category->nama.'" tidak bisa dihapus karena masih memiliki produk.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
