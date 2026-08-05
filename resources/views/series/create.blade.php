@extends('layouts.app')

@section('title', 'Add Series')

@section('content')
<div class="max-w-lg mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('series.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Add Series</h1>
            <p class="text-sm text-gray-500">Define a new size series</p>
        </div>
    </div>

    <form action="{{ route('series.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Series Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('name') border-red-400 @enderror"
                       placeholder="e.g. 3M-12M, 1Y-3Y">
                <p class="text-xs text-gray-400 mt-1">A short descriptive name for this size range.</p>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Sizes --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sizes <span class="text-red-500">*</span></label>
                <input type="text" name="sizes" value="{{ old('sizes') }}"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('sizes') border-red-400 @enderror"
                       placeholder="e.g. 3M, 6M, 9M, 12M">
                <p class="text-xs text-gray-400 mt-1">Comma-separated list of individual sizes included.</p>
                @error('sizes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pieces per pack --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pieces per Pack <span class="text-red-500">*</span></label>
                <input type="number" name="pieces_per_pack" value="{{ old('pieces_per_pack') }}" min="1" max="127"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('pieces_per_pack') border-red-400 @enderror"
                       placeholder="e.g. 4">
                <p class="text-xs text-gray-400 mt-1">Number of individual pieces in one pack.</p>
                @error('pieces_per_pack')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('series.index') }}"
               class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-colors">
                Create Series
            </button>
        </div>
    </form>
</div>
@endsection
