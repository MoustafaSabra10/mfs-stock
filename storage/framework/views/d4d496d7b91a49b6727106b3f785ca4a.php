<?php $__env->startSection('title', 'Sales History'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sales History</h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e($sales->count()); ?> transaction(s) recorded</p>
        </div>
        <a href="<?php echo e(route('sales.create')); ?>"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Record Sale
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if($sales->isEmpty()): ?>
            <div class="p-12 text-center">
                <p class="text-gray-400 text-sm">No sales recorded yet. <a href="<?php echo e(route('sales.create')); ?>" class="text-indigo-600 hover:underline">Record your first sale →</a></p>
            </div>
        <?php else: ?>
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr class="text-left text-xs text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Client</th>
                    <th class="px-6 py-4">Product</th>
                    <th class="px-6 py-4 text-center">Series Sold</th>
                    <th class="px-6 py-4 text-center">Pieces Sold</th>
                    <th class="px-6 py-4 text-right">Revenue</th>
                    <th class="px-6 py-4 text-right">Cost</th>
                    <th class="px-6 py-4 text-right">Profit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-400 whitespace-nowrap">
                        <?php echo e($sale->sold_at->format('d M Y')); ?>

                        <span class="block text-xs"><?php echo e($sale->sold_at->format('H:i')); ?></span>
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800"><?php echo e($sale->client_name); ?></td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800"><?php echo e($sale->product->name); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($sale->product->sizes); ?></p>
                    </td>
                    <td class="px-6 py-4 text-center font-semibold"><?php echo e($sale->series_sold); ?></td>
                    <td class="px-6 py-4 text-center font-semibold text-indigo-600"><?php echo e($sale->pieces_sold); ?></td>
                    <td class="px-6 py-4 text-right text-gray-700">$<?php echo e(number_format($sale->total_revenue, 2)); ?></td>
                    <td class="px-6 py-4 text-right text-gray-500">$<?php echo e(number_format($sale->total_cost, 2)); ?></td>
                    <td class="px-6 py-4 text-right font-bold text-green-600">$<?php echo e(number_format($sale->profit, 2)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot class="border-t-2 border-gray-200 bg-gray-50">
                <tr class="text-sm font-semibold text-gray-700">
                    <td class="px-6 py-4" colspan="3">Totals</td>
                    <td class="px-6 py-4 text-center"><?php echo e($sales->sum('series_sold')); ?></td>
                    <td class="px-6 py-4 text-center text-indigo-600"><?php echo e($sales->sum('pieces_sold')); ?></td>
                    <td class="px-6 py-4 text-right">$<?php echo e(number_format($sales->sum('total_revenue'), 2)); ?></td>
                    <td class="px-6 py-4 text-right">$<?php echo e(number_format($sales->sum('total_cost'), 2)); ?></td>
                    <td class="px-6 py-4 text-right text-green-600">$<?php echo e(number_format($sales->sum('profit'), 2)); ?></td>
                </tr>
            </tfoot>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/sales/index.blade.php ENDPATH**/ ?>