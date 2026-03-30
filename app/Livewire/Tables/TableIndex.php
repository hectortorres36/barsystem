<?php

namespace App\Livewire\Tables;

use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Livewire\Component;

class TableIndex extends Component
{
    public function openTable(Table $table): void
    {
        // Si la mesa ya tiene una orden abierta, simplemente ir a ella
        if ($table->activeOrder) {
            $this->redirect(route('orders.detail', $table->id));
            return;
        }

        // Mesa libre: crear nueva orden y marcarla ocupada
        Order::create([
            'table_id'  => $table->id,
            'user_id'   => auth()->id(),
            'status'    => 'abierta',
            'total'     => 0,
            'opened_at' => now(),
        ]);

        $table->update([
            'status'  => 'ocupada',
            'user_id' => auth()->id(),
        ]);

        $this->redirect(route('orders.detail', $table->id));
    }

    public function render()
    {
        $tables = Table::with(['mesero', 'activeOrder.items'])->orderBy('number')->get();

        return view('livewire.tables.table-index', compact('tables'))
            ->layout('layouts.app', ['title' => 'Mesas']);
    }
}
