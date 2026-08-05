<?php $__env->startSection('title', 'Order Details'); ?>
<?php $__env->startSection('content'); ?>
<?php use App\Helpers\Currency; ?>

<div class="max-w-3xl mx-auto space-y-5">

    
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200/50">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="<?php echo e(route('clients.show', urlencode($order->client_name))); ?>"
                   class="w-9 h-9 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center transition-colors flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">Client</p>
                    <h1 class="text-2xl font-extrabold tracking-tight mt-0.5"><?php echo e($order->client_name); ?></h1>
                    <p class="text-indigo-300 text-sm mt-0.5"><?php echo e($order->sold_at->format('d M Y')); ?> at <?php echo e($order->sold_at->format('H:i')); ?> · <?php echo e($order->items->count()); ?> product(s)</p>
                </div>
            </div>

            
            <div class="flex gap-5 text-right flex-shrink-0">
                <div>
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">Revenue</p>
                    <p class="text-xl font-extrabold mt-0.5"><?php echo e(Currency::usd($order->total_revenue)); ?></p>
                    <p class="text-indigo-300 text-xs"><?php echo e(Currency::lbp($order->total_revenue)); ?></p>
                </div>
                <div class="border-l border-white/20 pl-5">
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">Profit</p>
                    <p class="text-xl font-extrabold mt-0.5 text-emerald-300"><?php echo e(Currency::usd($order->profit)); ?></p>
                    <p class="text-indigo-300 text-xs"><?php echo e(Currency::lbp($order->profit)); ?></p>
                </div>
            </div>
        </div>

        
        <div class="flex gap-2 mt-5 pt-5 border-t border-white/10">
            <a href="<?php echo e(route('orders.invoice', $order)); ?>" target="_blank"
               class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print Invoice
            </a>
            <form method="POST" action="<?php echo e(route('orders.destroy', $order)); ?>"
                  onsubmit="return confirm('Delete this order?\nStock will be restored for all items. This cannot be undone.')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-red-500/20 hover:bg-red-500/30 text-red-200 text-xs font-semibold px-4 py-2 rounded-xl transition-colors border border-red-400/20">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Delete Order
                </button>
            </form>
        </div>
    </div>

    
    <div class="page-card overflow-hidden">

        
        <div class="grid grid-cols-12 px-5 py-3 bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
            <div class="col-span-4">Product</div>
            <div class="col-span-2 text-center">Qty</div>
            <div class="col-span-2 text-center">Price / pc</div>
            <div class="col-span-2 text-center">Price / series</div>
            <div class="col-span-2 text-right">Total</div>
        </div>

        <div class="divide-y divide-slate-50">
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="grid grid-cols-12 px-5 py-4 items-center">

                
                <div class="col-span-4">
                    <p class="font-semibold text-slate-800 text-sm"><?php echo e($item->product->name); ?></p>
                    <p class="text-xs text-slate-400 mt-0.5"><?php echo e($item->product->sizes); ?></p>
                    <?php if($item->product->reference_code): ?>
                    <p class="text-xs font-mono text-indigo-400 mt-0.5"><?php echo e($item->product->reference_code); ?></p>
                    <?php endif; ?>
                </div>

                
                <div class="col-span-2 text-center">
                    <span class="inline-block bg-indigo-50 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-lg">
                        <?php echo e($item->series_sold); ?> series
                    </span>
                    <p class="text-xs text-slate-400 mt-1"><?php echo e($item->pieces_sold); ?> pcs</p>
                </div>

                
                <div class="col-span-2 text-center">
                    <p class="text-sm font-bold <?php echo e($item->sell_per_piece < $item->product->sell_per_piece ? 'text-orange-500' : 'text-slate-700'); ?>">
                        <?php echo e(Currency::usd($item->sell_per_piece)); ?>

                    </p>
                    <?php if($item->sell_per_piece < $item->product->sell_per_piece): ?>
                    <p class="text-xs text-orange-400 mt-0.5">↓ discounted</p>
                    <?php endif; ?>
                </div>

                
                <div class="col-span-2 text-center">
                    <p class="text-sm font-semibold text-indigo-600">
                        <?php echo e(Currency::usd($item->sell_per_piece * $item->product->pieces_per_series)); ?>

                    </p>
                    <p class="text-xs text-slate-400 mt-0.5"><?php echo e($item->product->pieces_per_series); ?> pcs/series</p>
                </div>

                
                <div class="col-span-2 text-right">
                    <p class="text-sm font-extrabold text-slate-800"><?php echo e(Currency::usd($item->total_revenue)); ?></p>
                    <p class="text-xs text-slate-400 mt-0.5"><?php echo e(Currency::lbp($item->total_revenue)); ?></p>
                    <p class="text-xs text-emerald-500 font-semibold mt-1">+<?php echo e(Currency::usd($item->profit)); ?> profit</p>
                </div>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="px-5 py-4 bg-gradient-to-r from-slate-50 to-indigo-50/40 border-t-2 border-slate-100">
            <div class="flex items-center justify-between">
                <p class="text-xs text-slate-500 font-semibold">
                    <?php echo e($order->items->count()); ?> product(s) · <?php echo e(number_format($order->items->sum('pieces_sold'))); ?> pieces total
                </p>
                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <p class="text-xs text-slate-400 font-medium">Total Revenue</p>
                        <p class="text-lg font-extrabold text-slate-800"><?php echo e(Currency::usd($order->total_revenue)); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e(Currency::lbp($order->total_revenue)); ?></p>
                    </div>
                    <div class="text-right bg-emerald-50 border border-emerald-100 rounded-xl px-5 py-2.5">
                        <p class="text-xs text-emerald-500 font-semibold uppercase tracking-wider">Profit</p>
                        <p class="text-lg font-extrabold text-emerald-600"><?php echo e(Currency::usd($order->profit)); ?></p>
                        <p class="text-xs text-emerald-400"><?php echo e(Currency::lbp($order->profit)); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/orders/show.blade.php ENDPATH**/ ?>