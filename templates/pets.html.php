<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Available Pets</h1>
    <?php if (isAdmin()): ?>
        <a href="addpet.php" class="btn btn-success">+ Add New Pet</a>
    <?php endif; ?>
</div>

<form action="pets.php" method="get" class="row g-2 mb-4 bg-white p-3 rounded shadow-sm">
    <div class="col-md-5">
        <label for="keyword" class="visually-hidden">Search pets</label>
        <input type="text" id="keyword" name="keyword" class="form-control" 
               placeholder="Search by name, species, or description..." 
               value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-md-4">
        <label for="shelter_id" class="visually-hidden">Filter by Shelter</label>
        <select id="shelter_id" name="shelter_id" class="form-select">
            <option value="">-- All Shelters --</option>
            <?php foreach ($shelters as $shelter): ?>
                <option value="<?= $shelter['id'] ?>" <?= ($shelter_id == $shelter['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($shelter['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Search</button>
        <a href="pets.php" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<?php if (empty($pets)): ?>
    <div class="alert alert-info">No pets found matching your criteria.</div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($pets as $pet): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="images/<?= htmlspecialchars($pet['image'], ENT_QUOTES, 'UTF-8') ?>"
                         class="card-img-top"
                         alt="Photo of <?= htmlspecialchars($pet['pet_name'], ENT_QUOTES, 'UTF-8') ?>"
                         style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h2 class="h5 card-title"><?= htmlspecialchars($pet['pet_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="text-muted mb-1">
                            <strong>Species:</strong> <?= htmlspecialchars($pet['species'], ENT_QUOTES, 'UTF-8') ?> |
                            <strong>Age:</strong> <?= (int)$pet['age'] ?> yr(s)
                        </p>
                        <p class="card-text"><?= htmlspecialchars($pet['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="small text-secondary mb-0">
                            <strong>Shelter:</strong> <?= htmlspecialchars($pet['shelter_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($pet['location'], ENT_QUOTES, 'UTF-8') ?>)
                        </p>
                    </div>
                    <?php if (isAdmin()): ?>
                        <div class="card-footer bg-white d-flex justify-content-between">
                            <a href="editpet.php?id=<?= $pet['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="deletepet.php" method="post" onsubmit="return confirm('Are you sure you want to delete this pet?');">
                                <input type="hidden" name="id" value="<?= $pet['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>