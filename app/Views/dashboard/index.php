<section>
    <h2>Dashboard</h2>
    <p>You are logged in.</p>
    <p><strong>Name:</strong> <?= htmlspecialchars((string) ($user['name'] ?? '')) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars((string) ($user['email'] ?? '')) ?></p>
</section>
