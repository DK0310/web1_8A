<?php 
if(isset($_POST['joketext'])){
    try{
        include 'includes/DatabaseConnection.php';
        include 'includes/DatabaseFunctions.php';

        insertJoke($pdo, $_POST['joketext'], $_POST['authorid'], $_POST['categoryid']);
        header('location: jokes.php');
    }catch (PDOException $e){
        $title = 'An error has occured';
        $output = 'Database error: ' . $e->getMessage();
    }
}else{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';
    $title = 'Add a new joke';
    $authors = allAuthor($pdo);
    $categories = allCategory($pdo);
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';
?>