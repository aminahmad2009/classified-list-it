<div>
  <div class="field"><label>Search</label><input class="input" type="search" wire:model.live="q" placeholder="Search items, cars, jobs..."></div>
  <div class="field"><label>Category</label>
    <select class="input" wire:model="category">
      <option value="">All Categories</option>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($category->slug); ?>"><?php echo e($category->name); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </select>
  </div>
  <div class="field"><label>Min Price ($)</label><input class="input" type="number" min="0" wire:model="minPrice"></div>
  <div class="field"><label>Max Price ($)</label><input class="input" type="number" min="0" wire:model="maxPrice"></div>
  <label><input type="checkbox" wire:model="freeOnly"> Free Items Only</label>
  <div class="field" style="margin-top:8px;"><label>Condition</label>
    <select class="input" wire:model="condition">
      <option value="">Any condition</option>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Models\Listing::CONDITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($condition); ?>"><?php echo e(\App\Models\Listing::labelForCondition($condition)); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </select>
  </div>
  <div class="field"><label>Seller Type</label>
    <select class="input" wire:model="sellerType">
      <option value="">All</option>
      <option value="private">Private Seller</option>
      <option value="business">Business</option>
      <option value="verified">Verified Seller</option>
    </select>
  </div>
  <div class="field"><label>Distance</label>
    <select class="input" wire:model="distance">
      <option value="">Any distance</option>
      <option value="5">Within 5 miles</option>
      <option value="10">Within 10 miles</option>
      <option value="15">Within 15 miles</option>
      <option value="25">Within 25 miles</option>
    </select>
  </div>
  <div style="display:flex;gap:8px;margin-top:8px;">
    <button class="btn" type="button" wire:click="apply">Apply</button>
    <button class="btn btn-outline" type="button" wire:click="clear">Clear</button>
  </div>
</div>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/livewire/search-filters.blade.php ENDPATH**/ ?>