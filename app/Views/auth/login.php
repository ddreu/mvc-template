<section>
    <h2>Sign in</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(url('/login')) ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= htmlspecialchars((string) ($old_email ?? '')) ?>" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Login</button>
    </form>
</section>
