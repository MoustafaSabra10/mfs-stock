<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $lbpRate   = Setting::get('lbp_rate', 89500);
        $shopName  = Setting::get('shop_name', 'MFS');
        $lowStock  = Setting::get('low_stock_alert', 5);
        return view('settings.index', compact('lbpRate', 'shopName', 'lowStock'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'lbp_rate'  => 'required|numeric|min:1',
            'shop_name' => 'required|string|max:100',
            'low_stock' => 'required|integer|min:0',
        ]);

        Setting::set('lbp_rate', $request->lbp_rate);
        Setting::set('shop_name', $request->shop_name);
        Setting::set('low_stock_alert', $request->low_stock);

        return back()->with('success', 'Settings saved.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail(session('user_id'));

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}
