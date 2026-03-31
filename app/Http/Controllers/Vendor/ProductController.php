<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    // ─── Index ────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('vendor.store.create');
        }

        $products = Product::with(['category', 'coverImage'])
            ->where('store_id', $store->id)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Vendor/Products/Index', [
            'products' => $products,
        ]);
    }

    // ─── Create ───────────────────────────────────────────────────────────────

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('display_order')
            ->get(['id', 'name', 'parent_id']);

        return Inertia::render('Vendor/Products/Form', [
            'product'    => null,
            'categories' => $categories,
        ]);
    }

    // ─── Store ────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        $store = $request->user()->store;

        $data['store_id'] = $store->id;
        $data['slug']     = $this->uniqueSlug($data['name']);

        $product = Product::create($data);

        if (! empty($data['variants'])) {
            $this->syncVariants($product, $data['variants']);
        }

        return redirect()->route('vendor.products.edit', $product->id)
            ->with('status', 'Produit créé (Scollez en bas pour ajouter les images).');
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────

    public function edit(Request $request, Product $product)
    {
        $store = $request->user()->store;

        abort_if($product->store_id !== $store->id, 403);

        $product->load(['images', 'variants', 'category']);

        $categories = Category::where('is_active', true)
            ->orderBy('display_order')
            ->get(['id', 'name', 'parent_id']);

        return Inertia::render('Vendor/Products/Form', [
            'product'    => $product,
            'categories' => $categories,
        ]);
    }

    // ─── Update ───────────────────────────────────────────────────────────────

    public function update(Request $request, Product $product)
    {
        $store = $request->user()->store;

        abort_if($product->store_id !== $store->id, 403);

        $data = $this->validateProduct($request);

        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        $product->update($data);

        if (isset($data['variants'])) {
            $this->syncVariants($product, $data['variants']);
        }

        return back()->with('status', 'Produit mis à jour.');
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────

    public function destroy(Request $request, Product $product)
    {
        $store = $request->user()->store;

        abort_if($product->store_id !== $store->id, 403);

        // Delete associated images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->url);
            if ($image->url_webp) {
                Storage::disk('public')->delete($image->url_webp);
            }
        }

        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('status', 'Produit supprimé.');
    }

    // ─── Store Image ──────────────────────────────────────────────────────────

    public function storeImage(Request $request, Product $product)
    {
        $store = $request->user()->store;

        abort_if($product->store_id !== $store->id, 403);

        $request->validate([
            'image' => ['required', 'file', 'max:5120', 'mimes:jpeg,png,jpg,webp'],
        ]);

        $file      = $request->file('image');
        $name      = Str::uuid()->toString();
        $extension = $file->getClientOriginalExtension();
        $path      = $file->storeAs('products', $name . '.' . $extension, 'public');

        $webpPath = $this->convertToWebP(
            Storage::disk('public')->path($path),
            $name
        );

        $isCover = $product->images()->count() === 0;

        ProductImage::create([
            'product_id' => $product->id,
            'url'        => $path,
            'url_webp'   => $webpPath,
            'alt_text'   => $product->name,
            'position'   => $product->images()->max('position') + 1,
            'is_cover'   => $isCover,
        ]);

        return back()->with('status', 'Image ajoutée.');
    }

    // ─── Destroy Image ────────────────────────────────────────────────────────

    public function destroyImage(Request $request, Product $product, ProductImage $image)
    {
        $store = $request->user()->store;

        abort_if($product->store_id !== $store->id, 403);

        $wasCover = $image->is_cover;

        Storage::disk('public')->delete($image->url);
        if ($image->url_webp) {
            Storage::disk('public')->delete($image->url_webp);
        }

        $image->delete();

        if ($wasCover) {
            $next = $product->images()->orderBy('position')->first();
            if ($next) {
                $next->update(['is_cover' => true]);
            }
        }

        return back()->with('status', 'Image supprimée.');
    }

    // ─── Set Cover Image ──────────────────────────────────────────────────────

    public function setCoverImage(Request $request, Product $product, ProductImage $image)
    {
        $store = $request->user()->store;

        abort_if($product->store_id !== $store->id, 403);

        $product->images()->update(['is_cover' => false]);
        $image->update(['is_cover' => true]);

        return back()->with('status', 'Image de couverture définie.');
    }

    // ─── Private helpers ──────────────────────────────────────────────────────

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name'                => ['required', 'string', 'max:191'],
            'category_id'         => ['required', 'uuid', 'exists:categories,id'],
            'description'         => ['nullable', 'string'],
            'base_price'          => ['required', 'numeric', 'min:0'],
            'sale_price'          => ['nullable', 'numeric', 'min:0'],
            'currency'            => ['required', 'in:XOF,USD,EUR,GHS,NGN,KES,MAD,DZD,TND'],
            'stock_quantity'      => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'sku'                 => ['nullable', 'string', 'max:100'],
            'weight_grams'        => ['nullable', 'integer', 'min:0'],
            'is_handmade'         => ['boolean'],
            'origin_country'      => ['required', 'string', 'size:2'],
            'status'              => ['required', 'in:draft,active,archived'],
            'tags'                => ['nullable', 'array'],
            'tags.*'              => ['string', 'max:50'],
            'variants'            => ['nullable', 'array'],
        ]);
    }

    private function uniqueSlug(string $name, ?string $excludeId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;

        while (true) {
            $query = Product::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            if (! $query->exists()) {
                break;
            }
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $incomingIds = [];

        foreach ($variants as $variantData) {
            $id = $variantData['id'] ?? null;

            $payload = [
                'product_id'     => $product->id,
                'name'           => $variantData['name'] ?? '',
                'sku'            => $variantData['sku'] ?? null,
                'price_override' => $variantData['price_override'] ?? null,
                'stock_quantity' => $variantData['stock_quantity'] ?? 0,
                'attributes'     => $variantData['attributes'] ?? [],
                'is_active'      => $variantData['is_active'] ?? true,
            ];

            if ($id) {
                $variant = $product->variants()->find($id);
                if ($variant) {
                    $variant->update($payload);
                    $incomingIds[] = $id;
                }
            } else {
                $variant = $product->variants()->create($payload);
                $incomingIds[] = $variant->id;
            }
        }

        // Delete variants not in incoming list
        $product->variants()
            ->whereNotIn('id', $incomingIds)
            ->delete();
    }

    private function convertToWebP(string $sourcePath, string $name): ?string
    {
        try {
            $mime = mime_content_type($sourcePath);

            $image = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($sourcePath),
                'image/png'  => imagecreatefrompng($sourcePath),
                'image/webp' => imagecreatefromwebp($sourcePath),
                default      => null,
            };

            if (! $image) {
                return null;
            }

            $destPath = storage_path('app/public/products/' . $name . '.webp');

            imagewebp($image, $destPath, 85);
            imagedestroy($image);

            return 'products/' . $name . '.webp';
        } catch (\Throwable $e) {
            return null;
        }
    }
}
