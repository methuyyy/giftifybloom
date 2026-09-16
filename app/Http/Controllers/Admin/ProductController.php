<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images'])->latest();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('stok', '>', 0);
            } elseif ($request->status === 'habis') {
                $query->where('stok', 0);
            }
        }

        $products   = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('nama')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'harga'       => 'required|numeric|min:0',
            'harga_coret' => 'nullable|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'berat_gram'  => 'nullable|integer|min:0',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail'   => 'nullable|integer',
        ]);

        $validated['slug']   = Str::slug($validated['nama']) . '-' . Str::random(6);
        $validated['status'] = 'aktif';

        $product = Product::create($validated);

        // Simpan gambar
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $path        = $file->store('products', 'public');
                $isThumbnail = ($request->input('thumbnail', 0) == $i);

                ProductImage::create([
                    'product_id' => $product->id,
                    'url'        => $path,
                    'urutan'     => $isThumbnail ? 0 : $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $product->nama . '" berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('nama')->get();
        $product->load('images');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama'            => 'required|string|max:255',
            'category_id'     => 'required|exists:categories,id',
            'harga'           => 'required|numeric|min:0',
            'harga_coret'     => 'nullable|numeric|min:0',
            'stok'            => 'required|integer|min:0',
            'deskripsi'       => 'nullable|string',
            'berat_gram'      => 'nullable|integer|min:0',
            'images'          => 'nullable|array',
            'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail'       => 'nullable|integer',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'exists:product_images,id',
        ]);

        if ($product->nama !== $validated['nama']) {
            $validated['slug'] = Str::slug($validated['nama']) . '-' . Str::random(6);
        }

        $product->update($validated);

        // Hapus gambar yang dipilih
        if ($request->filled('delete_images')) {
            $toDelete = ProductImage::whereIn('id', $request->delete_images)
                ->where('product_id', $product->id)
                ->get();

            foreach ($toDelete as $img) {
                Storage::disk('public')->delete($img->url);
                $img->delete();
            }
        }

        // Tambah gambar baru
        if ($request->hasFile('images')) {
            $existingCount = $product->images()->count();

            foreach ($request->file('images') as $i => $file) {
                $path        = $file->store('products', 'public');
                $isThumbnail = ($request->input('thumbnail', -1) == ($existingCount + $i));

                ProductImage::create([
                    'product_id' => $product->id,
                    'url'        => $path,
                    'urutan'     => $isThumbnail ? 0 : $existingCount + $i + 1,
                ]);
            }
        }

        // Set thumbnail dari gambar existing (urutan = 0 berarti thumbnail utama)
        if ($request->filled('existing_thumbnail')) {
            // Geser semua urutan existing agar tidak ada yang 0
            $product->images()->where('urutan', 0)->increment('urutan', 100);
            $product->images()
                ->where('id', $request->existing_thumbnail)
                ->update(['urutan' => 0]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $product->nama . '" berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->url);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
