<h2 class="text-3xl font-bold mb-4">Welcome to Pentecost AI SEO Service</h2>
<p class="mb-6"> Use our tool to analyze your website's SEO health quickly and easily.</p>
<?php if (!isLoggedIn()): ?>
<a href="?page=register" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 mr-4">
    Register
</a>
<a href="?page=login" class="bg-gray-600 text-white px-6 py-3 rounded hover:bg-gray-700">
    Login
</a>
<?php else: ?>
<a href="?page=audit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
    Run an SEO Audit
</a>
<?php endif; ?>
