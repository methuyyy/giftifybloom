<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ScopesToStore;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class ProductController extends Controller
{
    use ScopesToStore;

    private const MAX_IMAGES = 5;

    public function index(Request $request)
    {
        $query = Product::with(['category', 'images'])->latest();
        $this->scopeToStore($query);

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('status', 'aktif')->where('stok', '>', 0);
            } elseif ($request->status === 'habis') {
                $query->where('status', '!=', 'nonaktif')->where('stok', 0);
            } elseif ($request->status === 'nonaktif') {
                $query->where('status', 'nonaktif');
            } elseif ($request->status === 'pending') {
                $query->where('status', 'pending');
            }
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = $this->scopeToStore(Category::query())->orderBy('nama')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = $this->scopeToStore(Category::query())->orderBy('nama')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'category_id' => ['required', $this->categoryExistsRule()],
            'harga' => 'required|numeric|min:0',
            'harga_coret' => 'nullable|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'berat_gram' => 'nullable|integer|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['nama']).'-'.Str::random(6);
        $validated['status'] = 'aktif';
        $validated['store_id'] = $this->currentStoreId();

        $product = Product::create($validated);

        // Simpan gambar
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $path = $file->store('products', 'public');
                $isThumbnail = ($request->input('thumbnail', 0) == $i);

                ProductImage::create([
                    'product_id' => $product->id,
                    'url' => $path,
                    'urutan' => $isThumbnail ? 0 : $i + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "'.$product->nama.'" berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $this->ensureOwnedByStore($product);

        $categories = $this->scopeToStore(Category::query())->orderBy('nama')->get();
        $product->load('images');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->ensureOwnedByStore($product);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'category_id' => ['required', $this->categoryExistsRule()],
            'harga' => 'required|numeric|min:0',
            'harga_coret' => 'nullable|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'berat_gram' => 'nullable|integer|min:0',
        ]);

        if ($product->nama !== $validated['nama']) {
            $validated['slug'] = Str::slug($validated['nama']).'-'.Str::random(6);
        }

        $product->update($validated);

        $message = 'Produk "'.$product->nama.'" berhasil diperbarui.';

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->route('admin.products.index')->with('success', $message);
    }

    public function storeImage(Request $request, Product $product): JsonResponse
    {
        $this->ensureOwnedByStore($product);

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($product->images()->count() >= self::MAX_IMAGES) {
            return response()->json([
                'message' => 'Maksimal '.self::MAX_IMAGES.' foto per produk.',
            ], 422);
        }

        $isFirst = ! $product->images()->exists();
        $path = $request->file('image')->store('products', 'public');

        $image = ProductImage::create([
            'product_id' => $product->id,
            'url' => $path,
            'urutan' => $isFirst ? 0 : max((int) $product->images()->max('urutan') + 1, 1),
        ]);

        return response()->json([
            'success' => true,
            'image' => $this->serializeImage($image),
        ]);
    }

    public function replaceImage(Request $request, Product $product, ProductImage $image): JsonResponse
    {
        $this->ensureOwnedByStore($product);
        abort_unless((int) $image->product_id === $product->id, 404);

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $oldPath = $image->url;
        $newPath = $request->file('image')->store('products', 'public');

        $image->update(['url' => $newPath]);
        Storage::disk('public')->delete($oldPath);

        return response()->json([
            'success' => true,
            'image' => $this->serializeImage($image),
        ]);
    }

    public function setThumbnail(Product $product, ProductImage $image): JsonResponse
    {
        $this->ensureOwnedByStore($product);
        abort_unless((int) $image->product_id === $product->id, 404);

        $product->images()
            ->where('id', '!=', $image->getKey())
            ->where('urutan', 0)
            ->increment('urutan', 100);

        $image->update(['urutan' => 0]);

        return response()->json([
            'success' => true,
            'thumbnail_id' => $image->id,
        ]);
    }

    public function destroyImage(Product $product, ProductImage $image): JsonResponse
    {
        $this->ensureOwnedByStore($product);
        abort_unless((int) $image->product_id === $product->id, 404);

        $wasThumbnail = (int) $image->urutan === 0;

        Storage::disk('public')->delete($image->url);
        $image->delete();

        if ($wasThumbnail) {
            $product->images()->orderBy('urutan')->first()?->update(['urutan' => 0]);
        }

        return response()->json([
            'success' => true,
            'thumbnail_id' => $product->images()->where('urutan', 0)->value('id'),
        ]);
    }

    /**
     * @return array{id: int, url: string, is_thumbnail: bool}
     */
    private function serializeImage(ProductImage $image): array
    {
        return [
            'id' => $image->id,
            'url' => Storage::url($image->url),
            'is_thumbnail' => (int) $image->urutan === 0,
        ];
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->ensureOwnedByStore($product);

        $result = DB::transaction(function () use ($product): array {
            $lockedProduct = Product::query()
                ->whereKey($product->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProduct->orderItems()->exists() || $lockedProduct->reviews()->exists()) {
                $lockedProduct->update(['status' => 'nonaktif']);

                return [
                    'archived' => true,
                    'name' => $lockedProduct->nama,
                    'image_paths' => [],
                ];
            }

            $imagePaths = $lockedProduct->images()->pluck('url')->all();
            $lockedProduct->delete();

            return [
                'archived' => false,
                'name' => $lockedProduct->nama,
                'image_paths' => $imagePaths,
            ];
        });

        if ($result['archived']) {
            $indexRoute = request()->routeIs('super_admin.products.destroy')
                ? 'super_admin.products.index'
                : 'admin.products.index';

            return redirect()->route($indexRoute)->with(
                'warning',
                'Produk "'.$result['name'].'" memiliki riwayat pesanan atau ulasan, jadi produk diarsipkan dan tidak ditampilkan di toko.'
            );
        }

        foreach ($result['image_paths'] as $imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        $indexRoute = request()->routeIs('super_admin.products.destroy')
            ? 'super_admin.products.index'
            : 'admin.products.index';

        return redirect()->route($indexRoute)
            ->with('success', 'Produk "'.$result['name'].'" berhasil dihapus.');
    }

    public function updateStatus(Request $request, Product $product): RedirectResponse
    {
        $this->ensureOwnedByStore($product);

        $validated = $request->validate([
            'status' => 'required|in:aktif,pending,nonaktif',
        ]);

        $product->update(['status' => $validated['status']]);

        $labels = [
            'aktif' => 'diaktifkan',
            'pending' => 'dijadikan pending',
            'nonaktif' => 'diarsipkan',
        ];

        return back()->with('success', 'Produk "'.$product->nama.'" berhasil '.$labels[$validated['status']].'.');
    }

    /**
     * Rule "exists" untuk kategori, dibatasi ke toko admin.
     */
    private function categoryExistsRule(): Exists
    {
        $rule = Rule::exists('categories', 'id');
        $storeId = $this->currentStoreId();

        if ($storeId !== null) {
            $rule->where('store_id', $storeId);
        }

        return $rule;
    }
}
