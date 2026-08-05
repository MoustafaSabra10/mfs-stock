@extends('layouts.app')

@section('title', 'Products')

@section('content')
@php use App\Helpers\Currency; @endphp
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Products</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $products->count() }} product(s) in catalogue</p>
        </div>
        <a href="{{ route('products.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Product
        </a>
    </div>

    @if($products->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <p class="text-gray-400 text-sm">No products yet. <a href="{{ route('products.create') }}" class="text-indigo-600 hover:underline">Add your first product →</a></p>
        </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">

            {{-- Image --}}
            <div class="h-44 bg-gray-50 flex items-center justify-center overflow-hidden relative group">
                @if($product->image_path)
                    @php
                        $path = $product->image_path;
                        if (str_starts_with($path, 'product-images/')) {
                            $imgUrl = asset($path);
                        } elseif (preg_match('/^[A-Za-z]:/', $path)) {
                            $imgUrl = route('products.image', $product);
                        } else {
                            $imgUrl = Storage::url($path);
                        }
                    @endphp
                    <img src="{{ $imgUrl }}"
                         alt="{{ $product->name }}"
                         class="h-full w-full object-cover cursor-zoom-in"
                         onclick="openLightbox(this.src, '{{ addslashes($product->name) }}')"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    {{-- Zoom overlay hint (shows on hover) --}}
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors pointer-events-none flex items-center justify-center">
                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm4-8H7m4-4v8"/>
                        </svg>
                    </div>
                    <div class="flex-col items-center gap-2 text-gray-300 hidden">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs">No image</span>
                    </div>
                @else
                    <div class="flex flex-col items-center gap-2 text-gray-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs">No image</span>
                    </div>
                @endif
            </div>

            <div class="p-5 flex-1 flex flex-col gap-4">

                {{-- Name + low stock badge --}}
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-gray-900 text-base">{{ $product->name }}</h2>
                        @if($product->reference_code)
                        <p class="text-xs font-mono text-indigo-400 mt-0.5">{{ $product->reference_code }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-0.5">Sizes: {{ $product->sizes }}</p>
                    </div>
                    @if($product->hasLowStock())
                        <span class="text-xs bg-yellow-100 text-yellow-700 font-semibold px-2 py-1 rounded-lg whitespace-nowrap flex-shrink-0">⚠ Low Stock</span>
                    @endif
                </div>

                {{-- Series info --}}
                <div class="bg-gray-50 rounded-xl p-3 grid grid-cols-3 gap-3 text-center text-xs">
                    <div>
                        <p class="text-gray-400">Pcs / Series</p>
                        <p class="font-bold text-gray-800 text-sm mt-0.5">{{ $product->pieces_per_series }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Series in Stock</p>
                        <p class="font-bold text-indigo-600 text-sm mt-0.5">{{ $product->stock_series }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Total Pieces</p>
                        <p class="font-bold text-green-600 text-sm mt-0.5">{{ $product->total_pieces }}</p>
                    </div>
                </div>

                {{-- Pricing --}}
                @php $margin = $product->cost_per_piece > 0 ? (($product->sell_per_piece - $product->cost_per_piece) / $product->cost_per_piece) * 100 : 0; @endphp
                <div class="grid grid-cols-3 gap-3 text-xs text-center">
                    <div>
                        <p class="text-gray-400">Cost/pc</p>
                        <p class="font-semibold text-gray-700">{{ Currency::usd($product->cost_per_piece) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Sell/pc</p>
                        <p class="font-semibold text-indigo-600">{{ Currency::usd($product->sell_per_piece) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Margin</p>
                        <p class="font-semibold {{ $margin < 10 ? 'text-red-500' : 'text-green-600' }}">{{ number_format($margin, 1) }}%</p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2 mt-auto pt-1">
                    <a href="{{ route('products.edit', $product) }}"
                       class="flex-1 text-center text-sm font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-xl transition-colors">
                        Edit
                    </a>
                    <a href="{{ route('restock.create', ['product_id' => $product->id]) }}"
                       class="text-sm font-medium bg-green-50 hover:bg-green-100 text-green-700 px-3 py-2 rounded-xl transition-colors">
                        + Stock
                    </a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-sm font-medium bg-red-50 hover:bg-red-100 text-red-600 px-3 py-2 rounded-xl transition-colors">
                            ✕
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Lightbox modal --}}
<div id="lightbox"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm"
     onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors" onclick="closeLightbox()">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
    <img id="lightbox-img" src="" alt=""
         class="max-h-[90vh] max-w-[90vw] object-contain rounded-xl shadow-2xl"
         onclick="event.stopPropagation()">
    <p id="lightbox-caption" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/70 text-sm font-medium"></p>
</div>

<script>
function openLightbox(src, name) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = name;
    lb.classList.remove('hidden');
    lb.classList.add('flex');
    document.addEventListener('keydown', _lbKey);
}
function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
    document.removeEventListener('keydown', _lbKey);
}
function _lbKey(e) { if (e.key === 'Escape') closeLightbox(); }
</script>
@endsection
