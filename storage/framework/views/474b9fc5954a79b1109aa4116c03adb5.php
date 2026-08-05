<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — MFS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }

        body { background: #eef2ff; overflow: hidden; min-height: 100vh; }

        /* ── Clothing wallpaper ── */
        #bg-pattern {
            position: fixed;
            inset: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, 72px);
            gap: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .bg-icon {
            width: 72px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            opacity: 0.13;
            animation: sway 6s ease-in-out infinite;
            animation-delay: var(--d);
        }
        /* Alternate rows shift right by half a cell */
        .bg-icon:nth-child(odd) { transform: translateX(36px); }

        @keyframes sway {
            0%,100% { transform: translateX(var(--tx, 0)) rotate(-4deg) scale(1); }
            50%      { transform: translateX(var(--tx, 0)) rotate(4deg)  scale(1.07); }
        }
        .bg-icon:nth-child(odd) {
            --tx: 36px;
        }

        /* ── Frosted overlay so card sits cleanly ── */
        #overlay {
            position: fixed;
            inset: 0;
            background: rgba(238,242,255,0.55);
            backdrop-filter: blur(1px);
            z-index: 1;
            pointer-events: none;
        }

        /* ── MFS logo ── */
        .mfs-logo {
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: 1;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Card ── */
        .login-card {
            background: rgba(255,255,255,0.92);
            border-radius: 22px;
            box-shadow: 0 8px 40px rgba(99,102,241,0.13), 0 1px 3px rgba(0,0,0,0.06);
            border: 1px solid rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
        }

        /* ── Inputs ── */
        .input-field {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #1e293b;
            transition: all 0.2s;
        }
        .input-field::placeholder { color: #94a3b8; }
        .input-field:focus {
            background: #fff;
            border-color: #818cf8;
            outline: none;
            box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
        }

        /* ── Button ── */
        .btn-login {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 4px 15px rgba(99,102,241,0.35);
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            box-shadow: 0 6px 20px rgba(99,102,241,0.45);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    
    <div id="bg-pattern"></div>
    <div id="overlay"></div>

    
    <div class="relative z-10 w-full max-w-sm">

        
        <div class="text-center mb-7">
            <div class="mfs-logo text-6xl mb-2">MFS</div>
            <p class="text-slate-400 text-sm font-semibold tracking-widest uppercase">Kids Wholesale</p>
        </div>

        
        <div class="login-card p-8">

            <div class="mb-6">
                <h2 class="text-xl font-extrabold text-slate-800">Welcome back 👋</h2>
                <p class="text-slate-400 text-sm mt-1">Sign in to manage your stock</p>
            </div>

            <form method="POST" action="<?php echo e(route('login.post')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Username</label>
                    <input type="text" name="username" value="<?php echo e(old('username')); ?>" autofocus
                           class="input-field w-full rounded-xl px-4 py-3 text-sm font-medium <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="Enter your username">
                    <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1.5 font-semibold"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Password</label>
                    <input type="password" name="password"
                           class="input-field w-full rounded-xl px-4 py-3 text-sm font-medium"
                           placeholder="••••••••">
                </div>

                <button type="submit"
                        class="btn-login w-full text-white font-extrabold py-3.5 rounded-xl text-sm tracking-wide mt-1">
                    Sign In →
                </button>
            </form>
        </div>

    </div>

    <script>
        const icons = ['👕','👖','🧥','👗','🧦','👒','🧤','🩲','🧣','👚','👔','🩱'];
        const grid  = document.getElementById('bg-pattern');
        const cols  = Math.ceil(window.innerWidth  / 72) + 2;
        const rows  = Math.ceil(window.innerHeight / 72) + 2;
        const total = cols * rows;

        for (let i = 0; i < total; i++) {
            const el = document.createElement('div');
            el.className = 'bg-icon';
            el.textContent = icons[i % icons.length];
            el.style.setProperty('--d', (Math.random() * 5).toFixed(2) + 's');
            grid.appendChild(el);
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\Capstone Projects\baby_stock\resources\views/auth/login.blade.php ENDPATH**/ ?>