@extends('layouts.app')
@section('title', 'Settings')
@section('content')

<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
        <p class="text-sm text-gray-500">Configure your shop preferences</p>
    </div>

    {{-- General Settings --}}
    <form action="{{ route('settings.update') }}" method="POST">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h2 class="font-semibold text-gray-800 text-base border-b border-gray-100 pb-3">General</h2>

            {{-- Shop name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Shop Name</label>
                <input type="text" name="shop_name" value="{{ old('shop_name', $shopName) }}"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('shop_name') border-red-400 @enderror"
                       placeholder="MFS">
                @error('shop_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- LBP rate --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">USD → LBP Exchange Rate</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">1$ =</span>
                    <input type="number" name="lbp_rate" value="{{ old('lbp_rate', $lbpRate) }}"
                           class="w-full border border-gray-200 rounded-xl pl-12 pr-16 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('lbp_rate') border-red-400 @enderror"
                           placeholder="89500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">L.L</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Used to show all prices in Lebanese Lira throughout the app.</p>
                @error('lbp_rate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Low stock threshold --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Low Stock Alert Threshold</label>
                <input type="number" name="low_stock" value="{{ old('low_stock', $lowStock) }}" min="0"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('low_stock') border-red-400 @enderror"
                       placeholder="5">
                <p class="text-xs text-gray-400 mt-1">Show a warning when any product's stock drops to or below this number of series.</p>
                @error('low_stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        <div class="flex justify-end mt-4">
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-colors">
                Save Settings
            </button>
        </div>
    </form>

    {{-- Change Password --}}
    <form action="{{ route('settings.password') }}" method="POST">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h2 class="font-semibold text-gray-800 text-base border-b border-gray-100 pb-3">Change Password</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                <input type="password" name="current_password"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('current_password') border-red-400 @enderror"
                       placeholder="••••••••">
                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input type="password" name="new_password"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 @error('new_password') border-red-400 @enderror"
                       placeholder="••••••••">
                @error('new_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                <input type="password" name="new_password_confirmation"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300"
                       placeholder="••••••••">
            </div>

        </div>

        <div class="flex justify-end mt-4">
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium bg-red-600 hover:bg-red-700 text-white rounded-xl transition-colors">
                Change Password
            </button>
        </div>
    </form>

    {{-- Info box --}}
    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 text-sm text-gray-500">
        <p class="font-semibold text-gray-700 mb-1">Logged in as</p>
        <p>{{ session('user_name', 'Admin') }}</p>
    </div>

</div>
@endsection
