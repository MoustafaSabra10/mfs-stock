@extends('layouts.app')
@section('title', 'Orders')
@section('content')
@php use App\Helpers\Currency; @endphp

<div class="space-y-5 max-w-6xl">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Orders</h1>
            <p class="text-sm text-slate-400 mt-0.5">
                {{ $orders->count() }} order(s)
                @if($clientFilter) · filtered for <span class="font-semibold text-indigo-600">{{ $clientFilter }}</span> @endif
            </p>
        </div>
        <a href="{{ route('orders.create') }}"
           class="btn-primary inline-flex items-center gap-2 text-sm font-semibold px-4 py-2.5 rounded-xl">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Order
        </a>
    </div>

    {{-- Search bar --}}
    <form method="GET" action="{{ route('orders.index') }}" class="flex gap-2">
        <div class="relative flex-1">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="client" value="{{ $clientFilter }}" list="client-list"
                   placeholder="Search by client name…"
                   class="w-full pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300 bg-white">
            <datalist id="client-list">
                @foreach($clients as $c)<option value="{{ $c }}">@endforeach
            </datalist>
        </div>
        <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-colors">Search</button>
        @if($clientFilter)
        <a href="{{ route('orders.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">Clear</a>
        @endif
    </form>

    {{-- Orders --}}
    @if($orders->isEmpty())
        <div class="page-card p-12 text-center">
            <p class="text-slate-400 text-sm">
                @if($clientFilter)
                    No orders found for "{{ $clientFilter }}". <a href="{{ route('orders.index') }}" class="text-indigo-600 hover:underline">Show all →</a>
                @else
                    No orders yet. <a href="{{ route('orders.create') }}" class="text-indigo-600 hover:underline">Record your first sale →</a>
                @endif
            </p>
        </div>
    @else

    <div class="page-card overflow-hidden">
        {{-- Table header --}}
        <div class="grid grid-cols-12 px-5 py-3 bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
            <div class="col-span-1">Date</div>
            <div class="col-span-3">Client</div>
            <div class="col-span-3">Products</div>
            <div class="col-span-2 text-right">Revenue</div>
            <div class="col-span-2 text-right">Profit</div>
            <div class="col-span-1"></div>
        </div>

        <div class="divide-y divide-slate-50">
            @foreach($orders as $order)
            <div>
                {{-- Order row --}}
                <div class="grid grid-cols-12 px-5 py-4 items-center hover:bg-indigo-50/30 transition-colors">

                    {{-- Date --}}
                    <div class="col-span-1">
                        <p class="text-xs font-bold text-slate-700">{{ $order->sold_at->format('d M') }}</p>
                        <p class="text-xs text-slate-400">{{ $order->sold_at->format('Y') }}</p>
                    </div>

                    {{-- Client --}}
                    <div class="col-span-3 flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-xs font-extrabold text-indigo-700 flex-shrink-0">
                            {{ strtoupper(substr($order->client_name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('clients.show', urlencode($order->client_name)) }}"
                               class="text-sm font-semibold text-indigo-700 hover:underline truncate block">{{ $order->client_name }}</a>
                            <p class="text-xs text-slate-400">{{ $order->sold_at->format('H:i') }}</p>
                        </div>
                    </div>

                    {{-- Products inline --}}
                    <div class="col-span-3">
                        <div class="space-y-0.5">
                            @foreach($order->items->take(2) as $item)
                            <p class="text-xs text-slate-600 truncate">
                                <span class="font-semibold">{{ $item->series_sold }}×</span> {{ $item->product->name }}
                                <span class="text-slate-400">({{ $item->pieces_sold }} pcs)</span>
                            </p>
                            @endforeach
                            @if($order->items->count() > 2)
                            <p class="text-xs text-slate-400">+{{ $order->items->count() - 2 }} more…</p>
                            @endif
                        </div>
                    </div>

                    {{-- Revenue --}}
                    <div class="col-span-2 text-right">
                        <p class="text-sm font-bold text-slate-700">{{ Currency::usd($order->total_revenue) }}</p>
                        <p class="text-xs text-slate-400">{{ Currency::lbp($order->total_revenue) }}</p>
                    </div>

                    {{-- Profit --}}
                    <div class="col-span-2 text-right">
                        <p class="text-sm font-extrabold text-emerald-600">{{ Currency::usd($order->profit) }}</p>
                        <p class="text-xs text-slate-400">{{ Currency::lbp($order->profit) }}</p>
                    </div>

                    {{-- Actions --}}
                    <div class="col-span-1 flex items-center justify-end gap-1.5">
                        <a href="{{ route('orders.show', $order) }}"
                           class="p-1.5 text-indigo-600 hover:bg-indigo-100 rounded-lg transition-colors" title="Details">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <a href="{{ route('orders.invoice', $order) }}" target="_blank"
                           class="p-1.5 text-slate-400 hover:bg-slate-100 rounded-lg transition-colors" title="Invoice">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Footer totals --}}
        <div class="grid grid-cols-12 px-5 py-4 bg-gradient-to-r from-slate-50 to-indigo-50/40 border-t-2 border-slate-100 items-center">
            <div class="col-span-7">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ $orders->count() }} orders total</p>
            </div>
            <div class="col-span-2 text-right">
                <p class="text-sm font-extrabold text-slate-700">{{ Currency::usd($orders->sum('total_revenue')) }}</p>
                <p class="text-xs text-slate-400">{{ Currency::lbp($orders->sum('total_revenue')) }}</p>
            </div>
            <div class="col-span-2 text-right">
                <p class="text-sm font-extrabold text-emerald-600">{{ Currency::usd($orders->sum('profit')) }}</p>
                <p class="text-xs text-slate-400">{{ Currency::lbp($orders->sum('profit')) }}</p>
            </div>
            <div class="col-span-1"></div>
        </div>
    </div>

    @endif
</div>
@endsection
