<div class="card" style="padding:16px;">
  <div class="steps">
    <span class="<?php echo e($step === 1 ? 'step-active' : ''); ?>">1. Category &amp; Title</span> &rarr;
    <span class="<?php echo e($step === 2 ? 'step-active' : ''); ?>">2. Details &amp; Photos</span> &rarr;
    <span class="<?php echo e($step === 3 ? 'step-active' : ''); ?>">3. Location &amp; Price</span> &rarr;
    <span class="<?php echo e($step === 4 ? 'step-active' : ''); ?>">4. Publish</span>
  </div>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 1): ?>
    <div class="field"><label>Listing Title *</label><input class="input" wire:model="title" maxlength="100" placeholder="e.g. Trek Marlin 5 Mountain Bike - Medium Frame"><span class="muted"><?php echo e(strlen($title)); ?> / 100</span><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <div class="field"><label>Category *</label>
      <select class="input" wire:model="categoryId">
        <option value="">Choose a category</option>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $subcategories->where('parent_id', $category->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($sub->id); ?>">&nbsp;&nbsp;<?php echo e($sub->name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </select><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['categoryId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div class="field"><label>Condition *</label>
      <select class="input" wire:model="condition">
        <option value="new">New</option>
        <option value="like_new">Like New / Gently Used</option>
        <option value="very_good">Very Good</option>
        <option value="good">Good</option>
        <option value="fair">Fair</option>
      </select>
    </div>
  <?php elseif($step === 2): ?>
    <div class="field"><label>Upload Photos (Up to 10 photos - Free)</label>
      <input type="file" wire:model="photos" multiple accept="image/jpeg,image/png">
      <p class="muted">Supports JPG, PNG up to 10MB each. High-quality photos get 3x more views.</p>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($photos)): ?>
        <ul>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($photo->getClientOriginalName()); ?> <?php echo e($index === $coverIndex ? '(Cover)' : ''); ?>

              <button type="button" wire:click="setCover(<?php echo e($index); ?>)">Set as Cover</button>
              <button type="button" wire:click="removePhoto(<?php echo e($index); ?>)">Remove</button>
            </li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div class="field"><label>Detailed Description *</label><textarea class="input" wire:model="description" rows="4"></textarea><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <div class="field"><label>Brand (optional)</label><input class="input" wire:model="brand"></div>
    <div class="field"><label>Model (optional)</label><input class="input" wire:model="model"></div>
  <?php elseif($step === 3): ?>
    <div class="field"><label>Price ($)</label><input class="input" type="number" min="0" step="1" wire:model="priceDollars" placeholder="180"></div>
    <label><input type="checkbox" wire:model="isFree"> Mark as FREE / Giveaway</label>
    <div class="field" style="margin-top:12px;"><label>Price Type</label>
      <select class="input" wire:model="priceType"><option value="sale">For Sale</option><option value="rent_monthly">Rent (per month)</option></select>
    </div>
    <div class="field"><label>Location / Neighborhood *</label><input class="input" wire:model="locationNeighbourhood" placeholder="Lincoln Park, Chicago, IL"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['locationNeighbourhood'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <div class="field"><label>City</label><input class="input" wire:model="locationCity"></div>
    <div class="field"><label>State</label><input class="input" wire:model="locationState"></div>
    <div class="field"><label>Phone Number (optional)</label><input class="input" wire:model="phone" placeholder="(312) 555-0192"></div>
    <div class="field"><label>Contact Method</label>
      <select class="input" wire:model="contactMethod"><option value="chat_and_phone">Allow both Chat and Phone calls</option><option value="chat_only">Chat only</option></select>
    </div>
    <label><input type="checkbox" wire:model="phoneVisible"> Show phone number on listing</label>
  <?php else: ?>
    <h2>Review Your Listing</h2>
    <p><strong><?php echo e($title); ?></strong></p>
    <p><span class="price"><?php echo e($isFree ? 'FREE' : ($priceDollars !== null ? '$' . number_format($priceDollars) : 'Contact seller')); ?></span> &middot; <?php echo e(\App\Models\Listing::labelForCondition($condition)); ?></p>
    <p><?php echo e($description); ?></p>
    <p class="muted"><?php echo e($locationNeighbourhood); ?>, <?php echo e($locationCity); ?>, <?php echo e($locationState); ?> &middot; <?php echo e(count($photos)); ?> photo(s)</p>
    <p class="muted">By posting, you agree to ListIt Terms of Service and Safety Guidelines. Listings are always 100% free.</p>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <div style="margin-top:16px;display:flex;gap:8px;">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step > 1): ?>
      <button class="btn btn-outline" type="button" wire:click="previousStep">Back</button>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step < 4): ?>
      <button class="btn" type="button" wire:click="nextStep">Next: <?php echo e($step === 1 ? 'Details and Photos' : ($step === 2 ? 'Location and Price' : 'Review and Publish')); ?></button>
    <?php else: ?>
      <button class="btn btn-outline" type="button" wire:click="save('draft')">Save as Draft</button>
      <button class="btn" type="button" wire:click="save('publish')">Post My Free Listing Now</button>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
</div>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/livewire/post-wizard.blade.php ENDPATH**/ ?>