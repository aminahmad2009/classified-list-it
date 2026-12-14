<aside class="card" style="padding:16px;">
  <form action="<?php echo e(route('browse.index')); ?>" method="get">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($filters['q'])): ?>
      <input type="hidden" name="q" value="<?php echo e($filters['q']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <h3>Categories</h3>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <label style="display:block;"><input type="radio" name="category" value="<?php echo e($category->slug); ?>" <?php echo e(($filters['category'] ?? '') === $category->slug ? 'checked' : ''); ?>> <?php echo e($category->name); ?></label>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <label style="display:block;"><input type="radio" name="category" value="" <?php echo e(empty($filters['category']) ? 'checked' : ''); ?>> All Categories</label>
    <h3 style="margin-top:16px;">Price Range</h3>
    <p class="muted">$0 - $1000+</p>
    <input class="input" type="number" name="min_price" placeholder="Min" min="0" value="<?php echo e($filters['min_price'] ?? ''); ?>">
    <input class="input" type="number" name="max_price" placeholder="Max" min="0" value="<?php echo e($filters['max_price'] ?? ''); ?>" style="margin-top:8px;">
    <label style="display:block;margin-top:8px;"><input type="checkbox" name="free_only" value="1" <?php echo e(!empty($filters['free_only']) ? 'checked' : ''); ?>> Show Free Items Only</label>
    <h3 style="margin-top:16px;">Distance / Location</h3>
    <p class="muted">Within 15 miles of Chicago, IL</p>
    <select class="input" name="distance">
      <option value="">Any distance</option>
      <option value="5" <?php echo e(($filters['distance'] ?? '') == '5' ? 'selected' : ''); ?>>Within 5 miles</option>
      <option value="10" <?php echo e(($filters['distance'] ?? '') == '10' ? 'selected' : ''); ?>>Within 10 miles</option>
      <option value="15" <?php echo e(($filters['distance'] ?? '') == '15' ? 'selected' : ''); ?>>Within 15 miles</option>
      <option value="25" <?php echo e(($filters['distance'] ?? '') == '25' ? 'selected' : ''); ?>>Within 25 miles</option>
    </select>
    <h3 style="margin-top:16px;">Condition</h3>
    <select class="input" name="condition">
      <option value="">Any condition</option>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Models\Listing::CONDITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($condition); ?>" <?php echo e(($filters['condition'] ?? '') === $condition ? 'selected' : ''); ?>><?php echo e(\App\Models\Listing::labelForCondition($condition)); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </select>
    <h3 style="margin-top:16px;">Seller Type</h3>
    <label style="display:block;"><input type="radio" name="seller_type" value="" <?php echo e(empty($filters['seller_type']) ? 'checked' : ''); ?>> All</label>
    <label style="display:block;"><input type="radio" name="seller_type" value="private" <?php echo e(($filters['seller_type'] ?? '') === 'private' ? 'checked' : ''); ?>> Private Seller</label>
    <label style="display:block;"><input type="radio" name="seller_type" value="business" <?php echo e(($filters['seller_type'] ?? '') === 'business' ? 'checked' : ''); ?>> Business</label>
    <label style="display:block;"><input type="radio" name="seller_type" value="verified" <?php echo e(($filters['seller_type'] ?? '') === 'verified' ? 'checked' : ''); ?>> Verified Seller</label>
    <h3 style="margin-top:16px;">Date Posted</h3>
    <select class="input" name="date_posted">
      <option value="">Anytime</option>
      <option value="24h" <?php echo e(($filters['date_posted'] ?? '') === '24h' ? 'selected' : ''); ?>>Last 24 hours</option>
      <option value="7d" <?php echo e(($filters['date_posted'] ?? '') === '7d' ? 'selected' : ''); ?>>Last 7 days</option>
    </select>
    <button class="btn" type="submit" style="margin-top:16px;width:100%;">Apply Filters</button>
    <a href="<?php echo e(route('browse.index')); ?>" style="display:block;margin-top:8px;">Clear Filters</a>
  </form>
  <div style="margin-top:16px;">
    <h3>Livewire Filters</h3>
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('search-filters', ['filters' => $filters]);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2403409000-0', $__key);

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
</aside>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/components/filter-sidebar.blade.php ENDPATH**/ ?>