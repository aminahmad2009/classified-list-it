<?php $__env->startSection('content'); ?>
<h1><?php echo e($chat->listing->title); ?></h1>
<p class="muted">Chat with <?php echo e($chat->otherParty(auth()->user())->name); ?> &middot; <span class="price"><?php echo e($chat->listing->priceLabel()); ?></span></p>
<p><a href="<?php echo e($chat->listing->url()); ?>">View listing</a></p>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($chat->pendingOffer): ?>
  <p class="badge">Pending offer: $<?php echo e(number_format($chat->pendingOffer->amount_cents / 100)); ?> - <?php echo e($chat->pendingOffer->status); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('chat-box', ['chat' => $chat]);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1791337067-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
<form action="<?php echo e(route('users.block', $chat->otherParty(auth()->user()))); ?>" method="post" style="margin-top:12px;">
  <?php echo csrf_field(); ?>
  <button class="btn btn-outline" type="submit" onclick="return confirm('Block this user? You will no longer be able to message each other.')">Block this user</button>
</form>
<form action="<?php echo e(route('users.report', $chat->otherParty(auth()->user()))); ?>" method="post" style="margin-top:8px;display:flex;gap:8px;">
  <?php echo csrf_field(); ?>
  <input class="input" type="text" name="reason" placeholder="Report this user - reason" required maxlength="500">
  <button class="btn btn-outline" type="submit">Report user</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/messages/show.blade.php ENDPATH**/ ?>