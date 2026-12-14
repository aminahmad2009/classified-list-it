<article class="card listing-card">
  <a href="<?php echo e($listing->url()); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->coverPhoto): ?>
      <img src="<?php echo e($listing->coverPhoto->url); ?>" alt="<?php echo e($listing->title); ?>" loading="lazy">
    <?php else: ?>
      <div class="listing-photo-placeholder"><?php echo e($listing->title); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </a>
  <div class="card-body">
    <div>
      <span class="price <?php echo e($listing->is_free ? 'price-free' : ''); ?>"><?php echo e($listing->priceLabel()); ?></span>
      <span class="badge"><?php echo e($listing->conditionLabel()); ?></span>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->is_featured): ?>
        <span class="badge badge-free">Featured</span>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div><a href="<?php echo e($listing->url()); ?>"><?php echo e($listing->title); ?></a></div>
    <div class="muted"><?php echo e($listing->location_neighbourhood); ?>, <?php echo e($listing->location_city); ?>

      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->distanceFrom(41.8781, -87.6298) !== null): ?>
        (<?php echo e($listing->distanceFrom(41.8781, -87.6298)); ?> mi)
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      &middot; <?php echo e($listing->conditionLabel()); ?>

    </div>
    <div class="muted"><?php echo e($listing->created_at->diffForHumans()); ?> &middot; <?php echo e($listing->views); ?> views</div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->user && $listing->user->isVerified()): ?>
      <span class="badge badge-verified">Verified Seller</span>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
      <div style="margin-top:8px;">
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('favourite-button', ['listing' => $listing]);

$__key = 'fav-' . $listing->id;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3903985602-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
      </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
</article>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/components/listing-card.blade.php ENDPATH**/ ?>