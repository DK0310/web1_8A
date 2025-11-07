<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

try {
    if (isset($_POST['joketext'])) {

        $sql = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':id', $_POST['jokeid']);
        $stmt->execute();

        header('Location: jokes.php');
    } else {
        //$sql = 'SELECT * FROM joke WHERE id = :id';
        //$stmt = $pdo->prepare($sql);
        //$stmt->bindValue(':id', $_GET['id']);
        //$stmt->execute();

        $joke = getJoke($pdo, $_GET['id']);
        $title = 'Edit joke';

        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'Error has occurred';
    $output = 'Error editing joke: ' . $e->getMessage();
}

include 'templates/layout.html.php';
