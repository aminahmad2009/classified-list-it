<div class="card" style="padding:16px;">
  <h3><a href="<?php echo e(route('users.show', $listing->user)); ?>"><?php echo e($listing->user->name); ?></a></h3>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->user->isVerified()): ?>
    <span class="badge badge-verified">Verified Seller</span>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <span class="badge"><?php echo e($listing->user->sellerTypeLabel()); ?></span>
  <p class="muted">Rating <?php echo e($listing->user->rating_avg); ?> (<?php echo e($listing->user->rating_count); ?> reviews) &middot; Member since <?php echo e($listing->user->created_at->format('Y')); ?></p>
  <p class="muted"><?php echo e($listing->user->items_sold); ?> items sold &middot; <?php echo e($listing->user->response_rate); ?>% response rate &middot; Usually responds within 1 hour</p>
  <p class="muted"><?php echo e($listing->contact_method === 'chat_only' ? 'Chat only' : 'Chat and phone calls'); ?></p>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
    <form action="<?php echo e(route('messages.start', $listing)); ?>" method="post"><?php echo csrf_field(); ?><button class="btn" type="submit" style="width:100%;">Chat with <?php echo e(explode(' ', $listing->user->name)[0]); ?></button></form>
    <form action="<?php echo e(route('listings.offer', $listing)); ?>" method="post" style="margin-top:8px;">
      <?php echo csrf_field(); ?>
      <label for="offer_dollars">Make an Offer ($)</label>
      <input class="input" id="offer_dollars" name="offer_dollars" type="number" min="0" step="1" placeholder="e.g. 160">
      <button class="btn btn-outline" type="submit" style="width:100%;margin-top:8px;">Make an Offer</button>
    </form>
  <?php else: ?>
    <a class="btn" href="<?php echo e(route('login')); ?>" style="width:100%;">Log in to Chat with <?php echo e(explode(' ', $listing->user->name)[0]); ?></a>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->displayPhone()): ?>
    <button class="btn btn-outline" type="button" style="width:100%;margin-top:8px;" onclick="this.textContent='<?php echo e($listing->displayPhone()); ?>'">Show Phone Number</button>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/components/seller-card.blade.php ENDPATH**/ ?>