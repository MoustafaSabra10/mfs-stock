@extends('layouts.app')

@section('title', 'Series')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Size Series</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $series->count() }} series defined</p>
        </div>
        <a href="{{ route('series.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Series
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($series->isEmpty())
            <div class="p-12 text-center">
                <p class="text-gray-400 text-sm">No series defined yet. <a href="{{ route('series.create') }}" class="text-indigo-600 hover:underline">Add your first series →</a></p>
            </div>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Sizes</th>
                    <th class="px-6 py-4 text-center">Pcs / Pack</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($series as $s)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $s->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $s->sizes }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-indigo-50 text-indigo-700 font-semibold text-xs px-2 py-1 rounded-lg">
                            {{ $s->pieces_per_pack }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('series.edit', $s) }}"
                               class="text-sm font-medium text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('series.destroy', $s) }}" method="POST"
                                  onsubmit="return confirm('Delete series {{ addslashes($s->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-sm font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
