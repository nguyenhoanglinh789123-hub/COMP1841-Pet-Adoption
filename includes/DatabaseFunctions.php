<?php
function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function findAll($pdo, $table) {
    $result = query($pdo, 'SELECT * FROM `' . $table . '`');
    return $result->fetchAll(PDO::FETCH_ASSOC);
}

function findById($pdo, $table, $primaryKey, $value) {
    $sql = 'SELECT * FROM `' . $table . '` WHERE `' . $primaryKey . '` = :value';
    $parameters = ['value' => $value];
    $query = query($pdo, $sql, $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}

function insert($pdo, $table, $fields) {
    $query = 'INSERT INTO `' . $table . '` (';
    foreach ($fields as $key => $value) {
        $query .= '`' . $key . '`,';
    }
    $query = rtrim($query, ',');
    $query .= ') VALUES (';
    foreach ($fields as $key => $value) {
        $query .= ':' . $key . ',';
    }
    $query = rtrim($query, ',');
    $query .= ')';

    query($pdo, $query, $fields);
}

function update($pdo, $table, $primaryKey, $fields) {
    $query = 'UPDATE `' . $table . '` SET ';
    foreach ($fields as $key => $value) {
        $query .= '`' . $key . '` = :' . $key . ',';
    }
    $query = rtrim($query, ',');
    $query .= ' WHERE `' . $primaryKey . '` = :primaryKey';

    $fields['primaryKey'] = $fields[$primaryKey];
    query($pdo, $query, $fields);
}

function delete($pdo, $table, $primaryKey, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM `' . $table . '` WHERE `' . $primaryKey . '` = :id', $parameters);
}

function searchPets($pdo, $keyword = '', $shelter_id = '') {
    $sql = 'SELECT pets.id, pets.pet_name, pets.species, pets.age, pets.description, 
                   pets.image, pets.created_at, shelters.name AS shelter_name, shelters.location
            FROM pets
            INNER JOIN shelters ON pets.shelter_id = shelters.id
            WHERE 1=1';
    $parameters = [];

    if ($keyword !== '') {
        $sql .= ' AND (pets.pet_name LIKE :keyword OR pets.species LIKE :keyword OR pets.description LIKE :keyword)';
        $parameters[':keyword'] = '%' . $keyword . '%';
    }

    if ($shelter_id !== '') {
        $sql .= ' AND pets.shelter_id = :shelter_id';
        $parameters[':shelter_id'] = (int)$shelter_id;
    }

    $sql .= ' ORDER BY pets.id DESC';
    $pets = query($pdo, $sql, $parameters);
    return $pets->fetchAll(PDO::FETCH_ASSOC);
}

function findUserByUsername($pdo, $username) {
    $sql = 'SELECT * FROM users WHERE username = :username';
    $query = query($pdo, $sql, [':username' => $username]);
    return $query->fetch(PDO::FETCH_ASSOC);
}