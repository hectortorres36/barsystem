<?php

namespace App\Livewire\Closings;

use App\Models\DayClosing;
use App\Models\Order;
use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Carbon;

class DayClosingIndex extends Component
{
    public bool $showConfirm = false;
    public string $notes = '';

    public function openConfirm(): void
    {
        $this->showConfirm = true;
    }

    public function closeDay(): void
    {
        $today = Carbon::today();

        if (DayClosing::whereDate('date', $today)->exists()) {
            session()->flash('error', 'El día de hoy ya fue cerrado.');
            $this->showConfirm = false;
            return;
        }

        $payments = Payment::whereDate('paid_at', $today)->get();

        DayClosing::create([
            'date'           => $today,
            'total_sales'    => $payments->sum('amount'),
            'total_orders'   => Order::where('status', 'cerrada')->whereDate('closed_at', $today)->count(),
            'cash_total'     => $payments->where('method', 'efectivo')->sum('amount'),
            'card_total'     => $payments->where('method', 'tarjeta')->sum('amount'),
            'transfer_total' => $payments->where('method', 'transferencia')->sum('amount'),
            'notes'          => $this->notes,
            'user_id'        => auth()->id(),
            'closed_at'      => now(),
        ]);

        session()->flash('success', 'Cierre del día registrado exitosamente.');
        $this->showConfirm = false;
        $this->notes = '';
    }

    public function render()
    {
        $today = Carbon::today();

        $todayPayments = Payment::whereDate('paid_at', $today)->get();

        $summary = [
            'total_sales'    => $todayPayments->sum('amount'),
            'total_orders'   => Order::where('status', 'cerrada')->whereDate('closed_at', $today)->count(),
            'cash_total'     => $todayPayments->where('method', 'efectivo')->sum('amount'),
            'card_total'     => $todayPayments->where('method', 'tarjeta')->sum('amount'),
            'transfer_total' => $todayPayments->where('method', 'transferencia')->sum('amount'),
            'already_closed' => DayClosing::whereDate('date', $today)->exists(),
        ];

        $history = DayClosing::with('user')->orderByDesc('date')->take(30)->get();

        return view('livewire.closings.day-closing-index', compact('summary', 'history'))
            ->layout('layouts.app', ['title' => 'Cierre del Día']);
    }
}
