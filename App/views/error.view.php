<?php loadPartialView('header'); ?>
<?php loadPartialView('navbar'); ?>

<section>
  <div class="container mx-auto p-4 mt-4">
    <?php /** @var string $status */ ?>
    <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3"><?= e($status) ?></div>
    <p class="text-center text-2xl mb-4">
      <?php /** @var string $message */ ?>
      <?= e($message) ?>
    </p>
    <a href="/listings" class="text-center block">Go Back To Listings</a>
  </div>
</section>

<?php loadPartialView('footer'); ?>