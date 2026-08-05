<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo e($order->id); ?> — <?php echo e($shopName); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-800 min-h-screen">
<?php use App\Helpers\Currency; ?>

    
    <div class="no-print fixed top-4 right-4 flex gap-2 z-10">
        <button onclick="window.print()"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl shadow-lg transition-colors">
            🖨 Print
        </button>
        <button onclick="window.close()"
                class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-xl shadow-lg transition-colors">
            ✕ Close
        </button>
    </div>

    <div class="max-w-2xl mx-auto px-8 py-10">

        
        <div class="flex items-start justify-between mb-10">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-3xl">🍼</span>
                    <h1 class="text-2xl font-bold text-indigo-700"><?php echo e($shopName); ?></h1>
                </div>
                <p class="text-sm text-gray-400">Wholesale Management</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold text-gray-800">INVOICE</p>
                <p class="text-gray-500 text-sm mt-1">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></p>
                <p class="text-gray-500 text-sm"><?php echo e($order->sold_at->format('d M Y')); ?></p>
            </div>
        </div>

        
        <div class="bg-gray-50 rounded-2xl px-6 py-4 mb-8">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Bill To</p>
            <p class="text-xl font-bold text-gray-900"><?php echo e($order->client_name); ?></p>
        </div>

        
        <table class="w-full text-sm mb-8">
            <thead>
                <tr class="border-b-2 border-gray-200 text-xs text-gray-400 uppercase tracking-wider">
                    <th class="text-left pb-3 font-semibold">Product</th>
                    <th class="text-center pb-3 font-semibold">Series</th>
                    <th class="text-center pb-3 font-semibold">Pieces</th>
                    <th class="text-right pb-3 font-semibold">Price/pc</th>
                    <th class="text-right pb-3 font-semibold">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="py-3 pr-4">
                        <p class="font-semibold text-gray-800"><?php echo e($item->product->name); ?></p>
                        <?php if($item->product->reference_code): ?>
                        <p class="text-xs font-mono text-gray-400"><?php echo e($item->product->reference_code); ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-gray-400"><?php echo e($item->product->sizes); ?></p>
                    </td>
                    <td class="py-3 text-center font-semibold text-gray-700"><?php echo e($item->series_sold); ?></td>
                    <td class="py-3 text-center text-gray-500"><?php echo e($item->pieces_sold); ?></td>
                    <td class="py-3 text-right text-gray-700">
                        <?php echo e(Currency::usd($item->sell_per_piece)); ?>

                        <?php if($item->sell_per_piece < $item->product->sell_per_piece): ?>
                        <span class="text-xs text-orange-500 block">(disc.)</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 text-right font-bold text-gray-900">
                        <?php echo e(Currency::usd($item->total_revenue)); ?>

                        <p class="text-xs font-normal text-gray-400"><?php echo e(Currency::lbp($item->total_revenue)); ?></p>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        
        <div class="flex justify-end mb-10">
            <div class="w-64 space-y-2">
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Subtotal</span>
                    <span><?php echo e(Currency::usd($order->total_revenue)); ?></span>
                </div>
                <div class="border-t-2 border-gray-800 pt-2 flex justify-between font-bold text-lg text-gray-900">
                    <span>Total</span>
                    <div class="text-right">
                        <p><?php echo e(Currency::usd($order->total_revenue)); ?></p>
                        <p class="text-sm font-normal text-gray-400"><?php echo e(Currency::lbp($order->total_revenue)); ?></p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="border-t border-gray-200 pt-6 text-center text-xs text-gray-400 space-y-1">
            <p><?php echo e($shopName); ?> &mdash; Thank you for your business!</p>
            <p>1 USD = <?php echo e(number_format(\App\Models\Setting::get('lbp_rate', 89500))); ?> L.L</p>
        </div>

    </div>
</body>
</html>
<?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/orders/invoice.blade.php ENDPATH**/ ?>