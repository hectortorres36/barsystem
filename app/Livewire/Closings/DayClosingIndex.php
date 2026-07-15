<?php

namespace App\Livewire\Closings;

use App\Models\DayClosing;
use App\Models\Order;
use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Carbon;

class DayClosingIndex extends Component
{
    public bool   $showConfirm  = false;
    public string $notes        = '';

    // Campo para ingresar el total del POS físico del banco (tarjeta)
    public string $bankCardAmount = '';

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
        $this->notes       = '';
    }

    public function render()
    {
        $today        = Carbon::today();
        $todayPayments = Payment::with(['order.table', 'user'])
            ->whereDate('paid_at', $today)
            ->orderBy('paid_at')
            ->get();

        $summary = [
            'total_sales'      => $todayPayments->sum('amount'),
            'total_orders'     => $todayPayments->count(),
            'avg_ticket'       => $todayPayments->count() > 0
                                    ? $todayPayments->sum('amount') / $todayPayments->count()
                                    : 0,
            // Efectivo
            'cash_total'       => $todayPayments->where('method', 'efectivo')->sum('amount'),
            'cash_count'       => $todayPayments->where('method', 'efectivo')->count(),
            // Tarjeta
            'card_total'       => $todayPayments->where('method', 'tarjeta')->sum('amount'),
            'card_count'       => $todayPayments->where('method', 'tarjeta')->count(),
            // Transferencia
            'transfer_total'   => $todayPayments->where('method', 'transferencia')->sum('amount'),
            'transfer_count'   => $todayPayments->where('method', 'transferencia')->count(),
            // Estado cierre
            'already_closed'   => DayClosing::whereDate('date', $today)->exists(),
        ];

        // Diferencia con POS bancario (tarjeta)
        $bankDiff = null;
        if ($this->bankCardAmount !== '' && is_numeric($this->bankCardAmount)) {
            $bankDiff = (float)$this->bankCardAmount - $summary['card_total'];
        }

        $history = DayClosing::with('user')->orderByDesc('date')->take(30)->get();

        return view('livewire.closings.day-closing-index',
            compact('summary', 'history', 'todayPayments', 'bankDiff'))
            ->layout('layouts.app', ['title' => 'Cierre del Día']);
    }
}
