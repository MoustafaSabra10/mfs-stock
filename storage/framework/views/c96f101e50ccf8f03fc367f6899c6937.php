<?php $__env->startSection('title', 'Restock Product'); ?>
<?php $__env->startSection('content'); ?>

<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <a href="<?php echo e(route('restock.index')); ?>" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Restock Product</h1>
            <p class="text-sm text-gray-500">Add new series to your stock</p>
        </div>
    </div>

    <form action="<?php echo e(route('restock.store')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product <span class="text-red-500">*</span></label>
                <select name="product_id" id="productSelect" onchange="updateProductInfo()"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <option value="">— Select product —</option>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id); ?>"
                            data-stock="<?php echo e($p->stock_series); ?>"
                            data-cost="<?php echo e($p->cost_per_piece); ?>"
                            <?php echo e((old('product_id', $preselectedId) == $p->id) ? 'selected' : ''); ?>>
                        <?php echo e($p->name); ?>

                        <?php if($p->reference_code): ?> [<?php echo e($p->reference_code); ?>] <?php endif; ?>
                        — <?php echo e($p->sizes); ?>

                        (<?php echo e($p->stock_series); ?> in stock)
                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div id="stockInfo" class="hidden bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 text-sm text-indigo-700">
                Current stock: <span id="currentStock" class="font-bold"></span> series
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Series to Add <span class="text-red-500">*</span></label>
                <input type="number" name="series_added" value="<?php echo e(old('series_added')); ?>" min="1"
                       id="seriesInput"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 <?php $__errorArgs = ['series_added'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="e.g. 10">
                <?php $__errorArgs = ['series_added'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Cost per Piece <span class="text-gray-400 font-normal">(optional — overrides product default)</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                    <input type="number" name="cost_per_piece" value="<?php echo e(old('cost_per_piece')); ?>" step="0.01" min="0"
                           id="costInput"
                           class="w-full border border-gray-200 rounded-xl pl-7 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 <?php $__errorArgs = ['cost_per_piece'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Leave blank to keep product default">
                </div>
                <?php $__errorArgs = ['cost_per_piece'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="notes" rows="3"
                          class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                          placeholder="e.g. Supplier: ABC, Batch #123"><?php echo e(old('notes')); ?></textarea>
                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <label id="arrivedLabel"
                   class="flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-colors
                          <?php echo e(old('arrived') ? 'border-green-400 bg-green-50' : 'border-gray-200 bg-gray-50 hover:border-green-300'); ?>">
                <input type="checkbox" name="arrived" value="1"
                       id="arrivedCheck"
                       onchange="toggleArrivedStyle()"
                       <?php echo e(old('arrived') ? 'checked' : ''); ?>

                       class="w-5 h-5 rounded text-green-600 accent-green-600">
                <div>
                    <p class="text-sm font-semibold text-gray-800">Stock already arrived</p>
                    <p class="text-xs text-gray-400 mt-0.5">Check this if the goods are already physically in your warehouse. The stock count will update immediately.</p>
                    <p class="text-xs text-gray-400 mt-0.5">Leave unchecked if you're just logging an order — you can mark it arrived later when it lands.</p>
                </div>
            </label>

        </div>

        <div class="flex gap-3 justify-end">
            <a href="<?php echo e(route('restock.index')); ?>"
               class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
            </a>
            <button type="submit" id="submitBtn"
                    class="px-6 py-2 text-sm font-medium bg-green-600 hover:bg-green-700 text-white rounded-xl transition-colors">
                Log Restock Order
            </button>
        </div>
    </form>
</div>

<script>
function updateProductInfo() {
    const select = document.getElementById('productSelect');
    const option = select.options[select.selectedIndex];
    const info   = document.getElementById('stockInfo');
    const stock  = document.getElementById('currentStock');
    const cost   = document.getElementById('costInput');

    if (option.value) {
        info.classList.remove('hidden');
        stock.textContent = option.dataset.stock;
        if (!cost.value) {
            cost.placeholder = 'Default: $' + parseFloat(option.dataset.cost).toFixed(2);
        }
    } else {
        info.classList.add('hidden');
    }
}
// Trigger on page load if pre-selected
document.addEventListener('DOMContentLoaded', updateProductInfo);

function toggleArrivedStyle() {
    const check  = document.getElementById('arrivedCheck');
    const label  = document.getElementById('arrivedLabel');
    const btn    = document.getElementById('submitBtn');
    if (check.checked) {
        label.classList.remove('border-gray-200', 'bg-gray-50', 'hover:border-green-300');
        label.classList.add('border-green-400', 'bg-green-50');
        btn.textContent = 'Add to Stock Now';
    } else {
        label.classList.remove('border-green-400', 'bg-green-50');
        label.classList.add('border-gray-200', 'bg-gray-50', 'hover:border-green-300');
        btn.textContent = 'Log Restock Order';
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Desktop\Capstone Projects\baby_stock\resources\views/restock/create.blade.php ENDPATH**/ ?>