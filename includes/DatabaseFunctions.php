<?php
function totalJokes($pdo){
    $query = query($pdo, 'SELECT COUNT(*) FROM joke');
    $row = $query->fetch();
    return $row[0];
}

function getJoke($pdo, $id){
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM joke WHERE id = :id', $parameters);
    return $query->fetch();
}

function query($pdo, $sqp, $parameters = []){
    $query = $pdo->prepare($sqp);
    $query->execute($parameters);
    return $query;
}

function updateJoke($pdo, $id, $joketext){
    $query = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
    $parameters = [
        ':joketext' => $joketext,
        ':id' => $id
    ];
    query($pdo, $query, $parameters);
}

function deleteJoke($pdo, $id){
    $parameters = [
        ':id' => $id
    ];
    $query($pdo, 'DELETE FROM joke WHERE id = :id', $parameters);
}

function insertJoke($pdo, $joketext, $authorid, $categoryid){
    $query = 'INSERT INTO joke (joketext, authorid, categoryid) VALUES (:joketext, :authorid, :categoryid)';
    $parameters = [
        ':joketext' => $joketext,
        ':authorid' => $authorid,
        ':categoryid' => $categoryid
    ];
    query($pdo, $query, $parameters);
}

function allAuthor($pdo){
    $query = query($pdo, 'SELECT * FROM author');
    return $query->fetchAll();
}

function allCategory($pdo){
    $query = query($pdo, 'SELECT * FROM category');
    return $query->fetchAll();
}

function allJokes($pdo){
    $query = query($pdo, 'SELECT joke.id, joketext, `name`, categoryName, email FROM joke 
    INNER JOIN author ON authorid = author.id 
    INNER JOIN category ON categoryid = category.id');
    return $query->fetchAll();
}
?>