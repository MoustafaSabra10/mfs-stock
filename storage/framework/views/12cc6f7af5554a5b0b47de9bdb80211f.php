<?php $__env->startSection('title', 'Series'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Size Series</h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e($series->count()); ?> series defined</p>
        </div>
        <a href="<?php echo e(route('series.create')); ?>"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Series
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if($series->isEmpty()): ?>
            <div class="p-12 text-center">
                <p class="text-gray-400 text-sm">No series defined yet. <a href="<?php echo e(route('series.create')); ?>" class="text-indigo-600 hover:underline">Add your first series →</a></p>
            </div>
        <?php else: ?>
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
                <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-semibold text-gray-800"><?php echo e($s->name); ?></td>
                    <td class="px-6 py-4 text-gray-600"><?php echo e($s->sizes); ?></td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-indigo-50 text-indigo-700 font-semibold text-xs px-2 py-1 rounded-lg">
                            <?php echo e($s->pieces_per_pack); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?php echo e(route('series.edit', $s)); ?>"
                               class="text-sm font-medium text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form action="<?php echo e(route('series.destroy', $s)); ?>" method="POST"
                                  onsubmit="return confirm('Delete series <?php echo e(addslashes($s->name)); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                        class="text-sm font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/series/index.blade.php ENDPATH**/ ?>