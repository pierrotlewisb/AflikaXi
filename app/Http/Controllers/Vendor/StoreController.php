<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class StoreController extends Controller
{
    // ─── Onboarding ───────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        if ($request->user()->store) {
            return redirect()->route('vendor.kyc');
        }

        return Inertia::render('Vendor/CreateStore');
    }

    public function store(Request $request)
    {
        if ($request->user()->store) {
            return redirect()->route('vendor.kyc');
        }

        $validated = $request->validate([
            'name'            => 'required|string|max:150',
            'description'     => 'nullable|string|max:1000',
            'country_code'    => 'required|string|size:2',
            'city'            => 'required|string|max:100',
            'phone_contact'   => 'required|string|max:20',
            'email_contact'   => 'nullable|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        $slug = Str::slug($validated['name']);
        $base = $slug;
        $i    = 1;
        while (Store::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        Store::create([
            ...$validated,
            'owner_id' => $request->user()->id,
            'slug'     => $slug,
            'status'   => 'pending',
        ]);

        $request->user()->update(['role' => 'vendor']);

        return redirect()->route('vendor.kyc')->with('status', 'store-created');
    }

    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function dashboard(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('vendor.store.create');
        }

        $storeId = $store->id;

        $totalRevenue = OrderItem::where('store_id', $storeId)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->sum('subtotal');

        $totalOrders = OrderItem::where('store_id', $storeId)
            ->distinct('order_id')
            ->count('order_id');

        $pendingOrders = OrderItem::where('store_id', $storeId)
            ->where('status', 'pending')
            ->distinct('order_id')
            ->count('order_id');

        $totalProducts  = $store->products()->count();
        $activeProducts = $store->products()->where('status', 'active')->count();

        $recentOrders = OrderItem::with(['order.buyer'])
            ->where('store_id', $storeId)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn ($item) => [
                'id'           => $item->id,
                'order_number' => $item->order->order_number,
                'product_name' => $item->product_name_snapshot,
                'quantity'     => $item->quantity,
                'subtotal'     => (float) $item->subtotal,
                'status'       => $item->status,
                'buyer_name'   => $item->order->buyer->full_name ?? 'N/A',
                'created_at'   => $item->created_at?->toDateString(),
            ]);

        $topProducts = $store->products()
            ->with('coverImage')
            ->orderByDesc('view_count')
            ->orderByDesc('rating_count')
            ->limit(5)
            ->get(['id', 'name', 'slug', 'base_price', 'sale_price', 'currency',
                   'stock_quantity', 'status', 'view_count', 'rating_avg', 'rating_count']);

                //    dd($store->load('kyc'));
        return Inertia::render('Vendor/Dashboard', [
            'store' => $store->load('kyc'),
            'stats' => [
                'total_revenue'   => (float) $totalRevenue,
                'total_orders'    => $totalOrders,
                'pending_orders'  => $pendingOrders,
                'total_products'  => $totalProducts,
                'active_products' => $activeProducts,
            ],
            'recent_orders' => $recentOrders,
            'top_products'  => $topProducts,
        ]);
    }

    // ─── Édition boutique ─────────────────────────────────────────────────────

    public function edit(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('vendor.store.create');
        }

        return Inertia::render('Vendor/StoreEdit', ['store' => $store]);
    }

    public function update(Request $request)
    {
        $store = $request->user()->store;
        abort_if(! $store, 404);

        $validated = $request->validate([
            'name'            => 'required|string|max:150',
            'description'     => 'nullable|string|max:1000',
            'country_code'    => 'required|string|size:2',
            'city'            => 'required|string|max:100',
            'phone_contact'   => 'required|string|max:20',
            'email_contact'   => 'nullable|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        $store->update($validated);

        return back()->with('status', 'store-updated');
    }

    public function updateLogo(Request $request)
    {
        $request->validate(['logo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048']);

        $store = $request->user()->store;
        abort_if(! $store, 404);

        if ($store->logo_url) {
            Storage::disk('public')->delete($store->logo_url);
        }

        $path = $this->convertToWebP($request->file('logo'), 'stores/logos');
        $store->update(['logo_url' => $path]);

        return back()->with('status', 'store-logo-updated');
    }

    public function updateBanner(Request $request)
    {
        $request->validate(['banner' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120']);

        $store = $request->user()->store;
        abort_if(! $store, 404);

        if ($store->banner_url) {
            Storage::disk('public')->delete($store->banner_url);
        }

        $path = $this->convertToWebP($request->file('banner'), 'stores/banners');
        $store->update(['banner_url' => $path]);

        return back()->with('status', 'store-banner-updated');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    // private function convertToWebP($file, string $folder): string
    // {
    //     $uuid  = Str::uuid();
    //     $mime  = $file->getMimeType();

    //     $image = match ($mime) {
    //         'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
    //         'image/png'  => imagecreatefrompng($file->getRealPath()),
    //         'image/webp' => imagecreatefromwebp($file->getRealPath()),
    //         default      => null,
    //     };

    //     if (! $image) {
    //         return $file->store($folder, 'public');
    //     }

    //     $relative = "{$folder}/{$uuid}.webp";
    //     $fullPath = storage_path("app/public/{$relative}");

    //     @mkdir(dirname($fullPath), 0755, true);
    //     imagewebp($image, $fullPath, 85);
    //     imagedestroy($image);

    //     return $relative;
    // }
    private function convertToWebP($file, string $folder): string
{
    $uuid = Str::uuid();
    $mime = $file->getMimeType();

    $image = match ($mime) {
        'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
        'image/png'  => imagecreatefrompng($file->getRealPath()),
        'image/webp' => imagecreatefromwebp($file->getRealPath()),
        default      => null,
    };

    if (! $image) {
        return $file->store($folder, 'public');
    }

    // 🔥 FIX 1 : convertir en truecolor (corrige ton erreur)
    if (!imageistruecolor($image)) {
        $trueColor = imagecreatetruecolor(imagesx($image), imagesy($image));

        // gérer transparence PNG
        imagealphablending($trueColor, false);
        imagesavealpha($trueColor, true);

        imagecopy($trueColor, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
        imagedestroy($image);
        $image = $trueColor;
    }

    // 🔥 FIX 2 : préserver transparence
    imagealphablending($image, true);
    imagesavealpha($image, true);

    $relative = "{$folder}/{$uuid}.webp";
    $fullPath = storage_path("app/public/{$relative}");

    if (!is_dir(dirname($fullPath))) {
        mkdir(dirname($fullPath), 0755, true);
    }

    // 🔥 FIX 3 : fallback si échec
    if (!imagewebp($image, $fullPath, 85)) {
        imagedestroy($image);
        return $file->store($folder, 'public');
    }

    imagedestroy($image);

    return $relative;
}
}
