<?php $__env->startSection('content'); ?>
<h1>Edit Listing</h1>
<form action="<?php echo e(route('post.update', $listing)); ?>" method="post" enctype="multipart/form-data" class="card" style="padding:16px;">
  <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
  <div class="field"><label>Title</label><input class="input" name="title" maxlength="100" required value="<?php echo e(old('title', $listing->title)); ?>"><span class="muted"><?php echo e(strlen($listing->title)); ?> / 100</span></div>
  <div class="field"><label>Description</label><textarea class="input" name="description" rows="4" required><?php echo e(old('description', $listing->description)); ?></textarea></div>
  <div class="field"><label>Category</label><select class="input" name="category_id">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($category->id); ?>" <?php echo e($category->id === $listing->category_id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $subcategories->where('parent_id', $category->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($sub->id); ?>" <?php echo e($sub->id === $listing->category_id ? 'selected' : ''); ?>>&nbsp;&nbsp;<?php echo e($sub->name); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </select></div>
  <div class="field"><label>Condition</label><select class="input" name="condition">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Models\Listing::CONDITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($condition); ?>" <?php echo e($listing->condition === $condition ? 'selected' : ''); ?>><?php echo e(\App\Models\Listing::labelForCondition($condition)); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </select></div>
  <div class="field"><label>Price ($)</label><input class="input" name="price_dollars" type="number" min="0" step="1" value="<?php echo e($listing->is_free ? '' : ($listing->price_cents / 100)); ?>"></div>
  <label><input type="checkbox" name="is_free" value="1" <?php echo e($listing->is_free ? 'checked' : ''); ?>> Mark as FREE / Giveaway</label>
  <div class="field" style="margin-top:12px;"><label>Price Type</label><select class="input" name="price_type"><option value="sale" <?php echo e($listing->price_type === 'sale' ? 'selected' : ''); ?>>For Sale</option><option value="rent_monthly" <?php echo e($listing->price_type === 'rent_monthly' ? 'selected' : ''); ?>>Rent (per month)</option></select></div>
  <div class="field"><label>Location / Neighborhood</label><input class="input" name="location_neighbourhood" required value="<?php echo e(old('location_neighbourhood', $listing->location_neighbourhood)); ?>"></div>
  <div class="field"><label>Phone</label><input class="input" name="phone" value="<?php echo e(old('phone', $listing->phone)); ?>"></div>
  <div class="field"><label>Contact Method</label><select class="input" name="contact_method"><option value="chat_and_phone" <?php echo e($listing->contact_method === 'chat_and_phone' ? 'selected' : ''); ?>>Allow both Chat and Phone calls</option><option value="chat_only" <?php echo e($listing->contact_method === 'chat_only' ? 'selected' : ''); ?>>Chat only</option></select></div>
  <label><input type="checkbox" name="phone_visible" value="1" <?php echo e($listing->phone_visible ? 'checked' : ''); ?>> Show phone number on listing</label>
  <h2 style="margin-top:16px;">Photos (<?php echo e($listing->photos->count()); ?> / 10)</h2>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $listing->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">
      <img src="<?php echo e($photo->thumb_url ?? $photo->url); ?>" alt="Photo" style="width:80px;height:60px;object-fit:cover;">
      <span><?php echo e($photo->is_cover ? 'Cover' : ''); ?></span>
      <form action="<?php echo e(route('post.photos.cover', [$listing, $photo->id])); ?>" method="post"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Set as Cover</button></form>
      <form action="<?php echo e(route('post.photos.destroy', [$listing, $photo->id])); ?>" method="post"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-outline" type="submit">Remove</button></form>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <div class="field"><label>Add More Photos</label><input type="file" name="photos[]" multiple accept="image/jpeg,image/png"></div>
  <button class="btn" type="submit">Save Changes</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/post/edit.blade.php ENDPATH**/ ?>