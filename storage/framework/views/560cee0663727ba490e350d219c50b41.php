<?php $__env->startSection('title', 'Products'); ?>

<?php $__env->startSection('content'); ?>
<?php use App\Helpers\Currency; ?>
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Products</h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e($products->count()); ?> product(s) in catalogue</p>
        </div>
        <a href="<?php echo e(route('products.create')); ?>"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Product
        </a>
    </div>

    <?php if($products->isEmpty()): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <p class="text-gray-400 text-sm">No products yet. <a href="<?php echo e(route('products.create')); ?>" class="text-indigo-600 hover:underline">Add your first product →</a></p>
        </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">

            
            <div class="h-44 bg-gray-50 flex items-center justify-center overflow-hidden relative group">
                <?php if($product->image_path): ?>
                    <?php
                        $path = $product->image_path;
                        if (str_starts_with($path, 'product-images/')) {
                            $imgUrl = asset($path);
                        } elseif (preg_match('/^[A-Za-z]:/', $path)) {
                            $imgUrl = route('products.image', $product);
                        } else {
                            $imgUrl = Storage::url($path);
                        }
                    ?>
                    <img src="<?php echo e($imgUrl); ?>"
                         alt="<?php echo e($product->name); ?>"
                         class="h-full w-full object-cover cursor-zoom-in"
                         onclick="openLightbox(this.src, '<?php echo e(addslashes($product->name)); ?>')"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors pointer-events-none flex items-center justify-center">
                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm4-8H7m4-4v8"/>
                        </svg>
                    </div>
                    <div class="flex-col items-center gap-2 text-gray-300 hidden">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs">No image</span>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center gap-2 text-gray-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs">No image</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="p-5 flex-1 flex flex-col gap-4">

                
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-gray-900 text-base"><?php echo e($product->name); ?></h2>
                        <?php if($product->reference_code): ?>
                        <p class="text-xs font-mono text-indigo-400 mt-0.5"><?php echo e($product->reference_code); ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-gray-400 mt-0.5">Sizes: <?php echo e($product->sizes); ?></p>
                    </div>
                    <?php if($product->hasLowStock()): ?>
                        <span class="text-xs bg-yellow-100 text-yellow-700 font-semibold px-2 py-1 rounded-lg whitespace-nowrap flex-shrink-0">⚠ Low Stock</span>
                    <?php endif; ?>
                </div>

                
                <div class="bg-gray-50 rounded-xl p-3 grid grid-cols-3 gap-3 text-center text-xs">
                    <div>
                        <p class="text-gray-400">Pcs / Series</p>
                        <p class="font-bold text-gray-800 text-sm mt-0.5"><?php echo e($product->pieces_per_series); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Series in Stock</p>
                        <p class="font-bold text-indigo-600 text-sm mt-0.5"><?php echo e($product->stock_series); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Total Pieces</p>
                        <p class="font-bold text-green-600 text-sm mt-0.5"><?php echo e($product->total_pieces); ?></p>
                    </div>
                </div>

                
                <?php $margin = $product->cost_per_piece > 0 ? (($product->sell_per_piece - $product->cost_per_piece) / $product->cost_per_piece) * 100 : 0; ?>
                <div class="grid grid-cols-3 gap-3 text-xs text-center">
                    <div>
                        <p class="text-gray-400">Cost/pc</p>
                        <p class="font-semibold text-gray-700"><?php echo e(Currency::usd($product->cost_per_piece)); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Sell/pc</p>
                        <p class="font-semibold text-indigo-600"><?php echo e(Currency::usd($product->sell_per_piece)); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400">Margin</p>
                        <p class="font-semibold <?php echo e($margin < 10 ? 'text-red-500' : 'text-green-600'); ?>"><?php echo e(number_format($margin, 1)); ?>%</p>
                    </div>
                </div>

                
                <div class="flex gap-2 mt-auto pt-1">
                    <a href="<?php echo e(route('products.edit', $product)); ?>"
                       class="flex-1 text-center text-sm font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-xl transition-colors">
                        Edit
                    </a>
                    <a href="<?php echo e(route('restock.create', ['product_id' => $product->id])); ?>"
                       class="text-sm font-medium bg-green-50 hover:bg-green-100 text-green-700 px-3 py-2 rounded-xl transition-colors">
                        + Stock
                    </a>
                    <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST"
                          onsubmit="return confirm('Delete <?php echo e(addslashes($product->name)); ?>? This cannot be undone.')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                                class="text-sm font-medium bg-red-50 hover:bg-red-100 text-red-600 px-3 py-2 rounded-xl transition-colors">
                            ✕
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>


<div id="lightbox"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm"
     onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors" onclick="closeLightbox()">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
    <img id="lightbox-img" src="" alt=""
         class="max-h-[90vh] max-w-[90vw] object-contain rounded-xl shadow-2xl"
         onclick="event.stopPropagation()">
    <p id="lightbox-caption" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/70 text-sm font-medium"></p>
</div>

<script>
function openLightbox(src, name) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = name;
    lb.classList.remove('hidden');
    lb.classList.add('flex');
    document.addEventListener('keydown', _lbKey);
}
function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
    document.removeEventListener('keydown', _lbKey);
}
function _lbKey(e) { if (e.key === 'Escape') closeLightbox(); }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Desktop\Capstone Projects\baby_stock\resources\views/products/index.blade.php ENDPATH**/ ?>