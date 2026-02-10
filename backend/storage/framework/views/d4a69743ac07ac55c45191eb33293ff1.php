

<?php $__env->startSection('title', 'Frontend Settings - FlyingDarkDev Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold gradient-text mb-2">Frontend Settings</h1>
        <p class="text-gray-300">Control landing page content, branding, and authentication providers.</p>
    </div>

    <form action="<?php echo e(route('frontend-settings.update')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="glass-card p-8 space-y-6">
            <h3 class="text-xl font-bold gradient-text">Branding</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2" for="branding_logo_light">Logo (Light)</label>
                    <input id="branding_logo_light" name="branding_logo_light" type="text" class="input-glass" value="<?php echo e(old('branding_logo_light', $branding['logo_light'])); ?>" placeholder="/images/logo/logo.svg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2" for="branding_logo_dark">Logo (Dark)</label>
                    <input id="branding_logo_dark" name="branding_logo_dark" type="text" class="input-glass" value="<?php echo e(old('branding_logo_dark', $branding['logo_dark'])); ?>" placeholder="/images/logo/DarkModeLogo.svg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2" for="branding_favicon">Favicon</label>
                    <input id="branding_favicon" name="branding_favicon" type="text" class="input-glass" value="<?php echo e(old('branding_favicon', $branding['favicon'])); ?>" placeholder="/favicon.ico">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2" for="branding_base_url">Frontend Base URL</label>
                    <input id="branding_base_url" name="branding_base_url" type="text" class="input-glass" value="<?php echo e(old('branding_base_url', $branding['base_url'])); ?>" placeholder="http://localhost:3000">
                    <p class="text-xs text-gray-400 mt-2">Used to generate OAuth callback URLs.</p>
                </div>
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-300">OAuth Callback URLs</label>
                    <div class="flex gap-2">
                        <input id="callback_google" type="text" readonly class="input-glass" value="<?php echo e($branding['base_url']); ?>/api/auth/callback/google">
                        <button type="button" class="btn-glass" data-copy-target="callback_google">Copy</button>
                    </div>
                    <div class="flex gap-2">
                        <input id="callback_github" type="text" readonly class="input-glass" value="<?php echo e($branding['base_url']); ?>/api/auth/callback/github">
                        <button type="button" class="btn-glass" data-copy-target="callback_github">Copy</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card p-8 space-y-6">
            <h3 class="text-xl font-bold gradient-text">Authentication</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center gap-3">
                    <input id="enable_sign_in" name="enable_sign_in" type="checkbox" class="h-4 w-4" <?php echo e(old('enable_sign_in', $auth['enable_sign_in']) ? 'checked' : ''); ?>>
                    <label for="enable_sign_in" class="text-gray-300">Enable Sign In</label>
                </div>
                <div class="flex items-center gap-3">
                    <input id="enable_sign_up" name="enable_sign_up" type="checkbox" class="h-4 w-4" <?php echo e(old('enable_sign_up', $auth['enable_sign_up']) ? 'checked' : ''); ?>>
                    <label for="enable_sign_up" class="text-gray-300">Enable Sign Up</label>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <input id="github_enabled" name="github_enabled" type="checkbox" class="h-4 w-4" <?php echo e(old('github_enabled', $auth['github_enabled']) ? 'checked' : ''); ?>>
                        <label for="github_enabled" class="text-gray-300">Enable GitHub OAuth</label>
                    </div>
                    <input name="github_client_id" type="text" class="input-glass" value="<?php echo e(old('github_client_id', $auth['github_client_id'])); ?>" placeholder="GitHub Client ID">
                    <input name="github_client_secret" type="text" class="input-glass" value="<?php echo e(old('github_client_secret', $auth['github_client_secret'])); ?>" placeholder="GitHub Client Secret">
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <input id="google_enabled" name="google_enabled" type="checkbox" class="h-4 w-4" <?php echo e(old('google_enabled', $auth['google_enabled']) ? 'checked' : ''); ?>>
                        <label for="google_enabled" class="text-gray-300">Enable Google OAuth</label>
                    </div>
                    <input name="google_client_id" type="text" class="input-glass" value="<?php echo e(old('google_client_id', $auth['google_client_id'])); ?>" placeholder="Google Client ID">
                    <input name="google_client_secret" type="text" class="input-glass" value="<?php echo e(old('google_client_secret', $auth['google_client_secret'])); ?>" placeholder="Google Client Secret">
                </div>
            </div>
            <p class="text-xs text-gray-400">OAuth secrets are stored on the backend and never sent to the browser.</p>
        </div>

        <div class="glass-card p-8 space-y-4">
            <h3 class="text-xl font-bold gradient-text">Header Data (JSON)</h3>
            <textarea name="header_data" rows="8" class="input-glass font-mono text-sm"><?php echo e(old('header_data', $headerDataJson)); ?></textarea>
        </div>

        <div class="glass-card p-8 space-y-4">
            <h3 class="text-xl font-bold gradient-text">Footer Data (JSON)</h3>
            <textarea name="footer_data" rows="10" class="input-glass font-mono text-sm"><?php echo e(old('footer_data', $footerDataJson)); ?></textarea>
        </div>

        <div class="glass-card p-8 space-y-4">
            <h3 class="text-xl font-bold gradient-text">Landing Page Data (JSON)</h3>
            <textarea name="page_data" rows="14" class="input-glass font-mono text-sm"><?php echo e(old('page_data', $pageDataJson)); ?></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Save Frontend Settings</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('[data-copy-target]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-copy-target');
            const input = document.getElementById(targetId);
            if (!input) return;
            input.select();
            input.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(input.value).catch(() => {});
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\youha\Videos\New folder\backend\resources\views/frontend-settings/index.blade.php ENDPATH**/ ?>