<?php

namespace App\Livewire\Orders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Table;
use Livewire\Component;

class OrderDetail extends Component
{
    public Table $table;
    public ?Order $order = null;

    public string $searchProduct = '';
    public string $filterCategory = '';

    // Pago
    public bool $showPayModal  = false;
    public bool $showReceipt   = false;
    public array $receiptData  = [];
    public string $payMethod   = 'efectivo';
    public string $payAmount   = '';

    public function mount(Table $table): void
    {
        $this->table = $table;
        $this->order = $table->activeOrder;
    }

    public function addProduct(Product $product): void
    {
        if (!$this->order) return;

        $item = $this->order->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $this->order->items()->create([
                'product_id' => $product->id,
                'quantity'   => 1,
                'unit_price' => $product->price,
            ]);
        }

        $this->searchProduct = '';
        $this->syncOrder();
        $this->dispatch('product-added');
    }

    public function removeItem(OrderItem $item): void
    {
        if ($item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $item->delete();
        }

        $this->syncOrder();
    }

    public function deleteItem(OrderItem $item): void
    {
        $item->delete();
        $this->syncOrder();
    }

    public function saveNote(int $itemId, string $note): void
    {
        $item = OrderItem::find($itemId);
        if ($item && $item->order_id === $this->order?->id) {
            $item->update(['note' => trim($note) ?: null]);
        }
    }

    private function syncOrder(): void
    {
        // Releer items frescos desde DB (columna subtotal es generada/storedAs)
        $this->order->unsetRelation('items');
        $this->order->recalculateTotal();
        $this->order = $this->order->fresh();
    }

    public function openPayModal(): void
    {
        $this->payAmount = $this->order ? (string)$this->order->total : '';
        $this->showPayModal = true;
    }

    public function processPayment(): void
    {
        $this->validate([
            'payMethod' => 'required|in:efectivo,tarjeta,transferencia',
            'payAmount' => 'required|numeric|min:' . ($this->order?->total ?? 0),
        ], [
            'payAmount.min' => 'El monto debe ser al menos el total de la cuenta.',
        ]);

        $change = (float)$this->payAmount - $this->order->total;

        Payment::create([
            'order_id' => $this->order->id,
            'method'   => $this->payMethod,
            'amount'   => $this->payAmount,
            'change'   => $change,
            'user_id'  => auth()->id(),
            'paid_at'  => now(),
        ]);

        $this->order->update([
            'status'    => 'cerrada',
            'closed_at' => now(),
        ]);

        $this->table->update([
            'status'  => 'libre',
            'user_id' => null,
        ]);

        $this->showPayModal = false;

        $metodosLabel = [
            'efectivo'      => '💵 EFECTIVO',
            'tarjeta'       => '💳 TARJETA',
            'transferencia' => '📲 TRANSFERENCIA',
        ];

        $items = $this->order->items()->with('product')->get();
        $this->receiptData = [
            'mesa'      => $this->table->number,
            'mesero'    => auth()->user()->name,
            'fecha'     => now()->format('d/m/Y'),
            'hora'      => now()->format('H:i:s'),
            'items'     => $items->map(fn($i) => [
                'nombre'   => $i->product->name,
                'qty'      => $i->quantity,
                'precio'   => $i->unit_price,
                'subtotal' => $i->subtotal,
            ])->toArray(),
            'total'     => $this->order->total,
            'pagado'    => (float)$this->payAmount,
            'cambio'    => $change,
            'metodo'    => $metodosLabel[$this->payMethod] ?? strtoupper($this->payMethod),
        ];
        $this->showReceipt = true;
    }

    public function closeReceipt(): void
    {
        $this->showReceipt = false;
        $this->redirect(route('tables.index'));
    }

    public function render()
    {
        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->where('available', true)
            ->when($this->searchProduct, fn($q) => $q->where('name', 'like', "%{$this->searchProduct}%"))
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->orderBy('name')
            ->get();

        $items = $this->order?->items()->with('product.category')->get() ?? collect();

        return view('livewire.orders.order-detail', compact('products', 'categories', 'items'))
            ->layout('layouts.app', ['title' => 'Mesa ' . $this->table->number]);
    }
}
