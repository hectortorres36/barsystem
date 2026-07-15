<div>
    @php
        $catIcons = [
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

    {{-- Header --}}
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Menú Roof Garden</h1>
            <p class="text-sm text-gray-400 mt-0.5">
                {{ $totalAvailable }} disponibles · {{ $totalAll - $totalAvailable }} desactivados · {{ $totalAll }} en total
            </p>
        </div>
        <button wire:click="openCreate"
                class="flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition shadow">
            + Agregar Producto
        </button>
    </div>

    {{-- Filtros --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5 space-y-3">

        {{-- Búsqueda --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.300ms="search" type="text"
                   placeholder="Buscar en el menú..."
                   class="w-full border border-gray-200 rounded-xl pl-9 pr-4 py-2.5 text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        {{-- Tipo: Comida / Bebida --}}
        <div class="flex gap-2">
            @foreach(['' => '🍴 Todos', 'comida' => '🍽️ Comida', 'bebida' => '🥤 Bebidas'] as $val => $label)
            <button wire:click="$set('filterType', '{{ $val }}')"
                    class="px-4 py-1.5 rounded-full text-xs font-semibold transition
                           {{ $filterType === $val
                               ? 'bg-blue-900 text-white shadow'
                               : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>

        {{-- Categorías --}}
        <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide">
            <button wire:click="$set('filterCategory', '')"
                    class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition
                           {{ $filterCategory === '' ? 'bg-gray-800 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Todas
            </button>
            @foreach($categories as $cat)
            <button wire:key="fcat-{{ $cat->id }}" wire:click="$set('filterCategory', '{{ $cat->id }}')"
                    class="shrink-0 flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-semibold transition
                           {{ $filterCategory == $cat->id ? 'bg-gray-800 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $catIcons[strtolower($cat->name)] ?? '🍴' }} {{ $cat->name }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Grid de productos agrupados por categoría --}}
    @php
        $grouped = $products->groupBy(fn($p) => $p->category->name);
    @endphp

    @if($products->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 py-20 text-center text-gray-400">
            <div class="text-5xl mb-3">🔍</div>
            <p class="text-sm">No se encontraron productos</p>
        </div>
    @else
        @foreach($grouped as $catName => $catProducts)
        @php $catIcon = $catIcons[strtolower($catName)] ?? '🍴'; @endphp
        <div class="mb-6">
            {{-- Título de categoría --}}
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xl">{{ $catIcon }}</span>
                <h2 class="text-base font-bold text-gray-700 uppercase tracking-wide">{{ $catName }}</h2>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">{{ $catProducts->count() }}</span>
                <div class="flex-1 border-b border-dashed border-gray-200"></div>
            </div>

            {{-- Tarjetas de productos --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                @foreach($catProducts as $product)
                <div wire:key="prod-{{ $product->id }}"
                     class="group bg-white rounded-xl border transition
                            {{ $product->available ? 'border-gray-100 shadow-sm hover:shadow-md hover:border-gray-300' : 'border-dashed border-gray-300 opacity-60' }}">
                    <div class="p-4">
                        {{-- Nombre y disponibilidad --}}
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <span class="font-semibold text-sm text-gray-800 leading-tight">{{ $product->name }}</span>
                            <button wire:click="toggleAvailable({{ $product->id }})"
                                    class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full transition
                                           {{ $product->available
                                               ? 'bg-green-100 text-green-700 hover:bg-red-100 hover:text-red-600'
                                               : 'bg-red-100 text-red-600 hover:bg-green-100 hover:text-green-700' }}">
                                {{ $product->available ? '✓ Activo' : '✕ Inactivo' }}
                            </button>
                        </div>

                        {{-- Precio --}}
                        <div class="text-xl font-extrabold text-blue-900 mb-3">
                            ${{ number_format($product->price, 2) }}
                        </div>

                        {{-- Acciones --}}
                        <div class="flex gap-2">
                            <button wire:click="openEdit({{ $product->id }})"
                                    class="flex-1 text-center text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 py-1.5 rounded-lg transition">
                                ✏️ Editar
                            </button>
                            <button wire:click="delete({{ $product->id }})"
                                    wire:confirm="¿Eliminar '{{ addslashes($product->name) }}'?"
                                    class="flex-1 text-center text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 py-1.5 rounded-lg transition">
                                🗑️ Eliminar
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Paginación --}}
        <div class="bg-white rounded-xl px-4 py-3 border border-gray-100 mt-2">
            {{ $products->links() }}
        </div>
    @endif

    {{-- Modal crear / editar --}}
    @if($showModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">

            <div class="px-6 pt-5 pb-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800">
                    {{ $editingId ? '✏️ Editar Producto' : '+ Nuevo Producto' }}
                </h2>
            </div>

            <form wire:submit="save" class="px-6 py-4 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                    <input wire:model="name" type="text" placeholder="Nombre del producto"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                    <select wire:model="category_id"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white">
                        <option value="">— Seleccionar categoría —</option>
                        @php $grouped = $allCategories->groupBy('type'); @endphp
                        @foreach(['comida' => '🍽️ Comida', 'bebida' => '🥤 Bebidas'] as $type => $typeLabel)
                            @if($grouped->has($type))
                            <optgroup label="{{ $typeLabel }}">
                                @foreach($grouped[$type] as $cat)
                                <option value="{{ $cat->id }}">
                                    {{ $catIcons[strtolower($cat->name)] ?? '🍴' }} {{ $cat->name }}
                                </option>
                                @endforeach
                            </optgroup>
                            @endif
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Precio *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">$</span>
                            <input wire:model="price" type="number" step="0.01" min="0" placeholder="0.00"
                                   class="w-full border border-gray-200 rounded-xl pl-7 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                        <input wire:model="stock" type="number" min="0" placeholder="99"
                               class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @error('stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descripción <span class="text-gray-400 font-normal">(opcional)</span></label>
                    <textarea wire:model="description" rows="2" placeholder="Descripción breve..."
                              class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none"></textarea>
                </div>

                <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
                    <input wire:model="available" type="checkbox" id="cb_available" class="w-4 h-4 accent-blue-900">
                    <label for="cb_available" class="text-sm text-gray-700 cursor-pointer select-none">
                        Disponible para la venta
                    </label>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="submit"
                            class="flex-1 bg-blue-900 hover:bg-blue-800 text-white py-2.5 rounded-xl text-sm font-bold transition shadow">
                        Guardar
                    </button>
                    <button type="button" wire:click="$set('showModal', false)"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-xl text-sm font-semibold transition">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
