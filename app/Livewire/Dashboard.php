<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Table;
use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Carbon;

class Dashboard extends Component
{
    public function render()
    {
        $today = Carbon::today();

        $data = [
            'tables_free'     => Table::where('status', 'libre')->count(),
            'tables_occupied' => Table::where('status', 'ocupada')->count(),
            'open_orders'     => Order::where('status', 'abierta')->count(),
            'today_sales'     => Payment::whereDate('paid_at', $today)->sum('amount'),
            'today_orders'    => Order::where('status', 'cerrada')->whereDate('closed_at', $today)->count(),
            'recent_orders'   => Order::with(['table', 'mesero'])
                                    ->where('status', 'abierta')
                                    ->orderByDesc('opened_at')
                                    ->take(5)
                                    ->get(),
        ];

        return view('livewire.dashboard', $data)
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
