<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($title ?? 'ListIt - Free Classifieds'); ?></title>
<meta name="description" content="<?php echo e($description ?? 'Buy, sell and find anything for free. Post 100% free ads in 30 seconds. Local classifieds in Chicago, IL.'); ?>">
<meta property="og:title" content="<?php echo e($title ?? 'ListIt - Free Classifieds'); ?>">
<meta property="og:description" content="<?php echo e($description ?? 'Buy, sell and find anything for free in Chicago, IL.'); ?>">
<meta property="og:type" content="website">
<link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body>
<header class="header">
  <div class="container header-inner">
    <a class="logo" href="<?php echo e(route('home')); ?>">List<span>It</span></a>
    <span class="muted location-pill">Chicago, IL</span>
    <form action="<?php echo e(route('browse.index')); ?>" method="get" class="header-search">
      <input class="input" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search items, cars, jobs, furniture, apartments...">
      <button class="btn" type="submit">Search</button>
    </form>
    <a href="<?php echo e(route('browse.index')); ?>">Categories</a>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
      <a href="<?php echo e(route('profile.index')); ?>"><?php echo e(auth()->user()->name); ?></a>
      <a href="<?php echo e(route('messages.index')); ?>">Messages <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($unread = app(\App\Services\ChatService::class)->unreadCount(auth()->user())) > 0): ?><span class="badge"><?php echo e($unread); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></a>
      <a href="<?php echo e(route('notifications.index')); ?>">Notifications <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($unreadN = auth()->user()->unreadNotifications()->count()) > 0): ?><span class="badge"><?php echo e($unreadN); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></a>
    <?php else: ?>
      <a href="<?php echo e(route('login')); ?>">Log in</a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <a class="btn" href="<?php echo e(route('post.create')); ?>">+ Post Free Ad</a>
  </div>
</header>
<main class="container" style="padding-top:24px;padding-bottom:32px;">
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
    <div class="card" style="padding:12px 16px;margin-bottom:16px;"><?php echo e(session('status')); ?></div>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <div class="card" style="padding:12px 16px;margin-bottom:16px;border-color:var(--color-danger);">
      <ul style="margin:0;"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></ul>
    </div>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  <?php echo e($slot ?? ''); ?>

  <?php echo $__env->yieldContent('content'); ?>
</main>
<nav class="bottom-nav">
  <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a>
  <a href="<?php echo e(route('browse.index')); ?>" class="<?php echo e(request()->routeIs('browse.*') ? 'active' : ''); ?>">Search</a>
  <a href="<?php echo e(route('post.create')); ?>" class="bottom-nav-post">+ Post</a>
  <a href="<?php echo e(route('messages.index')); ?>" class="<?php echo e(request()->routeIs('messages.*') ? 'active' : ''); ?>">Messages / Chat <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($unread = app(\App\Services\ChatService::class)->unreadCount(auth()->user())) > 0): ?><span class="badge"><?php echo e($unread); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></a>
  <a href="<?php echo e(route('profile.index')); ?>" class="<?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">Profile</a>
</nav>
<footer class="container muted" style="padding-bottom:24px;">
  ListIt - Free Classifieds &middot; <a href="<?php echo e(route('about')); ?>">About</a> &middot; <a href="<?php echo e(route('safety')); ?>">Safety Tips</a> &middot; <a href="<?php echo e(route('help')); ?>">Help</a> &middot; <a href="<?php echo e(route('terms')); ?>">Terms</a>
</footer>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH /home/hatch/workspace/classified-list-it/resources/views/layouts/app.blade.php ENDPATH**/ ?>