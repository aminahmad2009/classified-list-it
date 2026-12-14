<div class="card" style="padding:16px;" wire:poll.5000ms>
  <div class="chat-messages">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <p class="<?php echo e($message->sender_id === auth()->id() ? 'chat-mine' : 'chat-theirs'); ?>">
        <strong><?php echo e($message->sender->name); ?>:</strong> <?php echo e($message->body); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($message->offer): ?>
          <span class="badge">Offer $<?php echo e(number_format($message->offer->amount_cents / 100)); ?> - <?php echo e($message->offer->status); ?></span>
        <?php elseif($message->offer_cents): ?>
          <span class="badge">Offer $<?php echo e(number_format($message->offer_cents / 100)); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span class="muted"><?php echo e($message->created_at->diffForHumans()); ?></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($message->sender_id === auth()->id() && $message->isReadByOther($chat)): ?>
          <span class="muted">Seen</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </p>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($message->offer && $message->offer->isPending()): ?>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($chat->seller_id === auth()->id()): ?>
            <button class="btn" type="button" wire:click="acceptOffer(<?php echo e($message->offer->id); ?>)">Accept $<?php echo e(number_format($message->offer->amount_cents / 100)); ?></button>
            <button class="btn btn-outline" type="button" wire:click="declineOffer(<?php echo e($message->offer->id); ?>)">Decline</button>
            <span style="display:flex;gap:4px;">
              <input class="input" type="number" min="1" wire:model="counterCents" placeholder="Counter in cents" style="max-width:160px;">
              <button class="btn btn-outline" type="button" wire:click="counterOffer(<?php echo e($message->offer->id); ?>)">Counter</button>
            </span>
          <?php else: ?>
            <button class="btn btn-outline" type="button" wire:click="withdrawOffer(<?php echo e($message->offer->id); ?>)">Withdraw offer</button>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="muted">No messages yet. Say hello to the seller.</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($otherTyping): ?>
    <p class="muted"><?php echo e($otherName); ?> is typing...</p>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <form wire:submit="send">
    <input class="input" type="text" wire:model="body" wire:keydown.debounce.500ms="typing" placeholder="Write a message...">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div style="display:flex;gap:8px;margin-top:8px;">
      <input class="input" type="number" min="0" wire:model="offerCents" placeholder="Offer in cents (optional)" style="max-width:200px;">
      <button class="btn btn-outline" type="button" wire:click="sendOffer">Send Offer</button>
      <button class="btn" type="submit">Send</button>
    </div>
  </form>
  <p class="muted" style="margin-top:8px;">Safety: never pay in advance or by wire transfer. Meet in a public place and check the item before paying. <a href="<?php echo e(route('safety')); ?>">Safety tips</a></p>
</div>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/livewire/chat-box.blade.php ENDPATH**/ ?>