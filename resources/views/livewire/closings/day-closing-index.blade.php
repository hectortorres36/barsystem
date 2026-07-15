<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Cierre del Día</h1>
            <p class="text-sm text-gray-400 mt-0.5">{{ now()->format('l, d \d\e F \d\e Y') }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="printDayReport()" class="flex items-center gap-2 bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                🖨️ Imprimir Reporte
            </button>
            @if(!$summary['already_closed'])
                <button wire:click="openConfirm" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                    🔒 Cerrar Día
                </button>
            @else
                <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-xl text-sm font-semibold">
                    ✅ Día Cerrado
                </span>
            @endif
        </div>
    </div>

    {{-- Tarjetas resumen --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-center">
            <div class="text-3xl font-extrabold text-blue-700">{{ $summary['total_orders'] }}</div>
            <div class="text-xs text-gray-500 mt-1 font-medium">Cuentas cerradas</div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-center">
            <div class="text-3xl font-extrabold text-green-700">${{ number_format($summary['total_sales'], 2) }}</div>
            <div class="text-xs text-gray-500 mt-1 font-medium">Total ventas</div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-center">
            <div class="text-3xl font-extrabold text-purple-700">${{ number_format($summary['avg_ticket'], 2) }}</div>
            <div class="text-xs text-gray-500 mt-1 font-medium">Ticket promedio</div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 text-center col-span-2 lg:col-span-1">
            <div class="text-3xl font-extrabold text-gray-700">{{ now()->format('H:i') }}</div>
            <div class="text-xs text-gray-500 mt-1 font-medium">Hora actual</div>
        </div>
    </div>

    {{-- Desglose por método de pago --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        {{-- Efectivo --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-bold text-yellow-800">💵 Efectivo</span>
                <span class="text-xs bg-yellow-200 text-yellow-800 px-2 py-0.5 rounded-full font-semibold">
                    {{ $summary['cash_count'] }} transacciones
                </span>
            </div>
            <div class="text-3xl font-extrabold text-yellow-700">${{ number_format($summary['cash_total'], 2) }}</div>
            <div class="text-xs text-yellow-600 mt-1">
                {{ $summary['cash_count'] > 0 ? 'Prom: $'.number_format($summary['cash_total'] / $summary['cash_count'], 2) : 'Sin transacciones' }}
            </div>
        </div>

        {{-- Tarjeta --}}
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-bold text-purple-800">💳 Tarjeta (POS)</span>
                <span class="text-xs bg-purple-200 text-purple-800 px-2 py-0.5 rounded-full font-semibold">
                    {{ $summary['card_count'] }} transacciones
                </span>
            </div>
            <div class="text-3xl font-extrabold text-purple-700">${{ number_format($summary['card_total'], 2) }}</div>
            <div class="text-xs text-purple-600 mt-1">
                {{ $summary['card_count'] > 0 ? 'Prom: $'.number_format($summary['card_total'] / $summary['card_count'], 2) : 'Sin transacciones' }}
            </div>
        </div>

        {{-- Transferencia --}}
        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-bold text-orange-800">📲 Transferencia</span>
                <span class="text-xs bg-orange-200 text-orange-800 px-2 py-0.5 rounded-full font-semibold">
                    {{ $summary['transfer_count'] }} transacciones
                </span>
            </div>
            <div class="text-3xl font-extrabold text-orange-700">${{ number_format($summary['transfer_total'], 2) }}</div>
            <div class="text-xs text-orange-600 mt-1">
                {{ $summary['transfer_count'] > 0 ? 'Prom: $'.number_format($summary['transfer_total'] / $summary['transfer_count'], 2) : 'Sin transacciones' }}
            </div>
        </div>
    </div>

    {{-- CONCILIACIÓN POS BANCARIO --}}
    <div class="bg-white border-2 border-blue-200 rounded-2xl p-5 mb-6">
        <h2 class="text-base font-bold text-gray-800 mb-1 flex items-center gap-2">
            🏦 Conciliación con POS Bancario
        </h2>
        <p class="text-xs text-gray-400 mb-4">
            Ingresa el total de tarjeta que reporta el banco en su POS físico para verificar que los montos coincidan.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Total reportado por el banco (tarjeta)
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold">$</span>
                    <input wire:model.live="bankCardAmount" type="number" step="0.01" min="0"
                           placeholder="0.00"
                           class="w-full border-2 border-gray-200 rounded-xl pl-7 pr-4 py-2.5 text-sm focus:outline-none focus:border-blue-400 font-mono">
                </div>
            </div>

            <div class="flex-1 grid grid-cols-2 gap-3">
                <div class="bg-blue-50 rounded-xl p-3 text-center border border-blue-200">
                    <div class="text-xs text-gray-500 mb-1">Tu sistema (tarjeta)</div>
                    <div class="text-lg font-extrabold text-blue-800">${{ number_format($summary['card_total'], 2) }}</div>
                </div>
                <div class="rounded-xl p-3 text-center border-2
                    @if($bankDiff === null) bg-gray-50 border-gray-200
                    @elseif(abs($bankDiff) < 0.01) bg-green-50 border-green-400
                    @else bg-red-50 border-red-400
                    @endif">
                    <div class="text-xs text-gray-500 mb-1">Diferencia</div>
                    @if($bankDiff === null)
                        <div class="text-lg font-extrabold text-gray-400">—</div>
                    @elseif(abs($bankDiff) < 0.01)
                        <div class="text-lg font-extrabold text-green-600">✓ Cuadra</div>
                    @else
                        <div class="text-lg font-extrabold text-red-600">
                            {{ $bankDiff > 0 ? '+' : '' }}${{ number_format($bankDiff, 2) }}
                        </div>
                        <div class="text-[10px] text-red-500 mt-0.5">
                            {{ $bankDiff > 0 ? 'Banco tiene más' : 'Sistema tiene más' }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($bankDiff !== null && abs($bankDiff) >= 0.01)
        <div class="mt-4 bg-red-50 border border-red-200 rounded-xl p-3 text-sm text-red-700">
            ⚠️ <strong>Hay diferencia de ${{ number_format(abs($bankDiff), 2) }}</strong> entre tu sistema y el POS del banco.
            Revisa las transacciones detalladas abajo para identificar el origen.
        </div>
        @endif
    </div>

    {{-- Transacciones detalladas del día --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-800">Transacciones de Hoy</h2>
            <span class="text-xs text-gray-400">{{ $todayPayments->count() }} registros</span>
        </div>

        @if($todayPayments->isEmpty())
            <div class="text-center py-12 text-gray-400">
                <div class="text-4xl mb-2">📋</div>
                <p class="text-sm">Sin transacciones hoy</p>
            </div>
        @else
        <div class="overflow-x-auto" id="transactions-table">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="text-left px-4 py-3">#</th>
                        <th class="text-left px-4 py-3">Hora</th>
                        <th class="text-left px-4 py-3">Mesa</th>
                        <th class="text-left px-4 py-3">Mesero</th>
                        <th class="text-center px-4 py-3">Método</th>
                        <th class="text-right px-4 py-3">Monto</th>
                        <th class="text-right px-4 py-3">Cambio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($todayPayments as $i => $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-mono text-gray-600">{{ $payment->paid_at->format('H:i:s') }}</td>
                        <td class="px-4 py-3 font-semibold">Mesa {{ $payment->order->table->number }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $payment->user->name }}</td>
                        <td class="px-4 py-3 text-center">
                            @php
                                $badge = match($payment->method) {
                                    'efectivo'      => ['bg-yellow-100 text-yellow-800', '💵 Efectivo'],
                                    'tarjeta'       => ['bg-purple-100 text-purple-800', '💳 Tarjeta'],
                                    'transferencia' => ['bg-orange-100 text-orange-800', '📲 Transfer.'],
                                    default         => ['bg-gray-100 text-gray-700', $payment->method],
                                };
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[0] }}">
                                {{ $badge[1] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-gray-800">${{ number_format($payment->amount, 2) }}</td>
                        <td class="px-4 py-3 text-right text-gray-500 font-mono">${{ number_format($payment->change, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                    <tr>
                        <td colspan="5" class="px-4 py-3 font-bold text-gray-700 text-right">TOTAL DEL DÍA</td>
                        <td class="px-4 py-3 text-right font-extrabold text-green-700 text-base">${{ number_format($summary['total_sales'], 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif
    </div>

    {{-- Historial de cierres --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">Historial de Cierres</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="text-left px-4 py-3">Fecha</th>
                        <th class="text-right px-4 py-3">Órdenes</th>
                        <th class="text-right px-4 py-3">💵 Efectivo</th>
                        <th class="text-right px-4 py-3">💳 Tarjeta</th>
                        <th class="text-right px-4 py-3">📲 Transfer.</th>
                        <th class="text-right px-4 py-3">Total</th>
                        <th class="text-left px-4 py-3">Cerrado por</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($history as $closing)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold">{{ $closing->date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right text-gray-600">{{ $closing->total_orders }}</td>
                        <td class="px-4 py-3 text-right font-mono">${{ number_format($closing->cash_total, 2) }}</td>
                        <td class="px-4 py-3 text-right font-mono">${{ number_format($closing->card_total, 2) }}</td>
                        <td class="px-4 py-3 text-right font-mono">${{ number_format($closing->transfer_total, 2) }}</td>
                        <td class="px-4 py-3 text-right font-extrabold text-green-700">${{ number_format($closing->total_sales, 2) }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $closing->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-400">Sin historial de cierres.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal confirmación cierre --}}
    @if($showConfirm)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-2">¿Cerrar el día?</h2>
            <div class="bg-gray-50 rounded-xl p-4 mb-4 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Cuentas cerradas</span><span class="font-bold">{{ $summary['total_orders'] }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">💵 Efectivo</span><span class="font-bold">${{ number_format($summary['cash_total'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">💳 Tarjeta</span><span class="font-bold">${{ number_format($summary['card_total'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">📲 Transferencia</span><span class="font-bold">${{ number_format($summary['transfer_total'], 2) }}</span></div>
                <div class="flex justify-between border-t pt-2"><span class="font-bold text-gray-700">Total</span><span class="font-extrabold text-green-700 text-base">${{ number_format($summary['total_sales'], 2) }}</span></div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notas (opcional)</label>
                <textarea wire:model="notes" rows="2"
                          class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"
                          placeholder="Observaciones del día..."></textarea>
            </div>
            <div class="flex gap-3">
                <button wire:click="closeDay"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-xl text-sm font-bold">
                    🔒 Confirmar Cierre
                </button>
                <button wire:click="$set('showConfirm', false)"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-xl text-sm">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

@pushOnce('scripts')
<script>
function printDayReport() {
    const date    = '{{ now()->format("d/m/Y") }}';
    const total   = '${{ number_format($summary["total_sales"], 2) }}';
    const cash    = '${{ number_format($summary["cash_total"], 2) }}';
    const card    = '${{ number_format($summary["card_total"], 2) }}';
    const transf  = '${{ number_format($summary["transfer_total"], 2) }}';
    const orders  = '{{ $summary["total_orders"] }}';
    const avg     = '${{ number_format($summary["avg_ticket"], 2) }}';

    const rows = document.querySelectorAll('#transactions-table tbody tr');
    let rowsHtml = '';
    rows.forEach((row, i) => {
        const cells = row.querySelectorAll('td');
        rowsHtml += `<tr>
            <td>${i+1}</td>
            <td>${cells[1]?.innerText ?? ''}</td>
            <td>${cells[2]?.innerText ?? ''}</td>
            <td>${cells[3]?.innerText ?? ''}</td>
            <td>${cells[4]?.innerText ?? ''}</td>
            <td style="text-align:right;font-weight:700">${cells[5]?.innerText ?? ''}</td>
        </tr>`;
    });

    const win = window.open('', '_blank', 'width=700,height=800,scrollbars=yes');
    win.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Reporte del Día ${date}</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Courier New',monospace;padding:24px;color:#111;font-size:12px}
        h1{font-size:20px;text-align:center;letter-spacing:3px;text-transform:uppercase;margin-bottom:4px}
        .sub{text-align:center;color:#666;font-size:10px;margin-bottom:16px;letter-spacing:2px}
        .divider{border-top:2px dashed #999;margin:12px 0}
        .row{display:flex;justify-content:space-between;padding:3px 0}
        .label{color:#555}
        .bold{font-weight:900}
        .total-row{border-top:2px solid #111;margin-top:6px;padding-top:6px;font-size:15px}
        .method-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:12px 0}
        .method-box{border:1px solid #ccc;border-radius:6px;padding:8px;text-align:center}
        .method-box .amount{font-size:16px;font-weight:900;margin-top:4px}
        .method-box .label{font-size:9px;color:#666;letter-spacing:1px;text-transform:uppercase}
        table{width:100%;border-collapse:collapse;margin-top:8px;font-size:11px}
        th{background:#f0f0f0;padding:5px 8px;text-align:left;font-size:10px;letter-spacing:1px;text-transform:uppercase}
        td{padding:4px 8px;border-bottom:1px dashed #eee}
        tfoot td{border-top:2px solid #111;font-weight:900;padding-top:6px}
        .footer{text-align:center;font-size:10px;color:#aaa;margin-top:20px;border-top:1px dashed #ccc;padding-top:10px}
        @media print{body{padding:10px}}
    </style></head><body>
    <h1>Roof Garden</h1>
    <div class="sub">REPORTE DE CIERRE — ${date}</div>
    <div class="divider"></div>

    <div class="row"><span class="label">Cuentas cerradas</span><span class="bold">${orders}</span></div>
    <div class="row"><span class="label">Ticket promedio</span><span class="bold">${avg}</span></div>
    <div class="row total-row"><span>TOTAL DEL DÍA</span><span class="bold">${total}</span></div>

    <div class="divider"></div>
    <div class="method-grid">
        <div class="method-box"><div class="label">💵 Efectivo</div><div class="amount">${cash}</div></div>
        <div class="method-box"><div class="label">💳 Tarjeta</div><div class="amount">${card}</div></div>
        <div class="method-box"><div class="label">📲 Transfer.</div><div class="amount">${transf}</div></div>
    </div>

    <div class="divider"></div>
    <div style="font-size:10px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;margin-bottom:6px">Detalle de transacciones</div>
    <table>
        <thead><tr><th>#</th><th>Hora</th><th>Mesa</th><th>Mesero</th><th>Método</th><th style="text-align:right">Monto</th></tr></thead>
        <tbody>${rowsHtml}</tbody>
        <tfoot><tr><td colspan="5">TOTAL</td><td style="text-align:right">${total}</td></tr></tfoot>
    </table>

    <div class="footer">Roof Garden Gastrobar — Generado el ${date}</div>
    </body></html>`);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); }, 500);
}
</script>
@endPushOnce
