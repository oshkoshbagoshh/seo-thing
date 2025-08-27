<h2 class="text-2xl font-semibold mb-4">Run SEO Audit</h2>
<?php if (!empty($error)): ?>
<div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>
<form method="post" action="?page=audit">
    <?= csrf_field() ?>
    <label for="url" class="block mb-2 font-medium">Website URL:</label>
    <input type="url" id="url" name="url" placeholder="https://example.com" required class="w-full p-2 border border-gray-300 rounded mb-4" />
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
        Analyze
    </button>
</form>
