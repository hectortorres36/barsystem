<div>
    {{-- Logo + título --}}
    <div class="flex items-center gap-5 mb-8">
        <svg viewBox="0 0 220 70" xmlns="http://www.w3.org/2000/svg" class="w-36 h-auto">
            <path d="M18 15 L18 55 M18 15 Q40 15 40 27 Q40 38 18 38 M30 38 L40 55"
                  stroke="#1e2937" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            <ellipse cx="62" cy="35" rx="13" ry="20" stroke="#1e2937" stroke-width="2.2" fill="none"/>
            <ellipse cx="100" cy="35" rx="13" ry="20" stroke="#1e2937" stroke-width="2.2" fill="none"/>
            <path d="M122 15 L122 55 M122 15 L144 15 M122 34 L140 34"
                  stroke="#1e2937" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            <text x="110" y="67" text-anchor="middle"
                  font-family="'Helvetica Neue', Helvetica, Arial, sans-serif"
                  font-weight="300" font-size="11" fill="#555" letter-spacing="7">GARDEN</text>
        </svg>
        <div class="border-l border-gray-300 pl-5">
            <h1 class="text-2xl font-bold text-gray-800 leading-tight">Dashboard</h1>
            <p class="text-sm text-gray-400">Resumen del día</p>
        </div>
    </div>

    <!-- Tarjetas resumen -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <div class="text-3xl font-bold text-green-600">{{ $tables_free }}</div>
            <div class="text-sm text-gray-500 mt-1">Mesas Libres</div>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <div class="text-3xl font-bold text-red-500">{{ $tables_occupied }}</div>
            <div class="text-sm text-gray-500 mt-1">Mesas Ocupadas</div>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <div class="text-3xl font-bold text-blue-600">{{ $open_orders }}</div>
            <div class="text-sm text-gray-500 mt-1">Órdenes Abiertas</div>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <div class="text-3xl font-bold text-purple-600">{{ $today_orders }}</div>
            <div class="text-sm text-gray-500 mt-1">Cuentas Hoy</div>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <div class="text-3xl font-bold text-yellow-600">${{ number_format($today_sales, 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">Ventas Hoy</div>
        </div>
    </div>

    <!-- Órdenes abiertas -->
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Órdenes Abiertas</h2>
        @if($recent_orders->isEmpty())
            <p class="text-gray-400 text-center py-4">No hay órdenes abiertas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-2">Mesa</th>
                            <th class="pb-2">Mesero</th>
                            <th class="pb-2">Abierta</th>
                            <th class="pb-2 text-right">Total</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_orders as $order)
                        <tr class="border-b last:border-0 hover:bg-gray-50">
                            <td class="py-2 font-medium">Mesa {{ $order->table->number }}</td>
                            <td class="py-2">{{ $order->mesero->name }}</td>
                            <td class="py-2 text-gray-500">{{ $order->opened_at->format('H:i') }}</td>
                            <td class="py-2 text-right font-semibold">${{ number_format($order->total, 2) }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('orders.detail', $order->table_id) }}"
                                   class="text-blue-600 hover:underline text-xs">Ver</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
