@extends('layouts.app')
@section('title', 'Restock Product')
@section('content')

<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('restock.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Restock Product</h1>
            <p class="text-sm text-gray-500">Add new series to your stock</p>
        </div>
    </div>

    <form action="{{ route('restock.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">

            {{-- Product selector --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product <span class="text-red-500">*</span></label>
                <select name="product_id" id="productSelect" onchange="updateProductInfo()"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('product_id') border-red-400 @enderror">
                    <option value="">— Select product —</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}"
                            data-stock="{{ $p->stock_series }}"
                            data-cost="{{ $p->cost_per_piece }}"
                            {{ (old('product_id', $preselectedId) == $p->id) ? 'selected' : '' }}>
                        {{ $p->name }}
                        @if($p->reference_code) [{{ $p->reference_code }}] @endif
                        — {{ $p->sizes }}
                        ({{ $p->stock_series }} in stock)
                    </option>
                    @endforeach
                </select>
                @error('product_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Current stock info box --}}
            <div id="stockInfo" class="hidden bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 text-sm text-indigo-700">
                Current stock: <span id="currentStock" class="font-bold"></span> series
            </div>

            {{-- Series to add --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Series to Add <span class="text-red-500">*</span></label>
                <input type="number" name="series_added" value="{{ old('series_added') }}" min="1"
                       id="seriesInput"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('series_added') border-red-400 @enderror"
                       placeholder="e.g. 10">
                @error('series_added') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Cost per piece (optional override) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Cost per Piece <span class="text-gray-400 font-normal">(optional — overrides product default)</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                    <input type="number" name="cost_per_piece" value="{{ old('cost_per_piece') }}" step="0.01" min="0"
                           id="costInput"
                           class="w-full border border-gray-200 rounded-xl pl-7 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('cost_per_piece') border-red-400 @enderror"
                           placeholder="Leave blank to keep product default">
                </div>
                @error('cost_per_piece') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="notes" rows="3"
                          class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none @error('notes') border-red-400 @enderror"
                          placeholder="e.g. Supplier: ABC, Batch #123">{{ old('notes') }}</textarea>
                @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Arrived checkbox --}}
            <label id="arrivedLabel"
                   class="flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-colors
                          {{ old('arrived') ? 'border-green-400 bg-green-50' : 'border-gray-200 bg-gray-50 hover:border-green-300' }}">
                <input type="checkbox" name="arrived" value="1"
                       id="arrivedCheck"
                       onchange="toggleArrivedStyle()"
                       {{ old('arrived') ? 'checked' : '' }}
                       class="w-5 h-5 rounded text-green-600 accent-green-600">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Stock already arrived</p>
                    <p class="text-xs text-gray-400 mt-0.5">Check this if the goods are already physically in your warehouse. The stock count will update immediately.</p>
                    <p class="text-xs text-gray-400 mt-0.5">Leave unchecked if you're just logging an order — you can mark it arrived later when it lands.</p>
                </div>
            </label>

        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('restock.index') }}"
               class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
            </a>
            <button type="submit" id="submitBtn"
                    class="px-6 py-2 text-sm font-medium bg-green-600 hover:bg-green-700 text-white rounded-xl transition-colors">
                Log Restock Order
            </button>
        </div>
    </form>
</div>

<script>
function updateProductInfo() {
    const select = document.getElementById('productSelect');
    const option = select.options[select.selectedIndex];
    const info   = document.getElementById('stockInfo');
    const stock  = document.getElementById('currentStock');
    const cost   = document.getElementById('costInput');

    if (option.value) {
        info.classList.remove('hidden');
        stock.textContent = option.dataset.stock;
        if (!cost.value) {
            cost.placeholder = 'Default: $' + parseFloat(option.dataset.cost).toFixed(2);
        }
    } else {
        info.classList.add('hidden');
    }
}
// Trigger on page load if pre-selected
document.addEventListener('DOMContentLoaded', updateProductInfo);

function toggleArrivedStyle() {
    const check  = document.getElementById('arrivedCheck');
    const label  = document.getElementById('arrivedLabel');
    const btn    = document.getElementById('submitBtn');
    if (check.checked) {
        label.classList.remove('border-gray-200', 'bg-gray-50', 'hover:border-green-300');
        label.classList.add('border-green-400', 'bg-green-50');
        btn.textContent = 'Add to Stock Now';
    } else {
        label.classList.remove('border-green-400', 'bg-green-50');
        label.classList.add('border-gray-200', 'bg-gray-50', 'hover:border-green-300');
        btn.textContent = 'Log Restock Order';
    }
}
</script>
@endsection
