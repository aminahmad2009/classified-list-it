<?php $__env->startSection('content'); ?>
<h1>Admin</h1>
<p>Listings: <?php echo e($listingsCount); ?> (<?php echo e($liveCount); ?> live) &middot; Users: <?php echo e($usersCount); ?> &middot; Open reports: <?php echo e($reportsOpen); ?></p>
<h2>Categories</h2>
<table class="spec-table">
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr><th><?php echo e($category->name); ?></th><td><?php echo e($category->listings_count); ?> listings</td><td><?php echo e($category->parent_id ? 'Subcategory' : 'Top level'); ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</table>
<h2>Featured Listings</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($listing->title); ?> - <?php echo e($listing->priceLabel()); ?> - <form action="<?php echo e(route('admin.listings.featured', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Remove Featured</button></form></p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No featured listings.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>All Listings</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($listing->title); ?> - <?php echo e($listing->status); ?> - <?php echo e($listing->user->name); ?> - <?php echo e($listing->category->name); ?>

    <form action="<?php echo e(route('admin.listings.flag', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Flag</button></form>
    <form action="<?php echo e(route('admin.listings.approve', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Approve</button></form>
    <form action="<?php echo e(route('admin.listings.featured', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Toggle Featured</button></form>
  </p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No listings.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php echo e($listings->links()); ?>

<h2>Users</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adminUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($adminUser->name); ?> - <?php echo e($adminUser->email); ?> - <?php echo e($adminUser->sellerTypeLabel()); ?> <?php echo e($adminUser->isVerified() ? '- Verified' : ''); ?> <?php echo e($adminUser->is_admin ? '- Admin' : ''); ?> <?php echo e($adminUser->isSuspended() ? '- Suspended' : ''); ?>

    <form action="<?php echo e(route('admin.users.warn', $adminUser)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><input type="hidden" name="reason" value="Warning from admin."><button class="btn btn-outline" type="submit">Warn</button></form>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adminUser->isSuspended()): ?>
      <form action="<?php echo e(route('admin.users.unsuspend', $adminUser)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Unsuspend</button></form>
    <?php else: ?>
      <form action="<?php echo e(route('admin.users.suspend', $adminUser)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><input type="hidden" name="reason" value="Suspended by admin."><button class="btn btn-outline" type="submit">Suspend</button></form>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No users.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Flagged Listings</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $flagged; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($listing->title); ?> - <form action="<?php echo e(route('admin.listings.approve', $listing)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn" type="submit">Approve</button></form></p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No flagged listings.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Open Reports</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($report->reason); ?> - <?php echo e($report->listing?->title ?? $report->reportedUser?->name ?? 'No listing'); ?> - by <?php echo e($report->reporter->name); ?>

    <form action="<?php echo e(route('admin.reports.resolve', $report)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?>
      <select name="outcome">
        <option value="no_action">No action</option>
        <option value="listing_flagged">Flag listing</option>
        <option value="listing_removed">Remove listing</option>
        <option value="user_warned">Warn user</option>
        <option value="user_suspended">Suspend user</option>
      </select>
      <button class="btn" type="submit">Resolve</button>
    </form>
  </p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No open reports.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Flagged Messages (scam check)</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $flaggedMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flaggedMessage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($flaggedMessage->body); ?> - <?php echo e($flaggedMessage->sender->name); ?> - <?php echo e($flaggedMessage->chat->listing->title); ?></p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No flagged messages.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Verification Requests</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $verificationRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verificationRequest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($verificationRequest->user->name); ?> - <?php echo e($verificationRequest->notes ?? 'No notes'); ?>

    <form action="<?php echo e(route('admin.verification.approve', $verificationRequest)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn" type="submit">Approve</button></form>
    <form action="<?php echo e(route('admin.verification.reject', $verificationRequest)); ?>" method="post" style="display:inline;"><?php echo csrf_field(); ?><button class="btn btn-outline" type="submit">Reject</button></form>
  </p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No pending verification requests.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<h2>Audit Log</h2>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <p><?php echo e($log->created_at->diffForHumans()); ?> - <?php echo e($log->admin->name); ?> - <?php echo e($log->action); ?> - <?php echo e($log->target_type); ?> #<?php echo e($log->target_id); ?> - <?php echo e($log->details); ?></p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <p>No admin actions logged yet.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/admin/index.blade.php ENDPATH**/ ?>