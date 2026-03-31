<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CategoryController extends Controller
{
    // ─── Index ────────────────────────────────────────────────────────────────

    public function index()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('display_order')
            ->get();

        return Inertia::render('Admin/Categories/Index', [
            'categories' => $categories,
        ]);
    }

    // ─── Store ────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'parent_id'     => ['nullable', 'uuid', 'exists:categories,id'],
            'description'   => ['nullable', 'string'],
            'display_order' => ['integer', 'min:0'],
            'is_active'     => ['boolean'],
        ]);

        $data['slug']       = $this->uniqueSlug($data['name']);
        $data['created_at'] = now();

        Category::create($data);

        return back()->with('status', 'Catégorie créée.');
    }

    // ─── Update ───────────────────────────────────────────────────────────────

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'parent_id'     => ['nullable', 'uuid', 'exists:categories,id'],
            'description'   => ['nullable', 'string'],
            'display_order' => ['integer', 'min:0'],
            'is_active'     => ['boolean'],
        ]);

        if ($category->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
        }

        $category->update($data);

        return back()->with('status', 'Catégorie mise à jour.');
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────

    public function destroy(Category $category)
    {
        // Move children to grandparent (category's parent_id)
        Category::where('parent_id', $category->id)
            ->update(['parent_id' => $category->parent_id]);

        // Nullify products' category_id
        \App\Models\Product::where('category_id', $category->id)
            ->update(['category_id' => null]);

        $category->delete();

        return back()->with('status', 'Catégorie supprimée.');
    }

    // ─── Private helpers ──────────────────────────────────────────────────────

    private function uniqueSlug(string $name, ?string $excludeId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;

        while (true) {
            $query = Category::where('slug', $slug);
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
}
