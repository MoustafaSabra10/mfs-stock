<?php $__env->startSection('title', 'Record Sale'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <a href="<?php echo e(route('orders.index')); ?>" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Record Sale</h1>
            <p class="text-sm text-gray-500">Add all products for one client in a single order</p>
        </div>
    </div>

    
    <script>
        const PRODUCTS = <?php echo $productsJson; ?>;
    </script>

    <form action="<?php echo e(route('orders.store')); ?>" method="POST" id="orderForm" class="space-y-6">
        <?php echo csrf_field(); ?>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Client Name <span class="text-red-500">*</span></label>
            <input type="text" name="client_name" value="<?php echo e(old('client_name')); ?>"
                   list="client-suggestions"
                   class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 <?php $__errorArgs = ['client_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   placeholder="e.g. Karim Wholesale">
            <datalist id="client-suggestions">
                <?php $__currentLoopData = \App\Models\Order::select('client_name')->distinct()->orderBy('client_name')->pluck('client_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </datalist>
            <?php $__errorArgs = ['client_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-gray-700">Products in this Order</h2>
                <button type="button" onclick="addRow()"
                        class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Product
                </button>
            </div>

            <?php if($errors->has('items')): ?>
                <p class="text-red-500 text-xs"><?php echo e($errors->first('items')); ?></p>
            <?php endif; ?>

            
            <div class="hidden md:grid grid-cols-12 gap-3 text-xs font-semibold text-gray-400 uppercase tracking-wider px-1">
                <div class="col-span-3">Product</div>
                <div class="col-span-2 text-center">Series Sold</div>
                <div class="col-span-2 text-center">Price / Piece</div>
                <div class="col-span-2 text-center">Pieces</div>
                <div class="col-span-2 text-right">Total Price</div>
                <div class="col-span-1"></div>
            </div>

            <div id="rowsContainer" class="space-y-3"></div>

            
            <div class="border-t border-gray-100 pt-4 mt-2">
                <div class="flex justify-end gap-8 text-sm font-semibold text-gray-700">
                    <span>Total Pieces: <span id="grandPieces" class="text-indigo-600">0</span></span>
                    <span>Total Sale Price: $<span id="grandRevenue" class="text-gray-900">0.00</span></span>
                </div>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="<?php echo e(route('orders.index')); ?>"
               class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-colors">
                Save Order
            </button>
        </div>
    </form>
</div>

<script>
let rowIndex = 0;

function addRow(productId = '', seriesSold = '', sellPrice = '') {
    const container = document.getElementById('rowsContainer');
    const idx = rowIndex++;

    const options = PRODUCTS.map(p =>
        `<option value="${p.id}" data-price="${p.sell_per_piece}" ${p.id == productId ? 'selected' : ''}>${p.name} — ${p.sizes} (${p.stock_series} in stock)</option>`
    ).join('');

    const div = document.createElement('div');
    div.className = 'grid grid-cols-12 gap-2 items-start bg-gray-50 rounded-xl p-3';
    div.id = `row-${idx}`;
    div.innerHTML = `
        <div class="col-span-12 md:col-span-3">
            <select name="items[${idx}][product_id]" onchange="onProductChange(${idx})"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 bg-white">
                <option value="">— Select product —</option>
                ${options}
            </select>
            <p id="err-${idx}" class="text-red-500 text-xs mt-1 hidden"></p>
            <p id="margin-warn-${idx}" class="text-red-600 text-xs mt-1 font-semibold hidden">⚠ Selling below cost!</p>
        </div>
        <div class="col-span-5 md:col-span-2">
            <input type="number" name="items[${idx}][series_sold]" min="1" value="${seriesSold}"
                   placeholder="Series"
                   onchange="recalcRow(${idx})" oninput="recalcRow(${idx})"
                   class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm text-center focus:outline-none focus:ring-2 focus:ring-indigo-300 bg-white">
        </div>
        <div class="col-span-7 md:col-span-2">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">$</span>
                <input type="number" name="items[${idx}][sell_per_piece]" min="0" step="0.01"
                       value="${sellPrice}" placeholder="Price/pc"
                       id="price-${idx}"
                       onchange="recalcRow(${idx})" oninput="recalcRow(${idx})"
                       class="w-full border border-indigo-200 bg-indigo-50 rounded-xl pl-6 pr-2 py-2 text-sm text-center focus:outline-none focus:ring-2 focus:ring-indigo-300 font-semibold text-indigo-700">
            </div>
            <p class="text-xs text-gray-400 text-center mt-0.5" id="default-price-${idx}"></p>
        </div>
        <div class="col-span-4 md:col-span-2 text-center text-sm font-semibold text-indigo-600 pt-2" id="pieces-${idx}">—</div>
        <div class="col-span-5 md:col-span-2 text-right text-sm font-bold text-gray-800 pt-2" id="revenue-${idx}">—</div>
        <div class="col-span-2 md:col-span-1 flex justify-end pt-1">
            <button type="button" onclick="removeRow(${idx})"
                    class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    `;
    container.appendChild(div);

    if (productId) {
        onProductChange(idx);
        if (sellPrice) recalcRow(idx);
    }
}

function removeRow(idx) {
    const el = document.getElementById(`row-${idx}`);
    if (el) el.remove();
    recalcTotals();
}

function onProductChange(idx) {
    const select  = document.querySelector(`[name="items[${idx}][product_id]"]`);
    const priceEl = document.getElementById(`price-${idx}`);
    const defaultLabel = document.getElementById(`default-price-${idx}`);
    const productId = select ? parseInt(select.value) : null;
    const product = PRODUCTS.find(p => p.id === productId);

    if (product) {
        priceEl.value = product.sell_per_piece.toFixed(2);
        priceEl.placeholder = product.sell_per_piece.toFixed(2);
        defaultLabel.textContent = 'default: $' + product.sell_per_piece.toFixed(2);
    } else {
        priceEl.value = '';
        defaultLabel.textContent = '';
    }
    recalcRow(idx);
}

function recalcRow(idx) {
    const select      = document.querySelector(`[name="items[${idx}][product_id]"]`);
    const seriesInput = document.querySelector(`[name="items[${idx}][series_sold]"]`);
    const priceInput  = document.getElementById(`price-${idx}`);
    const errEl       = document.getElementById(`err-${idx}`);

    const productId   = select ? parseInt(select.value) : null;
    const seriesSold  = seriesInput ? parseInt(seriesInput.value) : 0;
    const sellPerPiece= priceInput ? parseFloat(priceInput.value) : 0;
    const product     = PRODUCTS.find(p => p.id === productId);

    if (!product || !seriesSold || seriesSold < 1 || isNaN(sellPerPiece)) {
        document.getElementById(`pieces-${idx}`).textContent  = '—';
        document.getElementById(`revenue-${idx}`).textContent = '—';
        recalcTotals();
        return;
    }

    // Stock check
    if (errEl) {
        if (seriesSold > product.stock_series) {
            errEl.textContent = `Only ${product.stock_series} series in stock`;
            errEl.classList.remove('hidden');
        } else {
            errEl.classList.add('hidden');
        }
    }

    // Highlight if price differs from default
    const marginWarn = document.getElementById(`margin-warn-${idx}`);
    if (priceInput) {
        if (sellPerPiece < product.cost_per_piece) {
            priceInput.classList.add('text-red-600');
            priceInput.classList.remove('text-orange-600', 'text-indigo-700');
            if (marginWarn) marginWarn.classList.remove('hidden');
        } else if (sellPerPiece < product.sell_per_piece) {
            priceInput.classList.add('text-orange-600');
            priceInput.classList.remove('text-red-600', 'text-indigo-700');
            if (marginWarn) marginWarn.classList.add('hidden');
        } else {
            priceInput.classList.remove('text-orange-600', 'text-red-600');
            priceInput.classList.add('text-indigo-700');
            if (marginWarn) marginWarn.classList.add('hidden');
        }
    }

    const pieces  = seriesSold * product.pieces_per_series;
    const revenue = pieces * sellPerPiece;

    document.getElementById(`pieces-${idx}`).textContent  = pieces + ' pcs';
    document.getElementById(`revenue-${idx}`).textContent = '$' + revenue.toFixed(2);

    recalcTotals();
}

function recalcTotals() {
    let totalPieces = 0, totalRevenue = 0;

    document.querySelectorAll('[id^="pieces-"]').forEach(el => {
        const val = parseInt(el.textContent);
        if (!isNaN(val)) totalPieces += val;
    });
    document.querySelectorAll('[id^="revenue-"]').forEach(el => {
        const val = parseFloat(el.textContent.replace('$', ''));
        if (!isNaN(val)) totalRevenue += val;
    });

    document.getElementById('grandPieces').textContent  = totalPieces;
    document.getElementById('grandRevenue').textContent = totalRevenue.toFixed(2);
}

// Restore rows on validation failure
<?php if(old('items')): ?>
    <?php $__currentLoopData = old('items'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        addRow('<?php echo e($item['product_id'] ?? ''); ?>', '<?php echo e($item['series_sold'] ?? ''); ?>');
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    // Start with one empty row
    addRow();
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/orders/create.blade.php ENDPATH**/ ?>