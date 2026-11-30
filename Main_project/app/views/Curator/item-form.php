<?php
$pageTitle = $isEdit ? 'Edit Item' : 'Add Item';
$active = $isEdit ? 'items' : 'add';
require __DIR__ . '/partials/header.php';

$startTime = strtotime($item['AuctionStartTime']);
$endTime = strtotime($item['AuctionEndTime']);
$startValue = $startTime ? date('Y-m-d\TH:i', $startTime) : '';
$endValue = $endTime ? date('Y-m-d\TH:i', $endTime) : '';
$inputClass = 'w-full px-3 py-2 bg-white border border-sand rounded-md focus:outline-none focus:border-gold';
?>

<section class="max-w-3xl mx-auto bg-white border border-sand rounded-xl p-5 md:p-6">
    <h1 class="text-xl md:text-2xl font-bold mb-1"><?= $isEdit ? 'Edit Item' : 'Add New Item' ?></h1>
    <p class="text-gray-600 mb-4">
        <?= $isEdit ? 'Saving changes sends the item back to the admin for approval.' : 'New items stay hidden until the admin approves them.' ?>
    </p>

    <form method="post" enctype="multipart/form-data"
          action="<?= BASE_URL ?>index.php?url=<?= $formAction ?>"
          class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="flex flex-col gap-1">
            <label for="title" class="font-medium">Title</label>
            <input id="title" name="title" type="text" maxlength="30" value="<?= htmlspecialchars($item['Title']) ?>" class="<?= $inputClass ?>">
            <?php if (isset($errors['title'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['title']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1">
            <label for="category" class="font-medium">Category</label>
            <select id="category" name="category" class="<?= $inputClass ?>">
                <option value="">Choose a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category ?>" <?= $item['Category'] == $category ? 'selected' : '' ?>><?= $category ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['category']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1">
            <label for="price" class="font-medium">Initial Price ($)</label>
            <input id="price" name="price" type="number" min="1" step="1" value="<?= htmlspecialchars($item['InitialPrice']) ?>" class="<?= $inputClass ?>">
            <?php if (isset($errors['price'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['price']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1">
            <label for="tags" class="font-medium">Tags</label>
            <input id="tags" name="tags" type="text" placeholder="vintage, bronze, 19th-century" value="<?= htmlspecialchars($item['Tags']) ?>" class="<?= $inputClass ?>">
            <?php if (isset($errors['tags'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['tags']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1">
            <label for="start" class="font-medium">Auction Start Time</label>
            <input id="start" name="start" type="datetime-local" value="<?= $startValue ?>" class="<?= $inputClass ?>">
            <?php if (isset($errors['start'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['start']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1">
            <label for="end" class="font-medium">Auction End Time</label>
            <input id="end" name="end" type="datetime-local" value="<?= $endValue ?>" class="<?= $inputClass ?>">
            <?php if (isset($errors['end'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['end']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-1 md:col-span-2">
            <label for="description" class="font-medium">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="500" class="<?= $inputClass ?>"><?= htmlspecialchars($item['Description']) ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['description']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col gap-2 md:col-span-2">
            <label for="image" class="font-medium">Image</label>
            <?php if ($isEdit && !empty($item['Image'])): ?>
                <img src="<?= BASE_URL ?>uploads/items/<?= htmlspecialchars($item['Image']) ?>"
                     alt="Current image" class="w-full sm:w-64 h-40 object-cover rounded-lg">
                <p class="text-sm text-gray-600">Choose a new image only if you want to replace this one.</p>
            <?php endif; ?>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="<?= $inputClass ?>">
            <?php if (isset($errors['image'])): ?>
                <p class="text-sm text-red-700"><?= htmlspecialchars($errors['image']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 md:col-span-2">
            <button type="submit" class="flex-1 py-2 rounded-md bg-ink text-white hover:bg-black transition-colors">
                <?= $isEdit ? 'Save Changes' : 'Create Item' ?>
            </button>
            <a href="<?= BASE_URL ?>index.php?url=curator/myItems"
               class="flex-1 text-center py-2 rounded-md border border-ink hover:bg-sand transition-colors">
                Cancel
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
