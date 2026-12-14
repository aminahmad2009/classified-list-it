<?php $__env->startSection('content'); ?>
<p><a href="<?php echo e(route('home')); ?>">Home</a> &gt; <?php echo e($listing->category->name); ?> &gt; <?php echo e($listing->title); ?></p>
<p><a href="<?php echo e(route('browse.index')); ?>">&larr; Back to Results</a></p>
<div class="layout-detail">
  <div class="card" style="padding:16px;">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->photos->count()): ?>
      <div class="gallery">
        <img src="<?php echo e($listing->photos->first()->url); ?>" alt="<?php echo e($listing->title); ?>" class="gallery-main">
      </div>
      <div class="gallery-thumbs">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $listing->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <img src="<?php echo e($photo->thumb_url ?? $photo->url); ?>" alt="Photo <?php echo e($loop->iteration); ?> of <?php echo e($listing->photos->count()); ?>" class="<?php echo e($photo->is_cover ? 'thumb-active' : ''); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </div>
      <p class="muted">1 / <?php echo e($listing->photos->count()); ?> photos</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <h1><?php echo e($listing->title); ?></h1>
    <p><span class="price <?php echo e($listing->is_free ? 'price-free' : ''); ?>"><?php echo e($listing->priceLabel()); ?></span> <span class="badge">FREE Posting</span> <span class="badge"><?php echo e($listing->conditionLabel()); ?></span></p>
    <p class="muted">Condition: <?php echo e($listing->conditionLabel()); ?> &middot; Category: <?php echo e($listing->category->name); ?> &middot; Posted: <?php echo e($listing->created_at->diffForHumans()); ?> &middot; Views: <?php echo e($listing->views); ?> &middot; ID: #<?php echo e($listing->id); ?></p>
    <h2>Details</h2>
    <p><?php echo e($listing->description); ?></p>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->specs->count()): ?>
      <h2>Specifications</h2>
      <table class="spec-table">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $listing->specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr><th><?php echo e($spec->key); ?></th><td><?php echo e($spec->value); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </table>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <h2>Location</h2>
    <div class="location-card">
      <p><strong><?php echo e($listing->location_neighbourhood); ?>, <?php echo e($listing->location_city); ?>, <?php echo e($listing->location_state); ?></strong></p>
      <p class="muted">Approximate neighbourhood shown. Exact address is shared in chat only. No live map yet - map provider is still open.</p>
    </div>
  </div>
  <div>
    <?php echo $__env->make('components.seller-card', ['listing' => $listing], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div style="margin-top:16px;"><?php echo $__env->make('components.safety-tips', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div style="margin-top:16px;" class="card">
      <div style="padding:16px;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
          <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('favourite-button', ['listing' => $listing]);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3499019907-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        <?php else: ?>
          <a class="btn btn-outline" href="<?php echo e(route('login')); ?>">Log in to Save to Favorites</a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div style="margin-top:8px;">
          <label for="share-link">Share this listing</label>
          <input class="input" id="share-link" type="text" readonly value="<?php echo e($listing->url()); ?>" onclick="this.select()">
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
          <form action="<?php echo e(route('listings.report', $listing)); ?>" method="post" style="margin-top:8px;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="reason" value="Reported from listing page">
            <button class="btn btn-outline" type="submit">Report Ad</button>
          </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($related->count()): ?>
  <h2 style="margin-top:24px;">Related Listings</h2>
  <div class="grid">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedListing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php echo $__env->make('components.listing-card', ['listing' => $relatedListing], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/listings/show.blade.php ENDPATH**/ ?>