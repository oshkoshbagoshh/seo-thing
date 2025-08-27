<h2 class="text-2xl font-semibold mb-4">SEO Audit Result for <span class="font-mono">
        <?=htmlspecialchars($url) ?>
    </span>
</h2>
<div class="bg-white p-6 rounded shadow-md whitespace-pre-line font-mono text-gray-800 mb-6">
    <?= nl2br(htmlspecialchars($result['report'])) ?>
</div>
<a href="?page=audit" class="text-blue-600 hover:underline">Run Another audit</a>
<a href="?page=dashboard" class="ml-4 text-blue-600 hover:underline">Back to Dashboard</a>