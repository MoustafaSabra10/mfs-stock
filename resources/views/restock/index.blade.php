@extends('layouts.app')
@section('title', 'Restock Log')
@section('content')
@php use App\Helpers\Currency; @endphp

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Restock Log</h1>
            <p class="text-sm text-gray-500">
                {{ $logs->count() }} total ·
                <span class="text-yellow-600 font-medium">{{ $logs->where('arrived', false)->count() }} pending</span> ·
                <span class="text-green-600 font-medium">{{ $logs->where('arrived', true)->count() }} arrived</span>
            </p>
        </div>
        <a href="{{ route('restock.create') }}"
           class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Restock Product
        </a>
    </div>

    @if($logs->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <p class="text-gray-400 text-sm">No restocks recorded yet.</p>
            <a href="{{ route('restock.create') }}" class="mt-3 inline-block text-indigo-600 text-sm hover:underline">Add first restock →</a>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100 bg-gray-50">
                        <th class="px-6 py-3 font-semibold">Date</th>
                        <th class="px-6 py-3 font-semibold">Product</th>
                        <th class="px-6 py-3 font-semibold text-center">Qty</th>
                        <th class="px-6 py-3 font-semibold text-right">Cost / Piece</th>
                        <th class="px-6 py-3 font-semibold">Notes</th>
                        <th class="px-6 py-3 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($logs as $log)
                    <tr class="hover:bg-gray-50 transition-colors {{ !$log->arrived ? 'bg-yellow-50/40' : '' }}">
                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                            {{ $log->restocked_at->format('d M Y') }}
                            <span class="text-gray-300 text-xs block">{{ $log->restocked_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($log->product)
                                <p class="font-semibold text-gray-800">
                                    {{ $log->product->name }}
                                    @if($log->product->trashed())
                                        <span class="text-xs text-gray-400 font-normal">(removed)</span>
                                    @endif
                                </p>
                                @if($log->product->reference_code)
                                <p class="text-xs font-mono text-indigo-400">{{ $log->product->reference_code }}</p>
                                @endif
                                <p class="text-xs text-gray-400">{{ $log->product->sizes }}</p>
                            @else
                                <p class="text-sm text-gray-400 italic">Product removed</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold px-3 py-1 rounded-lg text-xs
                                {{ $log->arrived ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                +{{ $log->series_added }} series
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-gray-600">
                            @if($log->cost_per_piece)
                                {{ Currency::usd($log->cost_per_piece) }}
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-xs max-w-xs">
                            {{ $log->notes ?: '—' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($log->arrived)
                                <div>
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 font-semibold text-xs px-3 py-1.5 rounded-xl">
                                        ✓ Arrived
                                    </span>
                                    @if($log->arrived_at)
                                    <p class="text-xs text-gray-400 mt-1">{{ $log->arrived_at->format('d M Y') }}</p>
                                    @endif
                                </div>
                            @else
                                <form method="POST" action="{{ route('restock.arrive', $log) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold text-xs px-3 py-1.5 rounded-xl transition-colors cursor-pointer border border-yellow-300">
                                        📦 Mark Arrived
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Summary footer --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4 flex flex-wrap justify-end gap-8 text-sm font-semibold text-gray-700">
            <span>Total Restocks: {{ $logs->count() }}</span>
            <span class="text-yellow-600">Pending: {{ $logs->where('arrived', false)->count() }} orders</span>
            <span class="text-green-600">Arrived: {{ $logs->where('arrived', true)->sum('series_added') }} series added to stock</span>
        </div>
    @endif

</div>
@endsection
