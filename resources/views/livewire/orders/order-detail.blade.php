<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <div>
            <a href="{{ route('tables.index') }}"
               class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Volver a Mesas
            </a>
            <div class="flex items-center gap-3 mt-0.5">
                <h1 class="text-2xl font-bold text-gray-800">Mesa {{ $table->number }}</h1>
                @if($order)
                <span class="inline-flex items-center gap-1.5 bg-orange-50 border border-orange-200 text-orange-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse inline-block"></span>
                    Abierta · {{ $order->opened_at->diffForHumans() }}
                </span>
                @endif
            </div>
            @if($order)
            <p class="text-xs text-gray-400 mt-0.5">Podés seguir agregando productos en cualquier momento</p>
            @endif
        </div>

        @if($order && $items->isNotEmpty())
        <div class="flex items-center gap-2">
            <button onclick="printKitchenTicket()"
                    class="flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md transition">
                🍳 Ticket Cocina
            </button>
            <button wire:click="openPayModal"
                    class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-green-200 transition">
                💳 Cobrar ${{ number_format($order->total, 2) }}
            </button>
        </div>
        @endif
    </div>

    @php $itemsByProduct = $items->keyBy('product_id'); @endphp

    <div class="grid grid-cols-1 xl:grid-cols-5 gap-5">

        {{-- ============ PANEL IZQUIERDO: productos (3/5) ============ --}}
        <div class="xl:col-span-3 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col" style="height: calc(100vh - 180px); min-height: 520px;">

            {{-- Buscador --}}
            <div class="p-4 border-b border-gray-100">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="product-search"
                           wire:model.live.debounce.300ms="searchProduct" type="text"
                           placeholder="Buscar producto..."
                           class="w-full border border-gray-200 rounded-xl pl-9 pr-9 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-gray-50"
                           x-on:product-added.window="$el.focus()">
                    @if($searchProduct)
                    <button wire:click="$set('searchProduct', '')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    @endif
                </div>
            </div>

            {{-- Tabs de categorías --}}
            <div class="flex gap-2 px-4 py-3 overflow-x-auto border-b border-gray-100 scrollbar-hide">
                <button wire:click="$set('filterCategory', '')"
                        class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition
                               {{ $filterCategory == '' ? 'bg-blue-900 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Todos
                </button>
                @foreach($categories as $cat)
                <button wire:key="cat-{{ $cat->id }}" wire:click="$set('filterCategory', '{{ $cat->id }}')"
                        class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition
                               {{ $filterCategory == $cat->id ? 'bg-blue-900 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $cat->name }}
                </button>
                @endforeach
            </div>

            {{-- Grid de productos --}}
            <div class="flex-1 overflow-y-auto p-4">
                @php
                    $icons = [
                        'entradas'             => '🥣',
                        'pizzas'               => '🍕',
                        'bocas'                => '🌮',
                        'para compartir'       => '🍽️',
                        'platos fuertes'       => '🍛',
                        'extras'               => '➕',
                        'cervezas nacionales'  => '🍺',
                        'cervezas extranjeras' => '🍻',
                        'tragos'               => '🍹',
                        'shots'                => '🥃',
                        'licores'              => '🍸',
                        'botellas de vino'     => '🍷',
                        'otras bebidas'        => '🥤',
                    ];
                @endphp
                @forelse($products as $product)
                    @php
                        $inOrder = $itemsByProduct->get($product->id);
                        $catIcon = $icons[strtolower($product->category->name)] ?? '🍴';
                    @endphp
                    <div wire:key="product-{{ $product->id }}"
                         class="flex items-center gap-3 rounded-xl p-3 mb-2 border transition
                                {{ $inOrder ? 'border-blue-200 bg-blue-50' : 'border-gray-100 bg-white hover:border-gray-300 hover:shadow-sm' }}">

                        {{-- Ícono --}}
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl shrink-0
                                    {{ $inOrder ? 'bg-blue-100' : 'bg-gray-100' }}">
                            {{ $catIcon }}
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-sm text-gray-800 truncate">{{ $product->name }}</div>
                            <div class="text-xs text-gray-400">{{ $product->category->name }}</div>
                        </div>

                        {{-- Precio --}}
                        <div class="text-sm font-bold text-gray-700 shrink-0 mr-1">
                            ${{ number_format($product->price, 2) }}
                        </div>

                        {{-- Control de cantidad --}}
                        @if($inOrder)
                            <div class="flex items-center gap-1 shrink-0">
                                <button wire:click="removeItem({{ $inOrder->id }})"
                                        wire:loading.attr="disabled"
                                        class="w-9 h-9 rounded-lg bg-white border-2 border-blue-300 text-blue-700 font-bold text-lg hover:bg-red-50 hover:border-red-300 hover:text-red-600 flex items-center justify-center shadow-sm transition disabled:opacity-50">
                                    −
                                </button>
                                <span class="w-8 text-center font-extrabold text-blue-900 text-base">{{ $inOrder->quantity }}</span>
                                <button wire:click="addProduct({{ $product->id }})"
                                        wire:loading.attr="disabled"
                                        class="w-9 h-9 rounded-lg bg-blue-900 text-white font-bold text-lg hover:bg-blue-700 flex items-center justify-center shadow-sm transition disabled:opacity-50">
                                    +
                                </button>
                            </div>
                        @else
                            <button wire:click="addProduct({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    class="shrink-0 w-9 h-9 rounded-xl bg-blue-900 hover:bg-blue-700 text-white font-bold text-xl flex items-center justify-center shadow transition disabled:opacity-50">
                                +
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-16 text-gray-400">
                        <div class="text-4xl mb-3">🔍</div>
                        <p class="text-sm">No hay productos que coincidan</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ============ PANEL DERECHO: cuenta actual (2/5) ============ --}}
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col" style="height: calc(100vh - 180px); min-height: 520px;">

            {{-- Header con resumen comida/bebida --}}
            <div class="px-5 pt-4 pb-3 border-b border-gray-100">
                <h2 class="font-bold text-gray-800 text-base">Cuenta Actual</h2>
                @if($items->isNotEmpty())
                    @php
                        $foodItems  = $items->filter(fn($i) => optional($i->product->category)->type === 'comida');
                        $drinkItems = $items->filter(fn($i) => optional($i->product->category)->type === 'bebida');
                    @endphp
                    <div class="flex flex-wrap gap-2 mt-2">
                        @if($foodItems->isNotEmpty())
                        <span class="text-xs bg-orange-50 text-orange-600 border border-orange-200 px-2.5 py-1 rounded-full font-semibold">
                            🍽️ {{ $foodItems->sum('quantity') }} comida{{ $foodItems->sum('quantity') != 1 ? 's' : '' }}
                        </span>
                        @endif
                        @if($drinkItems->isNotEmpty())
                        <span class="text-xs bg-blue-50 text-blue-600 border border-blue-200 px-2.5 py-1 rounded-full font-semibold">
                            🥤 {{ $drinkItems->sum('quantity') }} bebida{{ $drinkItems->sum('quantity') != 1 ? 's' : '' }}
                        </span>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Lista de ítems --}}
            <div class="flex-1 overflow-y-auto px-4 py-3">
                @if($items->isEmpty())
                    <div class="flex flex-col items-center justify-center h-full text-gray-400 pb-8">
                        <div class="text-5xl mb-3">🛒</div>
                        <p class="text-sm">La cuenta está vacía</p>
                        <p class="text-xs mt-1">Agrega productos desde el panel</p>
                    </div>
                @else
                    @php
                        $grouped = $items->groupBy(fn($i) => optional($i->product->category)->type ?? 'otros');
                        $groupLabels = ['comida' => ['icon' => '🍽️', 'label' => 'Comida'], 'bebida' => ['icon' => '🥤', 'label' => 'Bebidas']];
                    @endphp

                    @foreach(['comida', 'bebida'] as $type)
                        @if($grouped->has($type))
                            {{-- Separador de grupo --}}
                            <div class="flex items-center gap-2 mb-2 {{ !$loop->first ? 'mt-4' : '' }}">
                                <span class="text-xs font-bold uppercase tracking-widest text-gray-400">
                                    {{ $groupLabels[$type]['icon'] }} {{ $groupLabels[$type]['label'] }}
                                </span>
                                <div class="flex-1 border-t border-dashed border-gray-200"></div>
                            </div>

                            <div class="space-y-2 mb-2">
                                @foreach($grouped[$type] as $item)
                                <div wire:key="order-item-{{ $item->id }}"
                                     x-data="{ showNote: {{ $item->note ? 'true' : 'false' }}, note: @js($item->note ?? '') }"
                                     class="rounded-xl bg-gray-50 border border-gray-100 overflow-hidden">

                                    {{-- Fila principal --}}
                                    <div class="flex items-center gap-2 p-3">
                                        {{-- Nombre y precio --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="font-semibold text-sm text-gray-800 leading-tight truncate">{{ $item->product->name }}</div>
                                            <div class="text-xs text-gray-400 mt-0.5">${{ number_format($item->unit_price, 2) }} c/u</div>
                                        </div>

                                        {{-- Controles cantidad --}}
                                        <div class="flex items-center gap-1 shrink-0">
                                            <button wire:click="removeItem({{ $item->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-7 h-7 rounded-lg bg-white border border-gray-300 text-gray-600 font-bold hover:border-red-300 hover:text-red-500 flex items-center justify-center text-base transition disabled:opacity-50">
                                                −
                                            </button>
                                            <span class="w-6 text-center font-extrabold text-gray-800 text-sm">{{ $item->quantity }}</span>
                                            <button wire:click="addProduct({{ $item->product_id }})"
                                                    wire:loading.attr="disabled"
                                                    class="w-7 h-7 rounded-lg bg-blue-900 text-white font-bold hover:bg-blue-800 flex items-center justify-center text-base transition disabled:opacity-50">
                                                +
                                            </button>
                                        </div>

                                        {{-- Subtotal --}}
                                        <div class="w-14 text-right font-bold text-sm text-gray-700 shrink-0">
                                            ${{ number_format($item->subtotal, 2) }}
                                        </div>

                                        {{-- Botón nota --}}
                                        <button @click="showNote = !showNote"
                                                :class="note ? 'text-blue-500 bg-blue-50 border-blue-200' : 'text-gray-400 bg-white border-gray-200'"
                                                class="w-7 h-7 rounded-lg border flex items-center justify-center text-base shrink-0 hover:bg-blue-50 hover:text-blue-500 transition"
                                                title="Agregar nota">
                                            📝
                                        </button>

                                        {{-- Eliminar --}}
                                        <button wire:click="deleteItem({{ $item->id }})"
                                                wire:confirm="¿Quitar '{{ addslashes($item->product->name) }}' de la cuenta?"
                                                class="w-7 h-7 rounded-lg bg-red-50 hover:bg-red-100 border border-red-100 text-red-400 hover:text-red-600 flex items-center justify-center text-xs shrink-0 transition">
                                            ✕
                                        </button>
                                    </div>

                                    {{-- Nota expandible --}}
                                    <div x-show="showNote" x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 -translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         class="px-3 pb-3">
                                        <input x-model="note" type="text"
                                               placeholder="ej: sin hielo, bien cocido, sin cebolla..."
                                               @blur="$wire.saveNote({{ $item->id }}, note)"
                                               @keydown.enter="$wire.saveNote({{ $item->id }}, note); $el.blur()"
                                               class="w-full text-xs border border-blue-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 bg-white placeholder-gray-300">
                                        <p class="text-[10px] text-gray-400 mt-1 ml-1">Presiona Enter o toca fuera para guardar</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            {{-- Total y botón cobrar --}}
            @if($items->isNotEmpty())
            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                <div class="flex justify-between items-center mb-3">
                    <div>
                        <span class="text-sm text-gray-500 block">Total</span>
                        <span class="text-xs text-gray-400">{{ $items->sum('quantity') }} items</span>
                    </div>
                    <span class="text-3xl font-extrabold text-blue-900">${{ number_format($order->total, 2) }}</span>
                </div>
                <button wire:click="openPayModal"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3.5 rounded-xl font-bold text-sm shadow-lg shadow-green-200 transition flex items-center justify-center gap-2">
                    💳 Cobrar ${{ number_format($order->total, 2) }}
                </button>
            </div>
            @endif
        </div>
    </div>

    <!-- Recibo POS -->
    @if($showReceipt)
    <div class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden flex flex-col">

            {{-- Barra superior con acciones (no se imprime) --}}
            <div class="bg-gray-900 px-5 py-3 flex items-center justify-between no-print">
                <span class="text-white text-sm font-semibold tracking-wide">Comprobante de Pago</span>
                <div class="flex gap-2">
                    <button onclick="printReceipt()"
                            class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Imprimir
                    </button>
                    <button wire:click="closeReceipt"
                            class="flex items-center gap-1.5 bg-green-600 hover:bg-green-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        ✓ Cerrar
                    </button>
                </div>
            </div>

            {{-- Ticket imprimible --}}
            <div id="receipt-printable" class="px-6 py-5 font-mono text-xs text-gray-800 overflow-y-auto max-h-[75vh]">

                {{-- Logo Roof Garden --}}
                <div class="text-center mb-4 pb-3 border-b-2 border-dashed border-gray-300">
                    <svg viewBox="0 0 220 70" xmlns="http://www.w3.org/2000/svg" class="mx-auto w-44 h-auto">
                        <!-- R -->
                        <path d="M18 15 L18 55 M18 15 Q40 15 40 27 Q40 38 18 38 M30 38 L40 55"
                              stroke="#2d2d2d" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <!-- O -->
                        <ellipse cx="62" cy="35" rx="13" ry="20" stroke="#2d2d2d" stroke-width="2.2" fill="none"/>
                        <!-- O -->
                        <ellipse cx="100" cy="35" rx="13" ry="20" stroke="#2d2d2d" stroke-width="2.2" fill="none"/>
                        <!-- F -->
                        <path d="M122 15 L122 55 M122 15 L144 15 M122 34 L140 34"
                              stroke="#2d2d2d" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <!-- GARDEN -->
                        <text x="110" y="67" text-anchor="middle"
                              font-family="'Helvetica Neue', Helvetica, Arial, sans-serif"
                              font-weight="300" font-size="11" fill="#555" letter-spacing="7">GARDEN</text>
                    </svg>
                    <div class="text-[9px] text-gray-400 tracking-widest uppercase mt-1">Gastrobar</div>
                </div>

                {{-- Info del ticket --}}
                <div class="space-y-1 mb-3 pb-3 border-b border-dashed border-gray-300">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Mesa</span>
                        <span class="font-bold">N° {{ $receiptData['mesa'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Atendido por</span>
                        <span class="font-semibold">{{ $receiptData['mesero'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Fecha</span>
                        <span>{{ $receiptData['fecha'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Hora</span>
                        <span>{{ $receiptData['hora'] }}</span>
                    </div>
                </div>

                {{-- Detalle de productos --}}
                <div class="mb-3 pb-3 border-b border-dashed border-gray-300">
                    <div class="flex justify-between text-gray-400 mb-2 text-[10px] uppercase tracking-wide">
                        <span>Producto</span>
                        <span>Cant × P.U.</span>
                        <span>Total</span>
                    </div>
                    @foreach($receiptData['items'] as $item)
                    <div class="flex justify-between items-baseline gap-1 py-0.5">
                        <span class="flex-1 truncate">{{ $item['nombre'] }}</span>
                        <span class="text-gray-500 whitespace-nowrap mx-2">{{ $item['qty'] }}×${{ number_format($item['precio'], 2) }}</span>
                        <span class="font-semibold whitespace-nowrap">${{ number_format($item['subtotal'], 2) }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Totales --}}
                <div class="space-y-1.5 mb-4 pb-3 border-b-2 border-dashed border-gray-400">
                    <div class="flex justify-between text-sm font-extrabold text-gray-900">
                        <span>TOTAL</span>
                        <span>${{ number_format($receiptData['total'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Recibido</span>
                        <span>${{ number_format($receiptData['pagado'], 2) }}</span>
                    </div>
                    @if($receiptData['cambio'] > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Cambio</span>
                        <span>${{ number_format($receiptData['cambio'], 2) }}</span>
                    </div>
                    @endif
                </div>

                {{-- Método de pago --}}
                <div class="text-center mb-4">
                    <div class="inline-block border-2 border-gray-800 px-4 py-1.5 rounded text-xs font-bold tracking-widest text-gray-800">
                        {{ $receiptData['metodo'] }}
                    </div>
                </div>

                {{-- Pie --}}
                <div class="text-center text-[10px] text-gray-400 leading-5 border-t border-dashed border-gray-200 pt-3">
                    ¡Gracias por visitarnos!<br>
                    <span class="tracking-widest">— ROOF GARDEN —</span><br>
                    {{ $receiptData['fecha'] }} · {{ $receiptData['hora'] }}
                </div>
            </div>
        </div>
    </div>

    @endif

    {{-- Ticket de cocina oculto (solo para impresión) --}}
    @if($order && $items->isNotEmpty())
    <div id="kitchen-ticket-data" class="hidden">
        <div id="kt-mesa">Mesa {{ $table->number }}</div>
        <div id="kt-mesero">{{ auth()->user()->name }}</div>
        <div id="kt-hora">{{ now()->format('H:i') }}</div>
        <div id="kt-fecha">{{ now()->format('d/m/Y') }}</div>
        <table id="kt-items">
            @foreach($items as $item)
            <tr>
                <td class="qty">{{ $item->quantity }}</td>
                <td class="name">{{ $item->product->name }}</td>
                <td class="note">{{ $item->note ?? '' }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    @endif

    <!-- Modal de pago -->
    @if($showPayModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-1">Cobrar Mesa {{ $table->number }}</h2>
            <p class="text-gray-500 text-sm mb-4">Total a cobrar:
                <span class="font-bold text-blue-900">${{ number_format($order->total, 2) }}</span>
            </p>

            <form wire:submit="processPayment" class="space-y-4">

                {{-- Método de pago --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Método de Pago</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['efectivo' => ['icon' => '💵', 'label' => 'Efectivo'], 'tarjeta' => ['icon' => '💳', 'label' => 'Tarjeta'], 'transferencia' => ['icon' => '📲', 'label' => 'Transfer.']] as $val => $opt)
                        <button type="button" wire:click="$set('payMethod', '{{ $val }}')"
                                class="rounded-xl py-3 text-center text-xs font-semibold border-2 transition
                                       {{ $payMethod === $val
                                           ? 'border-blue-900 bg-blue-900 text-white shadow-md'
                                           : 'border-gray-200 bg-white text-gray-600 hover:border-blue-300' }}">
                            <div class="text-lg leading-none mb-1">{{ $opt['icon'] }}</div>
                            {{ $opt['label'] }}
                        </button>
                        @endforeach
                    </div>
                </div>

                {{-- Billetes rápidos (solo efectivo) --}}
                @if($payMethod === 'efectivo')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Billete con el que paga</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach([1, 5, 10, 20, 50, 100] as $bill)
                            @if($bill >= $order->total || $loop->last)
                            <button type="button"
                                    wire:click="$set('payAmount', '{{ $bill }}')"
                                    class="rounded-lg py-2 text-sm font-bold border-2 transition
                                           {{ (float)$payAmount == $bill
                                               ? 'border-green-600 bg-green-600 text-white'
                                               : 'border-gray-200 bg-gray-50 text-gray-700 hover:border-green-400' }}">
                                ${{ $bill }}
                            </button>
                            @endif
                        @endforeach
                        {{-- Botón monto exacto --}}
                        <button type="button"
                                wire:click="$set('payAmount', '{{ $order->total }}')"
                                class="col-span-2 rounded-lg py-2 text-xs font-semibold border-2 transition
                                       {{ (float)$payAmount == $order->total
                                           ? 'border-blue-600 bg-blue-600 text-white'
                                           : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-blue-400' }}">
                            Exacto (${{ number_format($order->total, 2) }})
                        </button>
                    </div>
                </div>
                @endif

                {{-- Monto recibido --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Monto Recibido</label>
                    <input wire:model.live="payAmount" type="number" step="0.01"
                           min="{{ $order->total }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('payAmount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Cambio --}}
                @if($payAmount && (float)$payAmount >= $order->total)
                <div class="rounded-xl p-4 text-center
                            {{ $payMethod === 'efectivo' ? 'bg-green-50 border border-green-200' : 'bg-blue-50 border border-blue-200' }}">
                    @if($payMethod === 'efectivo')
                        <div class="text-xs text-gray-500 mb-1">Cambio a entregar</div>
                        <div class="text-3xl font-extrabold text-green-600">
                            ${{ number_format((float)$payAmount - $order->total, 2) }}
                        </div>
                        @if((float)$payAmount > $order->total)
                        <div class="text-xs text-gray-400 mt-1">
                            ${{ number_format((float)$payAmount, 2) }} recibido — ${{ number_format($order->total, 2) }} total
                        </div>
                        @endif
                    @else
                        <div class="text-xs text-gray-500 mb-1">Total cobrado</div>
                        <div class="text-2xl font-extrabold text-blue-800">
                            ${{ number_format($order->total, 2) }}
                        </div>
                    @endif
                </div>
                @endif

                <div class="flex gap-3 pt-1">
                    <button type="submit"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-xl text-sm font-bold shadow">
                        ✓ Confirmar Pago
                    </button>
                    <button type="button" wire:click="$set('showPayModal', false)"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-xl text-sm font-semibold">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

@pushOnce('scripts')
<script>
function printReceipt() {
    const el = document.getElementById('receipt-printable');
    if (!el) return;
    const win = window.open('', '_blank', 'width=420,height=680,scrollbars=yes');
    win.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Recibo</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Courier New',monospace;font-size:12px;width:300px;margin:0 auto;padding:16px 12px;color:#222}
        svg{display:block;margin:0 auto 4px}
        .text-center{text-align:center}.flex{display:flex}.justify-between{justify-content:space-between}
        .font-bold{font-weight:700}.font-semibold{font-weight:600}
        .text-gray-400,.text-gray-500{color:#888}
        .border-b{border-bottom:1px dashed #ccc}.border-b-2{border-bottom:2px dashed #999}.border-t{border-top:1px dashed #ccc}
        .mb-3{margin-bottom:10px}.mb-4{margin-bottom:14px}.pb-3{padding-bottom:10px}.pt-3{padding-top:10px}
        .space-y-1>*+*{margin-top:4px}.space-y-1\\.5>*+*{margin-top:6px}
        .gap-1{gap:4px}.mx-2{margin:0 6px}
        .text-sm{font-size:13px}.text-xs{font-size:11px}
        .uppercase{text-transform:uppercase}.tracking-wide{letter-spacing:2px}.tracking-widest{letter-spacing:4px}
        .leading-5{line-height:1.5}.border-2{border:2px solid #333}.rounded{border-radius:4px}
        .px-4{padding-left:14px;padding-right:14px}.inline-block{display:inline-block}
        .items-baseline{align-items:baseline}.flex-1{flex:1}
        .truncate{overflow:hidden;white-space:nowrap;text-overflow:ellipsis}.whitespace-nowrap{white-space:nowrap}
        .w-44{width:176px}.h-auto{height:auto}.mx-auto{margin-left:auto;margin-right:auto}
        .py-0\\.5{padding:2px 0}.py-1\\.5{padding:5px 14px}
    </style></head><body>${el.innerHTML}</body></html>`);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 400);
}

function printKitchenTicket() {
    const mesaEl   = document.getElementById('kt-mesa');
    const meseroEl = document.getElementById('kt-mesero');
    const horaEl   = document.getElementById('kt-hora');
    const fechaEl  = document.getElementById('kt-fecha');
    const rows     = document.querySelectorAll('#kt-items tr');
    if (!mesaEl) return;

    const mesa   = mesaEl.innerText;
    const mesero = meseroEl.innerText;
    const hora   = horaEl.innerText;
    const fecha  = fechaEl.innerText;

    let itemsHtml = '';
    rows.forEach(row => {
        const qty  = row.querySelector('.qty').innerText;
        const name = row.querySelector('.name').innerText;
        const note = row.querySelector('.note')?.innerText?.trim() || '';
        itemsHtml += `<tr>
            <td class="qty">${qty}</td><td class="sep">×</td>
            <td class="name">${name}${note ? `<div class="note-text">⚠ ${note}</div>` : ''}</td>
        </tr>`;
    });

    const win = window.open('', '_blank', 'width=380,height=560,scrollbars=yes');
    win.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Ticket Cocina</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Courier New',monospace;width:300px;margin:0 auto;padding:14px 10px;color:#111}
        .header{text-align:center;border-bottom:3px solid #111;padding-bottom:10px;margin-bottom:12px}
        .header .titulo{font-size:20px;font-weight:900;letter-spacing:3px;text-transform:uppercase}
        .header .subtitulo{font-size:11px;letter-spacing:2px;color:#555;margin-top:2px}
        .mesa-badge{text-align:center;font-size:36px;font-weight:900;letter-spacing:4px;border:3px solid #111;border-radius:8px;padding:8px 0;margin-bottom:12px}
        .meta{font-size:11px;color:#555;margin-bottom:14px;border-bottom:1px dashed #aaa;padding-bottom:10px}
        .meta div{margin-bottom:2px}
        .label{font-weight:bold;color:#111}
        .items-titulo{font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:#666;margin-bottom:8px;border-bottom:1px dashed #ccc;padding-bottom:4px}
        table.items{width:100%;border-collapse:collapse}
        table.items td{padding:5px 2px;vertical-align:top}
        table.items td.qty{font-size:22px;font-weight:900;width:36px;text-align:right;padding-right:6px}
        table.items td.sep{font-size:14px;color:#aaa;width:14px;text-align:center;padding-top:8px}
        table.items td.name{font-size:16px;font-weight:700;line-height:1.3}
        .note-text{font-size:12px;font-weight:400;color:#c00;margin-top:2px;font-style:italic}
        table.items tr{border-bottom:1px dashed #ddd}
        table.items tr:last-child{border-bottom:none}
        .footer{text-align:center;font-size:10px;color:#aaa;margin-top:14px;border-top:1px dashed #ccc;padding-top:10px;letter-spacing:1px}
    </style></head>
    <body>
        <div class="header"><div class="titulo">🍳 COCINA</div><div class="subtitulo">ROOF GARDEN — PEDIDO</div></div>
        <div class="mesa-badge">MESA ${mesa.replace('Mesa ','')}</div>
        <div class="meta"><div><span class="label">Mesero:</span> ${mesero}</div><div><span class="label">Hora:</span> ${hora} — ${fecha}</div></div>
        <div class="items-titulo">Productos solicitados</div>
        <table class="items">${itemsHtml}</table>
        <div class="footer">— Roof Garden Gastrobar —<br>${fecha} ${hora}</div>
    </body></html>`);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 400);
}
</script>
@endPushOnce
