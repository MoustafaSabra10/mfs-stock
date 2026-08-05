<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<?php use App\Helpers\Currency; ?>

<div class="space-y-6 max-w-7xl">

    
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-slate-400 text-sm font-medium">Overview of your wholesale business</p>
        <div class="flex gap-1 bg-white border border-slate-200 rounded-2xl p-1 shadow-sm">
            <?php $__currentLoopData = ['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year', 'all' => 'All Time']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('dashboard', ['period' => $key])); ?>"
               class="px-3 py-1.5 text-xs font-semibold rounded-xl transition-all duration-150
                      <?php echo e($period === $key
                         ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-md'
                         : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700'); ?>">
                <?php echo e($label); ?>

            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="card-stat rounded-2xl p-6 bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-200/60">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 bg-white/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-emerald-100 text-xs font-bold uppercase tracking-wider">Total Profit</span>
            </div>
            <p class="text-3xl font-extrabold tracking-tight"><?php echo e(Currency::usd($totalProfit)); ?></p>
            <p class="text-emerald-100 text-sm mt-1"><?php echo e(Currency::lbp($totalProfit)); ?></p>
        </div>

        <div class="card-stat rounded-2xl p-6 bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-200/60">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 bg-white/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-indigo-200 text-xs font-bold uppercase tracking-wider">Total Revenue</span>
            </div>
            <p class="text-3xl font-extrabold tracking-tight"><?php echo e(Currency::usd($totalRevenue)); ?></p>
            <p class="text-indigo-200 text-sm mt-1"><?php echo e(Currency::lbp($totalRevenue)); ?></p>
        </div>

        <div class="card-stat rounded-2xl p-6 bg-gradient-to-br from-violet-500 to-fuchsia-600 text-white shadow-lg shadow-violet-200/60">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 bg-white/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-violet-200 text-xs font-bold uppercase tracking-wider">Pieces Sold</span>
            </div>
            <p class="text-3xl font-extrabold tracking-tight"><?php echo e(number_format($totalPieces)); ?></p>
            <p class="text-violet-200 text-sm mt-1">pieces sold</p>
        </div>
    </div>

    
    <?php if($restockSuggestions->isNotEmpty()): ?>
    <div class="bg-gradient-to-r from-orange-50 to-amber-50 border border-orange-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center gap-2.5 mb-4">
            <div class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3z"/>
                </svg>
            </div>
            <h2 class="font-bold text-orange-800 text-sm">Restock Needed — <?php echo e($restockSuggestions->count()); ?> product(s)</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <?php $__currentLoopData = $restockSuggestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white border border-orange-200 rounded-xl px-4 py-3 shadow-sm">
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <p class="text-sm font-bold text-slate-800"><?php echo e($p->name); ?></p>
                        <p class="text-xs text-slate-400 mt-0.5"><?php echo e($p->sizes); ?></p>
                    </div>
                    <span class="text-xs bg-orange-100 text-orange-700 font-bold px-2 py-1 rounded-lg flex-shrink-0"><?php echo e($p->stock_series); ?> left</span>
                </div>
                <div class="flex items-center justify-between mt-3">
                    <p class="text-xs text-slate-500">30d sold: <span class="font-bold text-slate-700"><?php echo e($p->sold_last_30); ?></span></p>
                    <a href="<?php echo e(route('restock.create', ['product_id' => $p->id])); ?>"
                       class="text-xs font-bold text-indigo-600 hover:text-indigo-800">+ Restock →</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    
    <?php if($lowStock->isNotEmpty()): ?>
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 shadow-sm">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <h2 class="font-bold text-amber-800 text-sm">Low Stock — <?php echo e($lowStock->count()); ?> product(s)</h2>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php $__currentLoopData = $lowStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="bg-white border border-amber-200 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm">
                <?php echo e($p->name); ?> — <span class="text-orange-600"><?php echo e($p->stock_series); ?></span> series
            </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        <div class="page-card p-6">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center text-base shadow-sm">🏆</div>
                <h2 class="font-bold text-slate-800">Best Sellers</h2>
                <span class="text-xs text-slate-400 ml-auto">by pieces sold</span>
            </div>
            <?php if($bestSellers->isEmpty()): ?>
                <p class="text-sm text-slate-400 text-center py-6">No sales yet.</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $bs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold flex-shrink-0
                        <?php echo e($i === 0 ? 'bg-amber-100 text-amber-700' : ($i === 1 ? 'bg-slate-100 text-slate-500' : 'bg-slate-50 text-slate-400')); ?>">
                        <?php echo e($i + 1); ?>

                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate"><?php echo e($bs->product->name); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($bs->product->sizes); ?></p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-bold text-indigo-600"><?php echo e(number_format($bs->total_pieces)); ?> pcs</p>
                        <p class="text-xs text-slate-400"><?php echo e(Currency::usd($bs->total_revenue)); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="page-card p-6">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="w-9 h-9 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center text-base shadow-sm">👥</div>
                <h2 class="font-bold text-slate-800">Top Clients</h2>
                <span class="text-xs text-slate-400 ml-auto">by profit</span>
            </div>
            <?php if($clientStats->isEmpty()): ?>
                <p class="text-sm text-slate-400 text-center py-6">No clients yet.</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $clientStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-sm font-bold text-indigo-700 flex-shrink-0">
                        <?php echo e(strtoupper(substr($c->client_name, 0, 1))); ?>

                    </div>
                    <div class="flex-1 min-w-0">
                        <a href="<?php echo e(route('clients.show', urlencode($c->client_name))); ?>"
                           class="text-sm font-semibold text-indigo-700 hover:underline truncate block"><?php echo e($c->client_name); ?></a>
                        <p class="text-xs text-slate-400"><?php echo e($c->total_orders); ?> orders</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-bold text-emerald-600"><?php echo e(Currency::usd($c->total_profit)); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e(Currency::lbp($c->total_profit)); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="page-card p-6">
        <div class="flex items-center gap-2.5 mb-5">
            <div class="w-9 h-9 bg-gradient-to-br from-slate-500 to-slate-700 rounded-xl flex items-center justify-center text-base shadow-sm">🕐</div>
            <h2 class="font-bold text-slate-800">Recent Orders</h2>
            <a href="<?php echo e(route('orders.index')); ?>" class="text-xs text-indigo-600 hover:underline font-bold ml-auto">View all →</a>
        </div>

        <?php if($recentOrders->isEmpty()): ?>
            <div class="text-center py-10">
                <p class="text-slate-400 text-sm">No orders yet.</p>
                <a href="<?php echo e(route('orders.create')); ?>" class="mt-2 inline-block text-indigo-600 text-sm font-bold hover:underline">Record your first sale →</a>
            </div>
        <?php else: ?>
        <div class="space-y-2">
            <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 hover:bg-indigo-50/60 transition-colors group cursor-default">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-xs font-bold text-indigo-700 flex-shrink-0">
                        <?php echo e(strtoupper(substr($order->client_name, 0, 1))); ?>

                    </div>
                    <div>
                        <a href="<?php echo e(route('clients.show', urlencode($order->client_name))); ?>"
                           class="font-bold text-slate-800 hover:text-indigo-700 text-sm transition-colors"><?php echo e($order->client_name); ?></a>
                        <p class="text-xs text-slate-400"><?php echo e($order->sold_at->format('d M Y')); ?> · <?php echo e($order->items->count()); ?> product(s)</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <div class="text-right hidden sm:block">
                        <p class="font-semibold text-slate-600 text-xs"><?php echo e(Currency::usd($order->total_revenue)); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e(Currency::lbp($order->total_revenue)); ?></p>
                    </div>
                    <div class="text-right">
                        <p class="font-extrabold text-emerald-600 text-sm"><?php echo e(Currency::usd($order->profit)); ?></p>
                        <p class="text-xs text-slate-400">profit</p>
                    </div>
                    <a href="<?php echo e(route('orders.show', $order)); ?>"
                       class="text-xs font-bold text-indigo-600 bg-indigo-50 group-hover:bg-indigo-100 px-3 py-1.5 rounded-xl transition-colors whitespace-nowrap">
                        View →
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Desktop\Capstone Projects\baby_stock\resources\views/dashboard.blade.php ENDPATH**/ ?>