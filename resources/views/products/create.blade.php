@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Add Product</h1>
            <p class="text-sm text-gray-500">Create a new product series</p>
        </div>
    </div>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">

            {{-- Reference Code --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reference Code</label>
                <input type="text" name="reference_code" value="{{ old('reference_code', $nextCode) }}"
                       class="w-full border border-indigo-200 bg-indigo-50 rounded-xl px-3 py-2 text-sm font-mono font-semibold text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('reference_code') border-red-400 @enderror"
                       placeholder="{{ $nextCode }}">
                <p class="text-xs text-gray-400 mt-1">Auto-generated — you can change it if needed.</p>
                @error('reference_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('name') border-red-400 @enderror"
                       placeholder="e.g. Rainbow Onesie Set">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Sizes --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Size Range <span class="text-red-500">*</span></label>
                <input type="text" name="sizes" value="{{ old('sizes') }}"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('sizes') border-red-400 @enderror"
                       placeholder="e.g. 3M, 6M, 9M, 12M">
                <p class="text-xs text-gray-400 mt-1">List all sizes included in one series pack.</p>
                @error('sizes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Pieces per series --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pieces per Series <span class="text-red-500">*</span></label>
                <input type="number" name="pieces_per_series" value="{{ old('pieces_per_series') }}" min="1" max="127"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('pieces_per_series') border-red-400 @enderror"
                       placeholder="e.g. 4">
                <p class="text-xs text-gray-400 mt-1">How many individual pieces are in one series pack.</p>
                @error('pieces_per_series') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Prices --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cost Price / Piece <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                        <input type="number" name="cost_per_piece" value="{{ old('cost_per_piece') }}" step="0.01" min="0"
                               class="w-full border border-gray-200 rounded-xl pl-7 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('cost_per_piece') border-red-400 @enderror"
                               placeholder="0.00">
                    </div>
                    @error('cost_per_piece') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sell Price / Piece <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                        <input type="number" name="sell_per_piece" value="{{ old('sell_per_piece') }}" step="0.01" min="0"
                               class="w-full border border-gray-200 rounded-xl pl-7 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('sell_per_piece') border-red-400 @enderror"
                               placeholder="0.00">
                    </div>
                    @error('sell_per_piece') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Stock & threshold --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Series in Stock <span class="text-red-500">*</span></label>
                    <input type="number" name="stock_series" value="{{ old('stock_series', 0) }}" min="0"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('stock_series') border-red-400 @enderror"
                           placeholder="0">
                    <p class="text-xs text-gray-400 mt-1">Number of packs currently in stock.</p>
                    @error('stock_series') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Low Stock Alert At <span class="text-red-500">*</span></label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 5) }}" min="0"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('low_stock_threshold') border-red-400 @enderror"
                           placeholder="5">
                    <p class="text-xs text-gray-400 mt-1">Warn when stock drops to or below this.</p>
                    @error('low_stock_threshold') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Auto-calculated preview --}}
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 text-sm text-indigo-800">
                <p class="font-semibold mb-1">Total pieces in stock will be calculated automatically:</p>
                <p class="text-indigo-600 font-mono">Total Pieces = Series in Stock × Pieces per Series</p>
            </div>

            {{-- Image --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image <span class="text-gray-400 font-normal">(optional)</span></label>
                <input type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none @error('image') border-red-400 @enderror">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG, or WebP — max 2MB</p>
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('products.index') }}"
               class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-colors">
                Create Product
            </button>
        </div>
    </form>
</div>
@endsection
