<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RestockLog;
use Illuminate\Http\Request;

class RestockController extends Controller
{
    public function index()
    {
        $logs = RestockLog::with('product')->latest('restocked_at')->get();
        return view('restock.index', compact('logs'));
    }

    public function create(Request $request)
    {
        $products       = Product::orderBy('name')->get();
        $preselectedId  = $request->query('product_id');
        return view('restock.create', compact('products', 'preselectedId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'series_added'  => 'required|integer|min:1',
            'cost_per_piece'=> 'nullable|numeric|min:0',
            'notes'         => 'nullable|string|max:500',
            'arrived'       => 'nullable|boolean',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $arrived = !empty($validated['arrived']);

        RestockLog::create([
            'product_id'     => $product->id,
            'series_added'   => $validated['series_added'],
            'cost_per_piece' => $validated['cost_per_piece'] ?? null,
            'notes'          => $validated['notes'] ?? null,
            'restocked_at'   => now(),
            'arrived'        => $arrived,
            'arrived_at'     => $arrived ? now() : null,
        ]);

        // Only add to stock if already arrived
        if ($arrived) {
            $product->increment('stock_series', $validated['series_added']);
        }

        $msg = $arrived
            ? '+' . $validated['series_added'] . ' series added to ' . $product->name . '.'
            : 'Restock order logged for ' . $product->name . ' — mark as arrived when stock lands.';

        return redirect()->route('restock.index')->with('success', $msg);
    }

    public function arrive(RestockLog $log)
    {
        if ($log->arrived) {
            return back()->with('success', 'Already marked as arrived.');
        }

        $log->update([
            'arrived'    => true,
            'arrived_at' => now(),
        ]);

        $log->product->increment('stock_series', $log->series_added);

        return back()->with('success', '+' . $log->series_added . ' series added to ' . $log->product->name . '. Stock updated!');
    }
}
