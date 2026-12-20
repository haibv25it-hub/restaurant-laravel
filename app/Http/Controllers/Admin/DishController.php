<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDishRequest;
use App\Models\Category;
use App\Models\Dish;
use App\Models\DishImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DishController extends Controller
{
    public function index(Request $request): View
    {
        $query = Dish::query()->with(['category', 'primaryImage']);

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }
        if ($request->filled('is_available')) {
            $query->where('is_available', $request->boolean('is_available'));
        }
        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $dishes = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.dishes.index', compact('dishes', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.dishes.form', ['dish' => new Dish(), 'categories' => $categories]);
    }

    public function store(StoreDishRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_featured'] = $request->boolean('is_featured');

        DB::transaction(function () use ($request, $data) {
            $dish = Dish::create($data);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('dishes', 'public');
                    DishImage::create([
                        'dish_id' => $dish->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            } else {
                DishImage::create([
                    'dish_id' => $dish->id,
                    'image_path' => 'dishes/default-dish.jpg',
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        });

        return redirect()->route('admin.dishes.index')->with('success', 'Đã thêm món ăn mới.');
    }

    public function edit(Dish $dish): View
    {
        $dish->load('images');
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.dishes.form', compact('dish', 'categories'));
    }

    public function update(StoreDishRequest $request, Dish $dish): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], $dish->id);
        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured'] = $request->boolean('is_featured');

        DB::transaction(function () use ($request, $dish, $data) {
            $dish->update($data);

            if ($request->hasFile('images')) {
                $startOrder = (int) $dish->images()->max('sort_order') + 1;
                $hasPrimary = $dish->images()->where('is_primary', true)->exists();

                foreach ($request->file('images') as $i => $file) {
                    $path = $file->store('dishes', 'public');
                    DishImage::create([
                        'dish_id' => $dish->id,
                        'image_path' => $path,
                        'is_primary' => ! $hasPrimary && $i === 0,
                        'sort_order' => $startOrder + $i,
                    ]);
                }
            }
        });

        return redirect()->route('admin.dishes.index')->with('success', 'Đã cập nhật món ăn.');
    }

    public function destroy(Dish $dish): RedirectResponse
    {
        $dish->delete();

        return redirect()->route('admin.dishes.index')->with('success', 'Đã xóa mềm món ăn.');
    }

    public function restore(int $id): RedirectResponse
    {
        Dish::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('admin.dishes.index', ['trashed' => 1])->with('success', 'Đã khôi phục món ăn.');
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'mon-an';
        $slug = $base;
        $i = 1;

        while (Dish::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}