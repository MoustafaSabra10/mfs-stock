<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $nextCode = $this->generateNextCode();
        return view('products.create', compact('nextCode'));
    }

    private function generateNextCode(): string
    {
        // Find the highest numeric suffix in existing codes like BBS-001
        $last = Product::where('reference_code', 'LIKE', 'BBS-%')
            ->orderByRaw('CAST(SUBSTRING(reference_code, 5) AS UNSIGNED) DESC')
            ->value('reference_code');

        $next = $last ? ((int) substr($last, 4)) + 1 : 1;
        return 'BBS-' . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference_code'     => ['nullable', 'string', 'max:50',
                                        Rule::unique('products', 'reference_code')->whereNull('deleted_at')],
            'name'               => 'required|string|max:255',
            'sizes'              => 'required|string|max:255',
            'pieces_per_series'  => 'required|integer|min:1|max:127',
            'cost_per_piece'     => 'required|numeric|min:0',
            'sell_per_piece'     => 'required|numeric|min:0',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stock_series'       => 'required|integer|min:0',
            'low_stock_threshold'=> 'required|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->saveToSharedFolder($request->file('image'));
        }

        Product::create([
            'reference_code'      => $validated['reference_code'] ?: $this->generateNextCode(),
            'name'                => $validated['name'],
            'sizes'               => $validated['sizes'],
            'pieces_per_series'   => $validated['pieces_per_series'],
            'cost_per_piece'      => $validated['cost_per_piece'],
            'sell_per_piece'      => $validated['sell_per_piece'],
            'image_path'          => $imagePath,
            'stock_series'        => $validated['stock_series'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'reference_code'     => ['nullable', 'string', 'max:50',
                                        Rule::unique('products', 'reference_code')->ignore($product->id)->whereNull('deleted_at')],
            'name'               => 'required|string|max:255',
            'sizes'              => 'required|string|max:255',
            'pieces_per_series'  => 'required|integer|min:1|max:127',
            'cost_per_piece'     => 'required|numeric|min:0',
            'sell_per_piece'     => 'required|numeric|min:0',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stock_series'       => 'required|integer|min:0',
            'low_stock_threshold'=> 'required|integer|min:0',
        ]);

        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            // Delete old image if it lives in the shared folder
            if ($product->image_path) {
                if (str_starts_with($product->image_path, 'product-images/')) {
                    $old = public_path($product->image_path);
                    if (is_file($old)) @unlink($old);
                } elseif (!preg_match('/^[A-Za-z]:/', $product->image_path)) {
                    // Old Laravel storage path
                    Storage::disk('public')->delete($product->image_path);
                }
                // Absolute Flutter paths are left on disk intentionally
            }
            $imagePath = $this->saveToSharedFolder($request->file('image'));
        }

        $product->update([
            'reference_code'      => $validated['reference_code'] ?: null,
            'name'                => $validated['name'],
            'sizes'               => $validated['sizes'],
            'pieces_per_series'   => $validated['pieces_per_series'],
            'cost_per_piece'      => $validated['cost_per_piece'],
            'sell_per_piece'      => $validated['sell_per_piece'],
            'image_path'          => $imagePath,
            'stock_series'        => $validated['stock_series'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Serve a product image from an absolute file path (stored by the Flutter desktop app).
     */
    public function serveImage(Product $product)
    {
        $path = $product->image_path;

        if (!$path) {
            abort(404);
        }

        // Flutter stores forward slashes; normalise to OS separator
        $native = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);

        if (!is_file($native)) {
            abort(404);
        }

        $ext   = strtolower(pathinfo($native, PATHINFO_EXTENSION));
        $mimes = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
                  'png' => 'image/png',  'webp' => 'image/webp', 'gif' => 'image/gif'];
        $mime  = $mimes[$ext] ?? 'image/jpeg';

        return response(file_get_contents($native), 200, [
            'Content-Type'  => $mime,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Save an uploaded image to the shared public/product-images/ folder.
     * Returns the relative path  "product-images/filename.ext"
     * so both Flutter and the web can resolve it the same way.
     */
    private function saveToSharedFolder(\Illuminate\Http\UploadedFile $file): string
    {
        $dir = public_path('product-images');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);
        return 'product-images/' . $filename;
    }

    public function destroy(Product $product)
    {
        $product->delete(); // soft delete — preserves order history
        return redirect()->route('products.index')
            ->with('success', "\"{$product->name}\" removed from your catalogue.");
    }
}
