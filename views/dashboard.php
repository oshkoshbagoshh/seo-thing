<h2 class="text-2xl font-semibold mb-6"> Your Websites & SEO Audits</h2>

<a href="?=page=audit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 mb-6 inline-block">
    Run New SEO Audit
</a>

<?php if (empty($websites)): ?>
    <p>You have not submitted any websites yet.</p>
<?php else: ?>
    <?php foreach ($websites as $website): ?>
        <div class="mb-8 p-4 bg-white rounded shadow">
            <h3 class="text-lg font-semibold"><?= htmlspecialchars($website['url']) ?></h3>
            <p class="text-sm text-gray-500 mb-2">Submitted on <?= $website['created_at'] ?></p>
            <?php if (empty($website['audits'])): ?>
                <p>No audits yet.</p>
            <?php else: ?>
                <table class="w-full border border-gray-300 text-left text-sm">
                    <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-2 py-1">Audit Date</th>
                        <th class="border px-2 py-1">Score</th>
                        <th class="border px-2 py-1">Report</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($website['audits'] as $audit) : ?>
                        <tr>
                            <td class="border px-2 py-1"><?= $audit['created_at'] ?></td>
                            <td class="border px-2 py-1"><?= $audit['score'] ?>/100</td>
                            <td class="border px-2 py-1 whitespace-pre-line font-mono"><?= htmlspecialchars($audit['report']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<a href="?page=logout" class="text-red-600 hover:underline">Logout</a>
