<?php $__env->startSection('title', 'Clients'); ?>
<?php $__env->startSection('content'); ?>
<?php use App\Helpers\Currency; ?>

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Clients</h1>
        <p class="text-sm text-gray-500"><?php echo e($clients->count()); ?> client(s) · ranked by total profit</p>
    </div>

    <?php if($clients->isEmpty()): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <p class="text-gray-400 text-sm">No clients yet. <a href="<?php echo e(route('orders.create')); ?>" class="text-indigo-600 hover:underline">Record your first sale →</a></p>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100 bg-gray-50">
                        <th class="px-6 py-3 font-semibold">#</th>
                        <th class="px-6 py-3 font-semibold">Client</th>
                        <th class="px-6 py-3 font-semibold text-center">Orders</th>
                        <th class="px-6 py-3 font-semibold text-right">Total Revenue</th>
                        <th class="px-6 py-3 font-semibold text-right">Total Profit</th>
                        <th class="px-6 py-3 font-semibold text-right">Last Order</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-300 font-bold text-sm">
                            <?php if($i === 0): ?> 🥇
                            <?php elseif($i === 1): ?> 🥈
                            <?php elseif($i === 2): ?> 🥉
                            <?php else: ?> <?php echo e($i + 1); ?>

                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <a href="<?php echo e(route('clients.show', urlencode($client->client_name))); ?>"
                               class="font-semibold text-indigo-700 hover:underline">
                                <?php echo e($client->client_name); ?>

                            </a>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-indigo-50 text-indigo-600 font-semibold px-2 py-1 rounded-lg text-xs">
                                <?php echo e($client->total_orders); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <p class="font-semibold text-gray-700"><?php echo e(Currency::usd($client->total_revenue)); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e(Currency::lbp($client->total_revenue)); ?></p>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <p class="font-bold text-green-600"><?php echo e(Currency::usd($client->total_profit)); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e(Currency::lbp($client->total_profit)); ?></p>
                        </td>
                        <td class="px-6 py-4 text-right text-gray-400 text-xs whitespace-nowrap">
                            <?php echo e(\Carbon\Carbon::parse($client->last_order_at)->format('d M Y')); ?>

                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="<?php echo e(route('clients.show', urlencode($client->client_name))); ?>"
                               class="text-xs font-medium text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">
                                View →
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4 flex flex-wrap justify-end gap-8 text-sm font-semibold text-gray-700">
            <span>Clients: <?php echo e($clients->count()); ?></span>
            <div class="text-right">
                <p>Total Revenue: <?php echo e(Currency::usd($clients->sum('total_revenue'))); ?></p>
                <p class="text-xs font-normal text-gray-400"><?php echo e(Currency::lbp($clients->sum('total_revenue'))); ?></p>
            </div>
            <div class="text-right text-green-600">
                <p>Total Profit: <?php echo e(Currency::usd($clients->sum('total_profit'))); ?></p>
                <p class="text-xs font-normal text-gray-400"><?php echo e(Currency::lbp($clients->sum('total_profit'))); ?></p>
            </div>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/clients/index.blade.php ENDPATH**/ ?>