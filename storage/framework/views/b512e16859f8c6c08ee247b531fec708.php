<?php $__env->startSection('title', 'Restock Log'); ?>
<?php $__env->startSection('content'); ?>
<?php use App\Helpers\Currency; ?>

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Restock Log</h1>
            <p class="text-sm text-gray-500">
                <?php echo e($logs->count()); ?> total ·
                <span class="text-yellow-600 font-medium"><?php echo e($logs->where('arrived', false)->count()); ?> pending</span> ·
                <span class="text-green-600 font-medium"><?php echo e($logs->where('arrived', true)->count()); ?> arrived</span>
            </p>
        </div>
        <a href="<?php echo e(route('restock.create')); ?>"
           class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Restock Product
        </a>
    </div>

    <?php if($logs->isEmpty()): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <p class="text-gray-400 text-sm">No restocks recorded yet.</p>
            <a href="<?php echo e(route('restock.create')); ?>" class="mt-3 inline-block text-indigo-600 text-sm hover:underline">Add first restock →</a>
        </div>
    <?php else: ?>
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
                    <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition-colors <?php echo e(!$log->arrived ? 'bg-yellow-50/40' : ''); ?>">
                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                            <?php echo e($log->restocked_at->format('d M Y')); ?>

                            <span class="text-gray-300 text-xs block"><?php echo e($log->restocked_at->format('H:i')); ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($log->product): ?>
                                <p class="font-semibold text-gray-800">
                                    <?php echo e($log->product->name); ?>

                                    <?php if($log->product->trashed()): ?>
                                        <span class="text-xs text-gray-400 font-normal">(removed)</span>
                                    <?php endif; ?>
                                </p>
                                <?php if($log->product->reference_code): ?>
                                <p class="text-xs font-mono text-indigo-400"><?php echo e($log->product->reference_code); ?></p>
                                <?php endif; ?>
                                <p class="text-xs text-gray-400"><?php echo e($log->product->sizes); ?></p>
                            <?php else: ?>
                                <p class="text-sm text-gray-400 italic">Product removed</p>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold px-3 py-1 rounded-lg text-xs
                                <?php echo e($log->arrived ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                +<?php echo e($log->series_added); ?> series
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-gray-600">
                            <?php if($log->cost_per_piece): ?>
                                <?php echo e(Currency::usd($log->cost_per_piece)); ?>

                            <?php else: ?>
                                <span class="text-gray-300">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-xs max-w-xs">
                            <?php echo e($log->notes ?: '—'); ?>

                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if($log->arrived): ?>
                                <div>
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 font-semibold text-xs px-3 py-1.5 rounded-xl">
                                        ✓ Arrived
                                    </span>
                                    <?php if($log->arrived_at): ?>
                                    <p class="text-xs text-gray-400 mt-1"><?php echo e($log->arrived_at->format('d M Y')); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('restock.arrive', $log)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold text-xs px-3 py-1.5 rounded-xl transition-colors cursor-pointer border border-yellow-300">
                                        📦 Mark Arrived
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4 flex flex-wrap justify-end gap-8 text-sm font-semibold text-gray-700">
            <span>Total Restocks: <?php echo e($logs->count()); ?></span>
            <span class="text-yellow-600">Pending: <?php echo e($logs->where('arrived', false)->count()); ?> orders</span>
            <span class="text-green-600">Arrived: <?php echo e($logs->where('arrived', true)->sum('series_added')); ?> series added to stock</span>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/restock/index.blade.php ENDPATH**/ ?>