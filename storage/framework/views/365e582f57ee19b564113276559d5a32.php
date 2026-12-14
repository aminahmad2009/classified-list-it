<?php $__env->startSection('content'); ?>
<h1>Messages</h1>
<form method="get" action="<?php echo e(route('messages.index')); ?>" style="display:flex;gap:8px;margin-bottom:12px;">
  <input class="input" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search messages...">
  <input type="hidden" name="tab" value="<?php echo e(request('tab', 'all')); ?>">
  <button class="btn" type="submit">Search</button>
</form>
<p><a href="<?php echo e(route('messages.index', ['tab' => 'all'])); ?>">All Chats</a> | <a href="<?php echo e(route('messages.index', ['tab' => 'buying'])); ?>">Buying</a> | <a href="<?php echo e(route('messages.index', ['tab' => 'selling'])); ?>">Selling</a></p>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $chats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <div class="card" style="padding:16px;margin-bottom:12px;">
    <a href="<?php echo e(route('messages.show', $chat)); ?>"><strong><?php echo e($chat->otherParty(auth()->user())->name); ?></strong> - <?php echo e($chat->listing->title); ?></a>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($chat->unreadCountFor(auth()->user()) > 0): ?>
      <span class="badge"><?php echo e($chat->unreadCountFor(auth()->user())); ?> unread</span>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <p class="muted"><?php echo e($chat->latestMessage?->body ?? 'No messages yet.'); ?> &middot; <?php echo e($chat->last_message_at?->diffForHumans()); ?></p>
    <p><span class="price"><?php echo e($chat->listing->priceLabel()); ?></span></p>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No chats yet. Open a listing and tap Chat with Seller.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php echo e($chats->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/messages/index.blade.php ENDPATH**/ ?>