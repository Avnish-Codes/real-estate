</main>
<footer class="footer mt-5 pt-5 pb-4"><div class="container"><div class="row g-4">
<div class="col-lg-5"><h4><?=e(setting('company_name',APP_NAME))?></h4><p class="text-secondary"><?=e(setting('footer_text','Helping people find better places to live, work and invest.'))?></p></div>
<div class="col"><h6>Explore</h6><a href="<?=url('properties.php')?>">Properties</a><a href="<?=url('about.php')?>">About Us</a><a href="<?=url('services.php')?>">Services</a></div>
<div class="col"><h6>Contact</h6><p><?=e(setting('phone','+91 98765 43210'))?></p><p><?=e(setting('email','hello@example.com'))?></p></div>
</div><hr><small>© <?=date('Y')?> <?=e(setting('company_name',APP_NAME))?>. All rights reserved.</small></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="<?=url('assets/js/app.js')?>"></script>
</body></html>
