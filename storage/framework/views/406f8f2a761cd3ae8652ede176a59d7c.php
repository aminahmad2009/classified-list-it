<?php $__env->startSection('content'); ?>
<h1>Browse Listings in Chicago, IL</h1>
<p><?php echo e(number_format($total)); ?> Results Found<?php echo e(! empty($filters['q']) ? ' for "' . $filters['q'] . '"' : ''); ?></p>
<div class="layout-browse">
  <?php echo $__env->make('components.filter-sidebar', ['categories' => $categories, 'filters' => $filters], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div>
    <div class="browse-toolbar">
      <div>
        <a class="btn <?php echo e(($filters['view'] ?? 'grid') === 'grid' ? '' : 'btn-outline'); ?>" href="<?php echo e(route('browse.index', array_merge($filters, ['view' => 'grid']))); ?>">Grid View</a>
        <a class="btn <?php echo e(($filters['view'] ?? 'grid') === 'list' ? '' : 'btn-outline'); ?>" href="<?php echo e(route('browse.index', array_merge($filters, ['view' => 'list']))); ?>">List View</a>
      </div>
      <form method="get" action="<?php echo e(route('browse.index')); ?>">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($key !== 'sort' && $value !== '' && $value !== null): ?>
            <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <label>Sort by:
          <select class="input" name="sort" onchange="this.form.submit()" style="width:auto;">
            <option value="recommended" <?php echo e(($filters['sort'] ?? 'recommended') === 'recommended' ? 'selected' : ''); ?>>Recommended</option>
            <option value="newest" <?php echo e(($filters['sort'] ?? '') === 'newest' ? 'selected' : ''); ?>>Newest</option>
            <option value="price_low" <?php echo e(($filters['sort'] ?? '') === 'price_low' ? 'selected' : ''); ?>>Price: Low to High</option>
            <option value="price_high" <?php echo e(($filters['sort'] ?? '') === 'price_high' ? 'selected' : ''); ?>>Price: High to Low</option>
          </select>
        </label>
      </form>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
        <form method="post" action="<?php echo e(route('saved-searches.store')); ?>" style="display:inline;">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="query" value="<?php echo e($filters['q'] ?? ''); ?>">
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="filters[<?php echo e($key); ?>]" value="<?php echo e($value); ?>">
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          <button class="btn btn-outline" type="submit">Save This Search</button>
        </form>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($savedSearches) && $savedSearches->count()): ?>
      <p class="muted">Saved searches:
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $savedSearches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $search): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e(route('browse.index', array_merge((array) $search->filters, ['q' => $search->query]))); ?>"><?php echo e($search->query ?: 'All listings'); ?></a><?php echo e(! $loop->last ? ' | ' : ''); ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="<?php echo e(($filters['view'] ?? 'grid') === 'list' ? 'list-view' : 'grid'); ?>">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php echo $__env->make('components.listing-card', ['listing' => $listing, 'view' => $filters['view'] ?? 'grid'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No listings found. Try clearing a filter.</p>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div style="margin-top:16px;"><?php echo e($listings->links()); ?></div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/browse/index.blade.php ENDPATH**/ ?>