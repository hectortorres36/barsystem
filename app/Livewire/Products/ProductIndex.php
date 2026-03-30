<?php

namespace App\Livewire\Products;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterCategory = '';
    public bool $showModal = false;

    public ?int $editingId = null;
    public string $name = '';
    public string $description = '';
    public string $price = '';
    public string $stock = '';
    public bool $available = true;
    public string $category_id = '';

    protected array $rules = [
        'name'        => 'required|string|max:100',
        'description' => 'nullable|string',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'available'   => 'boolean',
        'category_id' => 'required|exists:categories,id',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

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
        $this->price       = $product->price;
        $this->stock       = $product->stock;
        $this->available   = $product->available;
        $this->category_id = $product->category_id;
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
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->orderBy('name')
            ->paginate(10);

        $categories = Category::orderBy('name')->get();

        return view('livewire.products.product-index', compact('products', 'categories'))
            ->layout('layouts.app', ['title' => 'Productos']);
    }
}
