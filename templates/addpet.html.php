<h1 class="mb-4">Add a New Pet</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form action="addpet.php" method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
    <div class="mb-3">
        <label for="pet_name" class="form-label">Pet Name *</label>
        <input type="text" id="pet_name" name="pet_name" class="form-control" required maxlength="100">
    </div>
    <div class="mb-3">
        <label for="species" class="form-label">Species (e.g., Dog, Cat) *</label>
        <input type="text" id="species" name="species" class="form-control" required maxlength="50">
    </div>
    <div class="mb-3">
        <label for="age" class="form-label">Age (Years) *</label>
        <input type="number" id="age" name="age" class="form-control" required min="0" max="30">
    </div>
    <div class="mb-3">
        <label for="shelter_id" class="form-label">Shelter / Owner *</label>
        <select id="shelter_id" name="shelter_id" class="form-select" required>
            <?php foreach ($shelters as $shelter): ?>
                <option value="<?= $shelter['id'] ?>">
                    <?= htmlspecialchars($shelter['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($shelter['location'], ENT_QUOTES, 'UTF-8') ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description *</label>
        <textarea id="description" name="description" rows="3" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Pet Photo (JPG, PNG, WEBP)</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div>
    <button type="submit" class="btn btn-primary">Add Pet</button>
    <a href="pets.php" class="btn btn-secondary">Cancel</a>
</form>