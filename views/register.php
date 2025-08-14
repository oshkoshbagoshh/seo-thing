<h2 class="text-2xl font-semibold mb-4">Register</h2>
<?php if (!empty($error)): ?>
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>
<form method="post" action="?page=register">
    <?= csrf_field() ?>
    <label for="email" class="block mb-2 font-medium"> Email: </label>
    <input type="email" id="email" name="email" required class="w-full p-2 border rounded mb-4" />
    <label for="password" class="block mb-2 font-medium">Password:</label>
    <input type="password" id="password" name="password" required class="w-full p-2 border rounded mb-4" />
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
        Register
    </button>
</form>
<p class="mt-4"> Already have an account? <a href="?page=login" class="text-blue-600 hover:underline">
        Login here    </a> .</p>

