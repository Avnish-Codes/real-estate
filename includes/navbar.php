<nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom">
<div class="container"><a class="navbar-brand fw-bold text-primary" href="<?=url('index.php')?>"><i class="bi bi-buildings"></i> <?=e(setting('company_name',APP_NAME))?></a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div id="nav" class="collapse navbar-collapse"><ul class="navbar-nav ms-auto align-items-lg-center">
<li class="nav-item"><a class="nav-link" href="<?=url('index.php')?>">Home</a></li>
<li><a class="nav-link" href="<?=url('properties.php?listing_type=sale')?>">Buy</a></li>
<li><a class="nav-link" href="<?=url('properties.php?listing_type=rent')?>">Rent</a></li>
<li><a class="nav-link" href="<?=url('properties.php')?>">Properties</a></li>
<li><a class="nav-link" href="<?=url('about.php')?>">About</a></li><li><a class="nav-link" href="<?=url('services.php')?>">Services</a></li><li><a class="nav-link" href="<?=url('contact.php')?>">Contact</a></li>
<?php if(user()): ?><li><a class="btn btn-dark ms-lg-2" href="<?=url('dashboard.php')?>">Dashboard</a></li><?php else: ?><li><a class="btn btn-primary ms-lg-2" href="<?=url('login.php')?>">Login</a></li><?php endif; ?>
</ul></div></div></nav>
