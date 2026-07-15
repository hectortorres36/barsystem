<?php

namespace App\Livewire\Products;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithPagination;

    public string $search         = '';
    public string $filterCategory = '';
    public string $filterType     = '';   // 'comida' | 'bebida' | ''

    public bool   $showModal  = false;
    public ?int   $editingId  = null;
    public string $name        = '';
    public string $description = '';
    public string $price       = '';
    public string $stock       = '';
    public bool   $available   = true;
    public string $category_id = '';

    protected array $rules = [
        'name'        => 'required|string|max:100',
        'description' => 'nullable|string',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'available'   => 'boolean',
        'category_id' => 'required|exists:categories,id',
    ];

    public function updatingSearch(): void        { $this->resetPage(); }
    public function updatingFilterCategory(): void { $this->resetPage(); }
    public function updatingFilterType(): void     { $this->resetPage(); $this->filterCategory = ''; }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'description', 'price', 'stock', 'category_id']);
        $this->available = true;
        $this->showModal = true;
    }

    public function openEdit(Product $product): void
    {
        $this->editingId   = $product->id;
        $this->name        = $product->name;
        $this->description = $product->description ?? '';
        $this->price       = (string)$product->price;
        $this->stock       = (string)$product->stock;
        $this->available   = $product->available;
        $this->category_id = (string)$product->category_id;
        $this->showModal   = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'available'   => $this->available,
            'category_id' => $this->category_id,
        ];

        if ($this->editingId) {
            Product::find($this->editingId)->update($data);
            session()->flash('success', 'Producto actualizado.');
        } else {
            Product::create($data);
            session()->flash('success', 'Producto creado.');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'description', 'price', 'stock', 'category_id']);
        $this->available = true;
    }

    public function toggleAvailable(Product $product): void
    {
        $product->update(['available' => !$product->available]);
    }

    public function delete(Product $product): void
    {
        $product->delete();
        session()->flash('success', 'Producto eliminado.');
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search,         fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->when($this->filterType,     fn($q) => $q->whereHas('category', fn($c) => $c->where('type', $this->filterType)))
            ->orderBy('category_id')
            ->orderBy('name')
            ->paginate(20);

        $categories = Category::orderBy('name')
            ->when($this->filterType, fn($q) => $q->where('type', $this->filterType))
            ->get();

        $allCategories = Category::orderBy('name')->get();

        // Contadores para stats
        $totalAll       = Product::count();
        $totalAvailable = Product::where('available', true)->count();

        return view('livewire.products.product-index',
            compact('products', 'categories', 'allCategories', 'totalAll', 'totalAvailable'))
            ->layout('layouts.app', ['title' => 'Menú — Productos']);
    }
}
