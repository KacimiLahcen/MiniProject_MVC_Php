<?php

 
require_once 'controllers/stagiaireController.php';
// indexAction();

// Creation d'un routeur :

if(isset($_GET['action'])) {
    $action = $_GET['action'];

    switch($action) {
        case 'create' :
              createAction();
            break;

        case 'liste' :
            indexAction();
            break;

    }


}