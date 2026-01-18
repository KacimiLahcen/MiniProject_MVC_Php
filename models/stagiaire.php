<?php

   

function database_connection() {

 $pdo = new PDO('mysql:dbname=mvc_project;host=localhost',username: 'root', password: '');

 return $pdo;
}

function liste_stagiaire() {
    $pdo = database_connection();

    $stagiaires/*sqlstate*/ = $pdo->/* prepare */query('SELECT * from stagiaire order by id desc')->fetchAll(PDO::/*FETCH_ASSOC*/FETCH_OBJ);
    return $stagiaires;
}

function create() {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $login = $_POST['login'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // or instead : u can use func "extract($_POST);"


    $pdo = database_connection();
    $sqlstate = $pdo->prepare("insert into stagiaire values(null,?,?,?,?,?)");
    // $sqlstate = $pdo->prepare("insert into stagiaire values(?,?,?,?,?)");
    $sqlstate->execute([$nom,$prenom,$age,$login,$password]);
    }

function view($id) {
    // $id = $_GET['id'];
    $pdo = database_connection();
    $sqlstate = $pdo->prepare("SELECT * FROM stagiaire WHERE id = ?");
    $sqlstate->execute([$id]);
    return $sqlstate->fetch( PDO::FETCH_OBJ);
}

function edit($id, $nom, $prenom, $age,$login,$password) {

    $pdo = database_connection();
    $sqlstate = $pdo->prepare("UPDATE stagiaire SET nom = ?, prenom = ?, age = ?, login = ?, password = ?  where id = ?");
    $sqlstate->execute([$nom,$prenom,$age,$login,$password, $id]);

}

function destroy($id) {
// $id = $_GET['id'];
$pdo = database_connection();
 $sqlstate = $pdo->prepare("delete from stagiaire where id=? ");
 return $sqlstate->execute([$id]);
    


}



?>