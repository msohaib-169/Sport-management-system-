<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\GuestLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    
    <?php if(config('app.debug') && session('dev_otp')): ?>
    <div id="dev-otp-banner" style="
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border: 2px dashed #f59e0b;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        position: relative;
    ">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
            <span style="font-size:18px;">🛠️</span>
            <span style="font-weight:700;font-size:13px;color:#92400e;letter-spacing:0.5px;">
                DEV MODE — Your OTP (not sent via email)
            </span>
        </div>
        <div style="
            font-size: 36px;
            font-weight: 900;
            letter-spacing: 12px;
            color: #1a3c6b;
            font-family: 'Courier New', monospace;
            text-align: center;
            background: rgba(255,255,255,0.6);
            border-radius: 8px;
            padding: 10px;
            margin: 8px 0;
            cursor: pointer;
        " onclick="fillOtpFromBanner('<?php echo e(session('dev_otp')); ?>')" title="Click to auto-fill">
            <?php echo e(session('dev_otp')); ?>

        </div>
        <p style="font-size:11px;color:#78350f;text-align:center;margin:0;">
            👆 Click the code to auto-fill · Remove <code>APP_DEBUG=false</code> in production
        </p>
    </div>
    <?php endif; ?>

    
    <?php if(session('status')): ?>
        <div class="mb-4 p-3 rounded-md text-sm text-green-700" style="background:#d1fae5; border:1px solid #6ee7b7;">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    
    <div class="text-center mb-6">
        <div style="width:64px;height:64px;background:linear-gradient(135deg,#1a3c6b,#2d6a9f);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <svg style="width:30px;height:30px;fill:none;stroke:#fff;stroke-width:2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Verify Your Identity</h2>
        <p class="text-sm text-gray-500 mt-1">
            We sent a 6-digit OTP to<br>
            <strong class="text-gray-700"><?php echo e($email); ?></strong>
        </p>
    </div>

    
    <form method="POST" action="<?php echo e(route('otp.verify.submit')); ?>" id="otp-form">
        <?php echo csrf_field(); ?>

        
        <?php if($errors->has('otp')): ?>
            <div class="mb-4 p-3 rounded-md text-sm text-red-700" style="background:#fee2e2; border:1px solid #fca5a5;">
                <?php echo e($errors->first('otp')); ?>

            </div>
        <?php endif; ?>

        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 text-center mb-4">
                Enter the 6-digit code
            </label>

            
            <input type="hidden" name="otp" id="otp-hidden">

            
            <div id="otp-boxes" style="display:flex;gap:10px;justify-content:center;">
                <?php for($i = 0; $i < 6; $i++): ?>
                    <input
                        type="text"
                        inputmode="numeric"
                        maxlength="1"
                        id="otp-box-<?php echo e($i); ?>"
                        class="otp-digit-box"
                        autocomplete="off"
                        style="
                            width: 48px;
                            height: 56px;
                            text-align: center;
                            font-size: 24px;
                            font-weight: 700;
                            border: 2px solid #d1d5db;
                            border-radius: 10px;
                            outline: none;
                            transition: border-color 0.2s, box-shadow 0.2s;
                            color: #1a3c6b;
                            background: #f9fafb;
                        "
                    >
                <?php endfor; ?>
            </div>
        </div>

        
        <button
            type="submit"
            id="verify-btn"
            style="
                width:100%;
                padding: 12px;
                background: linear-gradient(135deg, #1a3c6b, #2d6a9f);
                color: #fff;
                font-weight: 700;
                font-size: 15px;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                transition: opacity 0.2s;
                letter-spacing: 0.5px;
            "
            onmouseover="this.style.opacity='0.9'"
            onmouseout="this.style.opacity='1'"
        >
            Verify OTP
        </button>
    </form>

    
    <div class="text-center mt-5">
        <p class="text-sm text-gray-500">
            Didn't receive the code?
        </p>
        <p class="text-sm text-gray-500 mt-1">
            Resend available in
            <strong id="countdown-display" class="text-gray-800">10:00</strong>
        </p>

        <form method="POST" action="<?php echo e(route('otp.resend')); ?>" id="resend-form" class="mt-2">
            <?php echo csrf_field(); ?>
            <button
                type="submit"
                id="resend-btn"
                disabled
                style="
                    background: none;
                    border: none;
                    color: #1a3c6b;
                    font-weight: 600;
                    font-size: 14px;
                    cursor: not-allowed;
                    opacity: 0.4;
                    text-decoration: underline;
                    transition: opacity 0.2s;
                "
            >
                Resend OTP
            </button>
        </form>
    </div>

    <div class="text-center mt-4">
        <a href="<?php echo e(route('login')); ?>"
           style="font-size:13px;color:#6b7280;text-decoration:underline;">
            ← Back to Login
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const boxes    = Array.from({length: 6}, (_, i) => document.getElementById('otp-box-' + i));
            const hidden   = document.getElementById('otp-hidden');
            const form     = document.getElementById('otp-form');
            const resendBtn = document.getElementById('resend-btn');
            const countdownDisplay = document.getElementById('countdown-display');

            // ── OTP box behaviour ──────────────────────────────────────────
            boxes.forEach((box, idx) => {
                box.addEventListener('focus', () => {
                    box.style.borderColor = '#2d6a9f';
                    box.style.boxShadow   = '0 0 0 3px rgba(45,106,159,0.2)';
                    box.style.background  = '#fff';
                });
                box.addEventListener('blur', () => {
                    box.style.borderColor = '#d1d5db';
                    box.style.boxShadow   = 'none';
                    box.style.background  = '#f9fafb';
                });

                box.addEventListener('input', function () {
                    // keep only digits
                    this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
                    syncHidden();
                    if (this.value && idx < 5) boxes[idx + 1].focus();
                });

                box.addEventListener('keydown', function (e) {
                    if (e.key === 'Backspace' && !this.value && idx > 0) {
                        boxes[idx - 1].focus();
                        boxes[idx - 1].value = '';
                        syncHidden();
                    }
                });

                // Handle paste on any box
                box.addEventListener('paste', function (e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData)
                        .getData('text').replace(/[^0-9]/g, '').slice(0, 6);
                    pasted.split('').forEach((ch, i) => {
                        if (boxes[i]) boxes[i].value = ch;
                    });
                    syncHidden();
                    const next = Math.min(pasted.length, 5);
                    boxes[next].focus();
                });
            });

            function syncHidden() {
                hidden.value = boxes.map(b => b.value).join('');
            }

            // Auto-submit when all 6 digits filled
            form.addEventListener('input', function () {
                if (hidden.value.length === 6) {
                    setTimeout(() => form.submit(), 150);
                }
            });

            // Focus first box
            boxes[0].focus();

            // ── Countdown timer (10 minutes) ──────────────────────────────
            let seconds = 600;

            const interval = setInterval(() => {
                seconds--;
                if (seconds <= 0) {
                    clearInterval(interval);
                    countdownDisplay.textContent = '00:00';
                    resendBtn.disabled           = false;
                    resendBtn.style.cursor       = 'pointer';
                    resendBtn.style.opacity      = '1';
                    document.querySelector('.text-sm.text-gray-500:last-of-type').textContent = 'Resend available now';
                    countdownDisplay.style.display = 'none';
                    return;
                }
                const m = String(Math.floor(seconds / 60)).padStart(2, '0');
                const s = String(seconds % 60).padStart(2, '0');
                countdownDisplay.textContent = m + ':' + s;
            }, 1000);
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH D:\university-sports\resources\views/auth/otp-verify.blade.php ENDPATH**/ ?>