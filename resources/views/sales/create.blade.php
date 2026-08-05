@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
<div class="max-w-lg mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('sales.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Record Sale</h1>
            <p class="text-sm text-gray-500">Log a new wholesale transaction</p>
        </div>
    </div>

    <form action="{{ route('sales.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">

            {{-- Product --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product <span class="text-red-500">*</span></label>
                @if($products->isEmpty())
                    <p class="text-sm text-gray-400">No products found. <a href="{{ route('products.create') }}" class="text-indigo-600 hover:underline">Add a product first →</a></p>
                @else
                <select name="product_id"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('product_id') border-red-400 @enderror">
                    <option value="">— Select product —</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} — {{ $product->sizes }} ({{ $product->stock_series }} series / {{ $product->total_pieces }} pcs in stock)
                    </option>
                    @endforeach
                </select>
                @error('product_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @endif
            </div>

            {{-- Client Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Client Name <span class="text-red-500">*</span></label>
                <input type="text" name="client_name" value="{{ old('client_name') }}"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('client_name') border-red-400 @enderror"
                       placeholder="e.g. Karim Wholesale">
                @error('client_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Series sold --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Series (Packs) Sold <span class="text-red-500">*</span></label>
                <input type="number" name="series_sold" value="{{ old('series_sold') }}" min="1"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('series_sold') border-red-400 @enderror"
                       placeholder="e.g. 10">
                <p class="text-xs text-gray-400 mt-1">Pieces sold = Series sold × Pieces per series (calculated automatically).</p>
                @error('series_sold') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            {{-- Info box --}}
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 text-xs text-indigo-700 space-y-1">
                <p class="font-semibold">How profit is calculated:</p>
                <p>Pieces Sold = Series Sold × Pieces per Series</p>
                <p>Revenue = Sell Price/pc × Pieces Sold</p>
                <p>Cost = Cost Price/pc × Pieces Sold</p>
                <p>Profit = Revenue − Cost</p>
                <p class="text-indigo-400 mt-2">Stock is decremented automatically after saving.</p>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('sales.index') }}"
               class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-colors">
                Record Sale
            </button>
        </div>
    </form>
</div>
@endsection
