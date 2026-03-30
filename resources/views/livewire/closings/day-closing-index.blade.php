<div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Cierre del Día</h1>

    <!-- Resumen del día -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-700">
                Resumen de hoy — {{ now()->format('d/m/Y') }}
            </h2>
            @if(!$summary['already_closed'])
                <button wire:click="openConfirm"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">
                    🔒 Cerrar Día
                </button>
            @else
                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm font-semibold">
                    ✅ Día Cerrado
                </span>
            @endif
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-blue-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-blue-800">{{ $summary['total_orders'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Cuentas cerradas</div>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-green-700">${{ number_format($summary['total_sales'], 2) }}</div>
                <div class="text-xs text-gray-500 mt-1">Total ventas</div>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <div class="text-xl font-bold text-yellow-700">${{ number_format($summary['cash_total'], 2) }}</div>
                <div class="text-xs text-gray-500 mt-1">💵 Efectivo</div>
            </div>
            <div class="bg-purple-50 rounded-lg p-4 text-center">
                <div class="text-xl font-bold text-purple-700">${{ number_format($summary['card_total'], 2) }}</div>
                <div class="text-xs text-gray-500 mt-1">💳 Tarjeta</div>
            </div>
            <div class="bg-orange-50 rounded-lg p-4 text-center">
                <div class="text-xl font-bold text-orange-700">${{ number_format($summary['transfer_total'], 2) }}</div>
                <div class="text-xs text-gray-500 mt-1">📲 Transferencia</div>
            </div>
        </div>
    </div>

    <!-- Historial -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-700">Historial de Cierres</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-4 py-3">Fecha</th>
                    <th class="text-right px-4 py-3">Órdenes</th>
                    <th class="text-right px-4 py-3">Efectivo</th>
                    <th class="text-right px-4 py-3">Tarjeta</th>
                    <th class="text-right px-4 py-3">Transfer.</th>
                    <th class="text-right px-4 py-3">Total</th>
                    <th class="text-left px-4 py-3">Cerrado por</th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $closing)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $closing->date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">{{ $closing->total_orders }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($closing->cash_total, 2) }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($closing->card_total, 2) }}</td>
                    <td class="px-4 py-3 text-right">${{ number_format($closing->transfer_total, 2) }}</td>
                    <td class="px-4 py-3 text-right font-bold text-green-700">${{ number_format($closing->total_sales, 2) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $closing->user->name }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-400">Sin historial de cierres.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal confirmación cierre -->
    @if($showConfirm)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-2">¿Cerrar el día?</h2>
            <p class="text-gray-500 text-sm mb-4">
                Esta acción registrará el cierre del día de hoy con un total de
                <span class="font-bold text-green-700">${{ number_format($summary['total_sales'], 2) }}</span>.
            </p>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notas (opcional)</label>
                <textarea wire:model="notes" rows="2"
                          class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"
                          placeholder="Observaciones del día..."></textarea>
            </div>
            <div class="flex gap-3">
                <button wire:click="closeDay"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm font-semibold">
                    Confirmar Cierre
                </button>
                <button wire:click="$set('showConfirm', false)"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 rounded-lg text-sm">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
