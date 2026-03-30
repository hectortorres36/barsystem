<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Mesas</h1>
            <p class="text-sm text-gray-500 mt-0.5">Selecciona una mesa para gestionar el pedido</p>
        </div>
        <div class="flex items-center gap-3 text-sm">
            <span class="flex items-center gap-2 bg-green-50 text-green-700 px-4 py-2 rounded-full border border-green-200 font-semibold">
                <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>
                Libre
            </span>
            <span class="flex items-center gap-2 bg-red-50 text-red-700 px-4 py-2 rounded-full border border-red-200 font-semibold">
                <span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span>
                Ocupada
            </span>
        </div>
    </div>

    {{-- Grid de mesas --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
        @foreach($tables as $table)
            @php $libre = $table->status === 'libre'; @endphp

            <div wire:click="openTable({{ $table->id }})"
                 class="group relative cursor-pointer rounded-3xl transition-all duration-200 hover:scale-105 hover:shadow-2xl select-none
                        {{ $libre
                            ? 'bg-white border-2 border-green-300 shadow hover:border-green-500'
                            : 'bg-gradient-to-br from-red-50 to-orange-50 border-2 border-red-300 shadow-lg hover:border-red-500' }}">

                {{-- Badge número — esquina superior derecha --}}
                <div class="absolute -top-3 -right-3 w-10 h-10 rounded-full flex items-center justify-center text-sm font-extrabold shadow-md z-10
                            {{ $libre ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                    {{ $table->number }}
                </div>

                <div class="p-6 pt-7 text-center">
                    {{-- Ícono de mesa (grande) --}}
                    <div class="flex justify-center mb-4">
                        @if($libre)
                            {{-- Mesa libre: sillas vacías --}}
                            <svg class="w-24 h-24 text-green-400" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                {{-- superficie de la mesa --}}
                                <rect x="10" y="32" width="60" height="10" rx="5" fill="currentColor" opacity="0.25"/>
                                <rect x="14" y="33" width="52" height="8" rx="4" fill="currentColor"/>
                                {{-- patas --}}
                                <rect x="18" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                <rect x="56" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                {{-- sillas arriba (vacías) --}}
                                <rect x="10" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                                <rect x="52" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                                {{-- sillas abajo (vacías) --}}
                                <rect x="10" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                                <rect x="52" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.18"/>
                            </svg>
                        @else
                            {{-- Mesa ocupada: con personas --}}
                            <svg class="w-24 h-24 text-red-400" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                {{-- superficie --}}
                                <rect x="10" y="32" width="60" height="10" rx="5" fill="currentColor" opacity="0.25"/>
                                <rect x="14" y="33" width="52" height="8" rx="4" fill="currentColor"/>
                                {{-- patas --}}
                                <rect x="18" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                <rect x="56" y="41" width="6" height="18" rx="3" fill="currentColor" opacity="0.55"/>
                                {{-- personas arriba --}}
                                <circle cx="19" cy="12" r="6" fill="currentColor" opacity="0.6"/>
                                <circle cx="61" cy="12" r="6" fill="currentColor" opacity="0.6"/>
                                <rect x="10" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                                <rect x="52" y="18" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                                {{-- personas abajo --}}
                                <circle cx="19" cy="68" r="6" fill="currentColor" opacity="0.6"/>
                                <circle cx="61" cy="68" r="6" fill="currentColor" opacity="0.6"/>
                                <rect x="10" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                                <rect x="52" y="49" width="18" height="14" rx="5" fill="currentColor" opacity="0.45"/>
                            </svg>
                        @endif
                    </div>

                    {{-- Nombre de la mesa --}}
                    <div class="text-xl font-extrabold {{ $libre ? 'text-gray-700' : 'text-red-800' }}">
                        Mesa {{ $table->number }}
                    </div>
                    <div class="text-sm {{ $libre ? 'text-gray-400' : 'text-red-400' }} mt-0.5">
                        {{ $table->capacity }} personas
                    </div>

                    {{-- Estado --}}
                    @if($libre)
                        <div class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-green-600 bg-green-100 px-3 py-1.5 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse inline-block"></span>
                            Disponible
                        </div>
                    @else
                        <div class="mt-4 space-y-2">
                            <div class="flex items-center justify-center gap-1.5 text-sm text-red-600">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="font-semibold truncate max-w-[100px]">{{ $table->mesero?->name ?? 'Sin mesero' }}</span>
                            </div>
                            @if($table->activeOrder)
                                <div class="text-2xl font-extrabold text-red-700">
                                    ${{ number_format($table->activeOrder->total, 2) }}
                                </div>
                                <div class="text-xs text-orange-500 font-medium">
                                    {{ $table->activeOrder->items->count() }}
                                    {{ $table->activeOrder->items->count() === 1 ? 'producto' : 'productos' }}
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

    {{-- Resumen inferior --}}
    @php
        $total    = $tables->count();
        $ocupadas = $tables->where('status', 'ocupada')->count();
        $libres   = $total - $ocupadas;
    @endphp
    <div class="mt-8 flex flex-wrap gap-3">
        <div class="bg-gray-50 border border-gray-200 rounded-xl px-5 py-3 text-sm text-gray-600 flex items-center gap-2">
            <span class="text-lg font-extrabold text-gray-800">{{ $total }}</span> mesas en total
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl px-5 py-3 text-sm text-green-700 flex items-center gap-2">
            <span class="text-lg font-extrabold">{{ $libres }}</span> libres
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3 text-sm text-red-700 flex items-center gap-2">
            <span class="text-lg font-extrabold">{{ $ocupadas }}</span> ocupadas
        </div>
    </div>
</div>
