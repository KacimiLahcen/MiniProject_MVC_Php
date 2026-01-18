<?php
require_once 'models/stagiaire.php';

function indexAction() {

$stagiaires = liste_stagiaire();

require_once 'views/ListeStagiaire.php';

}
function createAction() {
    
require_once 'views/create.php';
}

function storeAction() {
    // var_dump($_POST);
    create();
    header( 'Location: index.php');
}

function editAction() {
    $id = $_GET['id'];
    $stagiaire = view($id);
    require_once 'views/edit.php';


}   

function updateAction() {
    extract($_POST);
    // var_dump($_POST);
    edit($id, $nom, $prenom, $age,$login,$password);
      header( 'Location: index.php'); 

}

function deleteAction() {
$id = $_GET['id'];
require_once 'views/delete.php';
}

function destroyAction() {

$id = $_GET['id'];
destroy($id);
    header( 'Location: index.php'); 


}





?>