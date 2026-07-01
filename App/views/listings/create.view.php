<?php loadPartialView('header'); ?>
<?php loadPartialView('navbar'); ?>
<?php loadPartialView('top-banner'); ?>

<section class="flex justify-center items-center mt-20">
  <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
    <h2 class="text-4xl text-center font-bold mb-4">Create Job Listing</h2>
    <?php loadPartialView('errors', ['errors' => $errors ?? []]) ?>
    <form method="POST" action="/listings" enctype="multipart/form-data">
      <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
        Job Info
      </h2>
      <?php if (isset($errors)): ?>
        <?php foreach ($errors as $error): ?>
          <div class="message bg-red-100 my-3"><?= $error ?></div>
        <?php endforeach; ?>
      <?php endif; ?>
      <?php /** @var object $listing */ ?>
      <div class="mb-4">
        <input
          type="text"
          name="title"
          value="<?= e($listing['title']) ?? '' ?>"
          placeholder="Job Title"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <textarea
          name="description"
          placeholder="Job Description"
          class="w-full px-4 py-2 border rounded focus:outline-none"><?= e($listing['description']) ?? '' ?></textarea>
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="salary"
          value="<?= e($listing['salary']) ?? '' ?>"
          placeholder="Annual Salary"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="requirements"
          value="<?= e($listing['requirements']) ?? '' ?>"
          placeholder="Requirements"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="benefits"
          value="<?= e($listing['benefits']) ?? '' ?>"
          placeholder="Benefits"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="tags"
          value="<?= e($listing['tags']) ?? '' ?>"
          placeholder="Tags"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
        Company Info & Location
      </h2>
      <div class="mb-4">
        <input
          type="text"
          name="company"
          value="<?= e($listing['company']) ?? '' ?>"
          placeholder="Company Name"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="address"
          value="<?= e($listing['address']) ?? '' ?>"
          placeholder="Address"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="city"
          value="<?= e($listing['city']) ?? '' ?>"
          placeholder="City"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="state"
          value="<?= e($listing['state']) ?? '' ?>"
          placeholder="State"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="text"
          name="phone"
          value="<?= e($listing['phone']) ?? '' ?>"
          placeholder="Phone"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <div class="mb-4">
        <input
          type="email"
          name="email"
          value="<?= e($listing['email']) ?? '' ?>"
          placeholder="Email Address For Applications"
          class="w-full px-4 py-2 border rounded focus:outline-none" />
      </div>
      <button
        class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none">
        Save
      </button>
      <a
        href="/"
        class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">
        Cancel
      </a>
    </form>
  </div>
</section>

<?php loadPartialView('bottom-banner') ?>
<?php loadPartialView('footer'); ?>