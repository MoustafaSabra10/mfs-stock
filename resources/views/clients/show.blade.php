@extends('layouts.app')
@section('title', 'Client — ' . $clientName)
@section('content')
@php use App\Helpers\Currency; @endphp

<div class="space-y-6 max-w-5xl">

    {{-- Hero Header --}}
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200/50">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('clients.index') }}" class="w-9 h-9 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center transition-colors flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="w-14 h-14 rounded-2xl bg-white/20 border-2 border-white/30 flex items-center justify-center text-2xl font-extrabold flex-shrink-0">
                    {{ strtoupper(substr($clientName, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight">{{ $clientName }}</h1>
                    <p class="text-indigo-200 text-sm mt-0.5">
                        {{ $orders->count() }} order(s)
                        @if($orders->isNotEmpty())
                            · since {{ $orders->last()->sold_at->format('d M Y') }}
                        @endif
                    </p>
                </div>
            </div>

            {{-- Quick stats inline --}}
            <div class="flex gap-6 text-right">
                <div>
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">Revenue</p>
                    <p class="text-xl font-extrabold mt-0.5">{{ Currency::usd($orders->sum('total_revenue')) }}</p>
                    <p class="text-indigo-300 text-xs">{{ Currency::lbp($orders->sum('total_revenue')) }}</p>
                </div>
                <div class="border-l border-white/20 pl-6">
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">Profit</p>
                    <p class="text-xl font-extrabold mt-0.5 text-emerald-300">{{ Currency::usd($orders->sum('profit')) }}</p>
                    <p class="text-indigo-300 text-xs">{{ Currency::lbp($orders->sum('profit')) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Products --}}
    @if($topProducts->isNotEmpty())
    <div class="page-card p-6">
        <div class="flex items-center gap-2.5 mb-5">
            <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center text-base shadow-sm">🏆</div>
            <h2 class="font-bold text-slate-800">Favourite Products</h2>
            <span class="text-xs text-slate-400 ml-auto">by pieces bought</span>
        </div>
        <div class="space-y-2">
            @foreach($topProducts as $i => $tp)
            <div class="flex items-center gap-3 p-3 rounded-xl {{ $i === 0 ? 'bg-amber-50 border border-amber-100' : 'bg-slate-50' }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold flex-shrink-0
                    {{ $i === 0 ? 'bg-amber-200 text-amber-800' : ($i === 1 ? 'bg-slate-200 text-slate-600' : 'bg-slate-100 text-slate-400') }}">
                    {{ $i + 1 }}
                </span>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-slate-800 text-sm">{{ $tp->product->name }}</p>
                    <p class="text-xs text-slate-400">{{ $tp->product->sizes }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-bold text-indigo-600">{{ $tp->total_series }} series · {{ $tp->total_pieces }} pcs</p>
                    <p class="text-xs text-slate-400">{{ Currency::usd($tp->total_revenue) }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Order History --}}
    <div>
        <div class="flex items-center gap-2.5 mb-4">
            <div class="w-9 h-9 bg-gradient-to-br from-slate-500 to-slate-700 rounded-xl flex items-center justify-center text-base shadow-sm">🕐</div>
            <h2 class="font-bold text-slate-800 text-lg">Order History</h2>
            <span class="ml-auto text-xs text-slate-400">{{ $orders->count() }} total</span>
        </div>

        @if($orders->isEmpty())
            <div class="page-card p-10 text-center">
                <p class="text-slate-400 text-sm">No orders yet.</p>
            </div>
        @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="page-card overflow-hidden">

                {{-- Order header bar --}}
                <div class="flex items-center justify-between px-5 py-4 bg-gradient-to-r from-slate-50 to-indigo-50/40 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-extrabold text-indigo-700">#{{ $orders->count() - $loop->index }}</span>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Order {{ $orders->count() - $loop->index }}</p>
                            <p class="text-xs text-slate-400">{{ $order->sold_at->format('d M Y') }} · {{ $order->sold_at->format('H:i') }} · {{ $order->items->count() }} product(s)</p>
                        </div>
                    </div>

                    {{-- Financials + Actions --}}
                    <div class="flex items-center gap-4">
                        {{-- Revenue --}}
                        <div class="text-right hidden sm:block">
                            <p class="text-xs text-slate-400 font-medium">Revenue</p>
                            <p class="text-sm font-bold text-slate-700">{{ Currency::usd($order->total_revenue) }}</p>
                            <p class="text-xs text-slate-400">{{ Currency::lbp($order->total_revenue) }}</p>
                        </div>
                        {{-- Profit highlighted --}}
                        <div class="text-right bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-2">
                            <p class="text-xs text-emerald-500 font-semibold uppercase tracking-wider">Profit</p>
                            <p class="text-base font-extrabold text-emerald-600">{{ Currency::usd($order->profit) }}</p>
                            <p class="text-xs text-emerald-400">{{ Currency::lbp($order->profit) }}</p>
                        </div>
                        {{-- Action buttons --}}
                        <div class="flex flex-col gap-1.5 flex-shrink-0">
                            <a href="{{ route('orders.show', $order) }}"
                               class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors text-center whitespace-nowrap">
                                Details →
                            </a>
                            <a href="{{ route('orders.invoice', $order) }}" target="_blank"
                               class="text-xs font-medium text-slate-500 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-lg transition-colors text-center whitespace-nowrap">
                                🖨 Invoice
                            </a>
                            <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                  onsubmit="return confirm('Delete Order {{ $orders->count() - $loop->index }}?\nStock will be restored. This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full text-xs font-medium text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap">
                                    🗑 Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Items table --}}
                <div class="divide-y divide-slate-50">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-4 px-5 py-3">
                        {{-- Product info --}}
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-slate-800 text-sm">{{ $item->product->name }}</p>
                            <p class="text-xs text-slate-400">{{ $item->product->sizes }}</p>
                        </div>
                        {{-- Qty --}}
                        <div class="text-center flex-shrink-0">
                            <span class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-lg">
                                {{ $item->series_sold }} series · {{ $item->pieces_sold }} pcs
                            </span>
                        </div>
                        {{-- Price per piece --}}
                        <div class="text-center flex-shrink-0 min-w-[80px]">
                            <p class="text-xs font-semibold {{ $item->sell_per_piece < $item->product->sell_per_piece ? 'text-orange-600' : 'text-slate-600' }}">
                                {{ Currency::usd($item->sell_per_piece) }}/pc
                            </p>
                            @if($item->sell_per_piece < $item->product->sell_per_piece)
                            <span class="text-xs text-orange-400 font-medium">discounted</span>
                            @endif
                        </div>
                        {{-- Line total --}}
                        <div class="text-right flex-shrink-0 min-w-[80px]">
                            <p class="font-extrabold text-slate-800 text-sm">{{ Currency::usd($item->total_revenue) }}</p>
                            <p class="text-xs text-slate-400">{{ Currency::lbp($item->total_revenue) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection
