<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'MFS'); ?> — <?php echo e(\App\Models\Setting::get('shop_name', 'MFS')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .sidebar-link { transition: all 0.15s ease; }
        .sidebar-link:hover { background: rgba(255,255,255,0.1); }
        .sidebar-link.active { background: rgba(255,255,255,0.18); box-shadow: inset 3px 0 0 #a5b4fc; }
        .gradient-text { background: linear-gradient(135deg, #a5b4fc, #f0abfc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .card-stat { position: relative; overflow: hidden; }
        .card-stat::before { content: ''; position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: rgba(255,255,255,0.08); }
        .card-stat::after { content: ''; position: absolute; top: 20px; right: 20px; width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.06); }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); transition: all 0.2s; box-shadow: 0 4px 15px rgba(99,102,241,0.35); }
        .btn-primary:hover { background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 6px 20px rgba(99,102,241,0.45); transform: translateY(-1px); }
        .page-card { background: white; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; }
        ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 antialiased">

<div class="flex min-h-screen">

    
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col
                  bg-gradient-to-b from-indigo-900 via-indigo-800 to-purple-900
                  transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

        
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
            <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                <span class="text-white font-black text-sm tracking-tight">MFS</span>
            </div>
            <div>
                <p class="font-bold text-white text-base leading-tight">
                    <?php echo e(\App\Models\Setting::get('shop_name', 'MFS')); ?>

                </p>
                <p class="text-indigo-300 text-xs">Kids Wholesale</p>
            </div>
        </div>

        
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

            <a href="<?php echo e(route('dashboard')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/80
                      <?php echo e(request()->routeIs('dashboard') ? 'active text-white' : ''); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <a href="<?php echo e(route('products.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/80
                      <?php echo e(request()->routeIs('products.*') ? 'active text-white' : ''); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                Products
            </a>

            <a href="<?php echo e(route('restock.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/80
                      <?php echo e(request()->routeIs('restock.*') ? 'active text-white' : ''); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                </svg>
                Restock
            </a>

            <div class="pt-2 pb-1 px-3">
                <p class="text-xs font-semibold text-indigo-400 uppercase tracking-wider">Sales</p>
            </div>

            
            <a href="<?php echo e(route('orders.create')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-white
                      bg-gradient-to-r from-indigo-500/40 to-purple-500/40 border border-white/20
                      hover:from-indigo-500/60 hover:to-purple-500/60 transition-all duration-150">
                <div class="w-5 h-5 flex-shrink-0 flex items-center justify-center">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                Record Sale
            </a>

            <a href="<?php echo e(route('orders.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/80
                      <?php echo e(request()->routeIs('orders.index') || request()->routeIs('orders.show') ? 'active text-white' : ''); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                Sales History
            </a>

            <a href="<?php echo e(route('clients.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/80
                      <?php echo e(request()->routeIs('clients.*') ? 'active text-white' : ''); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Clients
            </a>

            
            <div class="pt-2 pb-1 px-3">
                <p class="text-xs font-semibold text-indigo-400 uppercase tracking-wider">AI</p>
            </div>

            <a href="<?php echo e(route('chat.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/80
                      <?php echo e(request()->routeIs('chat.*') ? 'active text-white' : ''); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.7-1.4 2.7H4.198c-1.43 0-2.4-1.7-1.4-2.7L4.2 15.3"/>
                </svg>
                AI Assistant
            </a>

        </nav>

        
        <div class="px-4 py-4 border-t border-white/10 space-y-3">

            
            <div id="rate-display"
                 onclick="document.getElementById('rate-display').classList.add('hidden'); document.getElementById('rate-form').classList.remove('hidden'); document.getElementById('rate-input').focus();"
                 class="bg-white/10 hover:bg-white/15 rounded-xl px-3 py-2 text-center cursor-pointer transition-colors group">
                <p class="text-xs text-indigo-300">Exchange Rate <span class="text-indigo-400 group-hover:text-white text-xs">✎</span></p>
                <p class="text-white font-semibold text-sm">1$ = <?php echo e(number_format(\App\Models\Setting::get('lbp_rate', 89500))); ?> L.L</p>
            </div>

            <form id="rate-form" action="<?php echo e(route('settings.update')); ?>" method="POST" class="hidden">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="shop_name" value="<?php echo e(\App\Models\Setting::get('shop_name', 'MFS')); ?>">
                <input type="hidden" name="low_stock" value="<?php echo e(\App\Models\Setting::get('low_stock_alert', 5)); ?>">
                <div class="bg-white/10 rounded-xl px-3 py-2">
                    <p class="text-xs text-indigo-300 mb-1.5">1$ = ? L.L</p>
                    <div class="flex gap-1.5">
                        <input id="rate-input" type="number" name="lbp_rate"
                               value="<?php echo e(\App\Models\Setting::get('lbp_rate', 89500)); ?>"
                               class="flex-1 bg-white/15 border border-white/20 text-white text-xs font-semibold rounded-lg px-2 py-1.5 focus:outline-none focus:border-indigo-300 w-0"
                               placeholder="89500">
                        <button type="submit"
                                class="bg-indigo-500 hover:bg-indigo-400 text-white text-xs font-bold px-2.5 py-1.5 rounded-lg transition-colors flex-shrink-0">
                            ✓
                        </button>
                        <button type="button"
                                onclick="document.getElementById('rate-form').classList.add('hidden'); document.getElementById('rate-display').classList.remove('hidden');"
                                class="bg-white/10 hover:bg-white/20 text-white/60 text-xs px-2 py-1.5 rounded-lg transition-colors flex-shrink-0">
                            ✕
                        </button>
                    </div>
                </div>
            </form>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-indigo-600/60 flex items-center justify-center text-xs font-bold text-white">
                        <?php echo e(strtoupper(substr(session('user_name', 'A'), 0, 1))); ?>

                    </div>
                    <span class="text-white/70 text-xs font-medium"><?php echo e(session('user_name', 'Admin')); ?></span>
                </div>
                <div class="flex items-center gap-1">
                    <a href="<?php echo e(route('settings.index')); ?>"
                       class="p-1.5 rounded-lg text-white/50 hover:text-white hover:bg-white/10 transition-colors
                              <?php echo e(request()->routeIs('settings.*') ? 'text-white bg-white/10' : ''); ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="p-1.5 rounded-lg text-white/50 hover:text-red-400 hover:bg-white/10 transition-colors" title="Logout">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    
    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">

        
        <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-200/80 px-6 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                
                <button id="menuBtn" onclick="toggleSidebar()"
                        class="lg:hidden p-2 rounded-xl hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-bold text-slate-800"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('orders.create')); ?>"
                   class="btn-primary hidden sm:inline-flex items-center gap-2 text-white text-sm font-semibold px-4 py-2 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Record Sale
                </a>
            </div>
        </header>

        
        <?php if(session('success')): ?>
        <div class="mx-6 mt-4">
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <?php echo e(session('success')); ?>

                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600">✕</button>
            </div>
        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div class="mx-6 mt-4">
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <?php echo e(session('error')); ?>

                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600">✕</button>
            </div>
        </div>
        <?php endif; ?>

        
        <main class="flex-1 p-6">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        
        <footer class="px-6 py-4 text-center text-xs text-slate-400 border-t border-slate-100">
            <?php echo e(\App\Models\Setting::get('shop_name', 'MFS')); ?> &copy; <?php echo e(date('Y')); ?>

        </footer>
    </div>
</div>


<div id="overlay" onclick="toggleSidebar()"
     class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden backdrop-blur-sm"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
</script>
</body>
</html>
<?php /**PATH C:\Users\USER\Documents\Claude\Projects\baby_stock\resources\views/layouts/app.blade.php ENDPATH**/ ?>