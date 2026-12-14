<?php $__env->startSection('content'); ?>
<h1>My Profile</h1>
<p><?php echo e($user->name); ?> &middot; <?php echo e($user->location_city); ?>, <?php echo e($user->location_state); ?> &middot; Member since <?php echo e($user->created_at->format('F Y')); ?></p>
<p><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->isVerified()): ?><span class="badge badge-verified">Verified Seller</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php echo e($user->sellerTypeLabel()); ?></p>
<p>Rating <?php echo e($user->rating_avg); ?> (<?php echo e($user->rating_count); ?> reviews) &middot; <?php echo e($user->items_sold); ?> items sold &middot; <?php echo e($user->response_rate); ?>% response rate</p>
<h2>Account Stats</h2>
<div class="stat-grid">
  <div class="card stat-card"><strong><?php echo e($activeCount); ?></strong><br>Active Listings</div>
  <div class="card stat-card"><strong><?php echo e($favourites->total()); ?></strong><br>Saved / Favorites</div>
  <div class="card stat-card"><strong><?php echo e($draftCount); ?></strong><br>Drafts</div>
  <div class="card stat-card"><strong><?php echo e($soldCount); ?></strong><br>Sold</div>
</div>
<div class="tabs">
  <a href="<?php echo e(route('profile.index', ['tab' => 'listings'])); ?>" class="<?php echo e($tab === 'listings' ? 'tab-active' : ''); ?>">My Listings</a>
  <a href="<?php echo e(route('profile.index', ['tab' => 'saved'])); ?>" class="<?php echo e($tab === 'saved' ? 'tab-active' : ''); ?>">Saved Items</a>
  <a href="<?php echo e(route('profile.index', ['tab' => 'reviews'])); ?>" class="<?php echo e($tab === 'reviews' ? 'tab-active' : ''); ?>">Reviews</a>
  <a href="<?php echo e(route('profile.index', ['tab' => 'drafts'])); ?>" class="<?php echo e($tab === 'drafts' ? 'tab-active' : ''); ?>">Drafts (<?php echo e($draftCount); ?>)</a>
</div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'saved'): ?>
  <h2>Saved Items</h2>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $favourites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $favourite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="padding:12px;margin-bottom:12px;"><a href="<?php echo e($favourite->listing->url()); ?>"><?php echo e($favourite->listing->title); ?></a> - <span class="price"><?php echo e($favourite->listing->priceLabel()); ?></span></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p>No saved items yet.</p>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <?php echo e($favourites->links()); ?>

<?php elseif($tab === 'reviews'): ?>
  <h2>Reviews</h2>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="padding:12px;margin-bottom:12px;">
      <strong><?php echo e($review->reviewer->name); ?></strong> - <?php echo e($review->rating); ?> / 5
      <p><?php echo e($review->body); ?></p>
      <p class="muted"><?php echo e($review->created_at->diffForHumans()); ?></p>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p>No reviews yet.</p>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php elseif($tab === 'drafts'): ?>
  <h2>Drafts</h2>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $drafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $draft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="padding:12px;margin-bottom:12px;">
      <a href="<?php echo e(route('post.review', $draft)); ?>"><?php echo e($draft->title); ?></a> - <span class="price"><?php echo e($draft->priceLabel()); ?></span> - Draft
      <form action="<?php echo e(route('post.publish', $draft)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn" type="submit">Publish Draft</button></form>
      <a href="<?php echo e(route('post.edit', $draft)); ?>">Edit</a>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p>No drafts. <a href="<?php echo e(route('post.create')); ?>">Post a free listing</a>.</p>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php else: ?>
  <h2>My Listings</h2>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="padding:12px;margin-bottom:12px;">
      <a href="<?php echo e($listing->url()); ?>"><?php echo e($listing->title); ?></a> - <span class="price"><?php echo e($listing->priceLabel()); ?></span> - <?php echo e($listing->status); ?>

      <a href="<?php echo e(route('post.edit', $listing)); ?>">Edit</a>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->status === 'live'): ?>
        <form action="<?php echo e(route('post.promote', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Promote</button></form>
        <form action="<?php echo e(route('post.mark-sold', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Mark Sold</button></form>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->status === 'draft'): ?>
        <form action="<?php echo e(route('post.publish', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn" type="submit">Publish Draft</button></form>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      <form action="<?php echo e(route('post.destroy', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-outline" type="submit" onclick="return confirm('Delete this listing?')">Delete</button></form>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p>No listings yet. <a href="<?php echo e(route('post.create')); ?>">Post a free listing</a>.</p>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <?php echo e($listings->links()); ?>

<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Saved Searches</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $savedSearches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $search): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p>
    <a href="<?php echo e(route('browse.index', array_merge((array) $search->filters, ['q' => $search->query]))); ?>"><?php echo e($search->query ?: 'All listings'); ?></a>
    <form action="<?php echo e(route('saved-searches.destroy', $search)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-outline" type="submit">Remove</button></form>
  </p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No saved searches yet. Save a search from the browse page.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Notifications</h2>
<p class="muted">New messages and offers appear in Messages. Email notifications are logged in Phase 1 and sent by mail in production.</p>
<h2>Safety &amp; Verification</h2>
<p><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->isVerified()): ?><span class="badge badge-verified">Verified</span> Your account is verified.<?php else: ?> Your account is not verified yet. Verification rules are still open - phone and email first, manual review for the Verified badge.<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
<h2>Help &amp; Support</h2>
<p><a href="<?php echo e(route('help')); ?>">Help</a> &middot; <a href="<?php echo e(route('safety')); ?>">Safety Tips</a> &middot; <a href="<?php echo e(route('terms')); ?>">Terms of Service and Privacy</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/profile/index.blade.php ENDPATH**/ ?>