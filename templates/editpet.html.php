<h1 class="mb-4">Edit Pet Details</h1>

<form action="editpet.php" method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
    <input type="hidden" name="id" value="<?= $pet['id'] ?>">

    <div class="mb-3">
        <label for="pet_name" class="form-label">Pet Name *</label>
        <input type="text" id="pet_name" name="pet_name" class="form-control" value="<?= htmlspecialchars($pet['pet_name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="mb-3">
        <label for="species" class="form-label">Species *</label>
        <input type="text" id="species" name="species" class="form-control" value="<?= htmlspecialchars($pet['species'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="mb-3">
        <label for="age" class="form-label">Age (Years) *</label>
        <input type="number" id="age" name="age" class="form-control" value="<?= (int)$pet['age'] ?>" required min="0" max="30">
    </div>
    <div class="mb-3">
        <label for="shelter_id" class="form-label">Shelter / Owner *</label>
        <select id="shelter_id" name="shelter_id" class="form-select" required>
            <?php foreach ($shelters as $shelter): ?>
                <option value="<?= $shelter['id'] ?>" <?= ($shelter['id'] == $pet['shelter_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($shelter['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description *</label>
        <textarea id="description" name="description" rows="3" class="form-control" required><?= htmlspecialchars($pet['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Change Photo (leave blank to keep current)</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div>
    <button type="submit" class="btn btn-primary">Save Changes</button>
    <a href="pets.php" class="btn btn-secondary">Cancel</a>
</form>