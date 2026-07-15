<div wire:poll.30s>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Mesas</h1>
            <p class="text-sm text-gray-500 mt-0.5">Toca una mesa para gestionar el pedido</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400">
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse inline-block"></span>
            Actualización automática cada 30 s
        </div>
    </div>

    {{-- Resumen superior --}}
    @php
        $total    = $tables->count();
        $ocupadas = $tables->where('status', 'ocupada')->count();
        $libres   = $total - $ocupadas;
        $totalVentas = $tables->sum(fn($t) => optional($t->activeOrder)->total ?? 0);
    @endphp
    <div class="flex flex-wrap gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-2xl px-5 py-3 flex items-center gap-3 shadow-sm">
            <span class="text-2xl font-extrabold text-gray-800">{{ $total }}</span>
            <span class="text-sm text-gray-500">mesas</span>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-2xl px-5 py-3 flex items-center gap-3 shadow-sm">
            <span class="text-2xl font-extrabold text-green-700">{{ $libres }}</span>
            <span class="text-sm text-green-600">libres</span>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-2xl px-5 py-3 flex items-center gap-3 shadow-sm">
            <span class="text-2xl font-extrabold text-red-700">{{ $ocupadas }}</span>
            <span class="text-sm text-red-600">ocupadas</span>
        </div>
        @if($totalVentas > 0)
        <div class="bg-blue-50 border border-blue-200 rounded-2xl px-5 py-3 flex items-center gap-3 shadow-sm">
            <span class="text-2xl font-extrabold text-blue-800">${{ number_format($totalVentas, 2) }}</span>
            <span class="text-sm text-blue-600">en mesas activas</span>
        </div>
        @endif
    </div>

    {{-- Grid de mesas --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
        @foreach($tables as $table)
            @php
                $libre   = $table->status === 'libre';
                $order   = $table->activeOrder;
                $minutes = $order?->opened_at ? $order->opened_at->diffInMinutes(now()) : 0;

                // Nivel de alerta por tiempo
                $timeAlert = 'none'; // none | warning | danger
                if (!$libre) {
                    if ($minutes >= 120)     $timeAlert = 'danger';
                    elseif ($minutes >= 60)  $timeAlert = 'warning';
                }

                // Clases de la tarjeta según estado y tiempo
                if ($libre) {
                    $cardClass = 'bg-white border-2 border-green-300 shadow hover:border-green-500';
                } elseif ($timeAlert === 'danger') {
                    $cardClass = 'bg-gradient-to-br from-red-100 to-red-50 border-2 border-red-500 shadow-lg hover:border-red-600';
                } elseif ($timeAlert === 'warning') {
                    $cardClass = 'bg-gradient-to-br from-yellow-50 to-orange-50 border-2 border-yellow-400 shadow-lg hover:border-yellow-500';
                } else {
                    $cardClass = 'bg-gradient-to-br from-red-50 to-orange-50 border-2 border-red-300 shadow-lg hover:border-red-500';
                }

                // Color del badge de número
                if ($libre)                      $badgeClass = 'bg-green-500 text-white';
                elseif ($timeAlert === 'danger')  $badgeClass = 'bg-red-600 text-white animate-pulse';
                elseif ($timeAlert === 'warning') $badgeClass = 'bg-yellow-500 text-white';
                else                             $badgeClass = 'bg-red-500 text-white';

                // Texto del tiempo
                if ($minutes < 60) {
                    $timeLabel = $minutes . ' min';
                } else {
                    $h = intdiv($minutes, 60);
                    $m = $minutes % 60;
                    $timeLabel = $h . 'h ' . ($m > 0 ? $m . 'min' : '');
                }
            @endphp

            <div wire:key="table-{{ $table->id }}"
                 wire:click="openTable({{ $table->id }})"
                 class="group relative cursor-pointer rounded-3xl transition-all duration-200 hover:scale-105 hover:shadow-2xl select-none {{ $cardClass }}">

                {{-- Badge número — esquina superior derecha --}}
                <div class="absolute -top-3 -right-3 w-10 h-10 rounded-full flex items-center justify-center text-sm font-extrabold shadow-md z-10 {{ $badgeClass }}">
                    {{ $table->number }}
                </div>

                {{-- Badge de tiempo — esquina superior izquierda (solo ocupadas) --}}
                @if(!$libre)
                    <div class="absolute -top-3 -left-3 z-10 px-2 py-1 rounded-full text-[11px] font-bold shadow-md
                                {{ $timeAlert === 'danger'  ? 'bg-red-600 text-white'
                                 : ($timeAlert === 'warning' ? 'bg-yellow-500 text-white'
                                 : 'bg-gray-700 text-white') }}">
                        ⏱ {{ $timeLabel }}
                    </div>
                @endif

                <div class="p-6 pt-7 text-center">
                    {{-- Ícono de mesa --}}
                    <div class="flex justify-center mb-3">
                        @if($libre)
                            <svg class="w-20 h-20 text-green-400" viewBox="0 0 80 80" fill="none">
                                <rect x="10" y="32" width="60" height="10" rx="5" fill="currentColor" opacity="0.25"/>
                                <rect x="14" y="33" width="52" height="8" rx="4" fill="currentColor"/>
                                <rect x="18" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                <rect x="56" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                <rect x="10" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                                <rect x="52" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                                <rect x="10" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                                <rect x="52" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                            </svg>
                        @else
                            <svg class="w-20 h-20 {{ $timeAlert === 'warning' ? 'text-yellow-500' : 'text-red-400' }}" viewBox="0 0 80 80" fill="none">
                                <rect x="10" y="32" width="60" height="10" rx="5" fill="currentColor" opacity="0.25"/>
                                <rect x="14" y="33" width="52" height="8" rx="4" fill="currentColor"/>
                                <rect x="18" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                <rect x="56" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                <circle cx="19" cy="12" r="6" fill="currentColor" opacity="0.6"/>
                                <circle cx="61" cy="12" r="6" fill="currentColor" opacity="0.6"/>
                                <rect x="10" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                                <rect x="52" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                                <circle cx="19" cy="68" r="6" fill="currentColor" opacity="0.6"/>
                                <circle cx="61" cy="68" r="6" fill="currentColor" opacity="0.6"/>
                                <rect x="10" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                                <rect x="52" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                            </svg>
                        @endif
                    </div>

                    {{-- Nombre --}}
                    <div class="text-lg font-extrabold {{ $libre ? 'text-gray-700' : ($timeAlert === 'warning' ? 'text-yellow-800' : 'text-red-800') }}">
                        Mesa {{ $table->number }}
                    </div>

                    {{-- Estado / Info --}}
                    @if($libre)
                        <div class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-green-600 bg-green-100 px-3 py-1.5 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse inline-block"></span>
                            Disponible
                        </div>
                    @else
                        <div class="mt-2 space-y-1.5">
                            {{-- Total --}}
                            @if($order)
                                <div class="text-2xl font-extrabold {{ $timeAlert === 'warning' ? 'text-yellow-700' : 'text-red-700' }}">
                                    ${{ number_format($order->total, 2) }}
                                </div>
                                <div class="text-xs text-gray-500 font-medium">
                                    {{ $order->items->count() }} {{ $order->items->count() === 1 ? 'producto' : 'productos' }}
                                </div>
                            @endif
                            {{-- Mesero --}}
                            <div class="text-xs text-gray-500 truncate">
                                👤 {{ $table->mesero?->name ?? 'Sin mesero' }}
                            </div>
                            {{-- Alerta de tiempo --}}
                            @if($timeAlert === 'danger')
                                <div class="text-[11px] font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded-full inline-block">
                                    ⚠️ Mucho tiempo
                                </div>
                            @elseif($timeAlert === 'warning')
                                <div class="text-[11px] font-bold text-yellow-700 bg-yellow-100 px-2 py-0.5 rounded-full inline-block">
                                    ⏳ 1+ hora
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Hover overlay --}}
                <div class="absolute inset-0 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-end justify-center pb-4
                            {{ $libre ? 'bg-green-500/10' : 'bg-red-500/10' }}">
                    <span class="text-sm font-bold {{ $libre ? 'text-green-700' : 'text-red-700' }} bg-white/90 px-4 py-1.5 rounded-full shadow">
                        {{ $libre ? '+ Abrir mesa' : '→ Ver pedido' }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>
