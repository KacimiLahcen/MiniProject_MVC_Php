    <?php
    
$title = "Liste des Stagiaires";


    ob_start();
    ?>

<a href="index.php?action=create"><button type="button" class="btn btn-primary">Create</button></a> <br><br>

    <thead>
        <tr>
    
        <th>id</th>
        <th>nom</th>
        <th>prenom</th>
        <th>age</th>
        <th>login</th>
        <th>actions</th>

        </tr>
    </thead>
    <tbody>

   <?php foreach($stagiaires as $stagiaire): ?>
    <br>
    <tr>
 
    <td><?php echo $stagiaire->id ?></td>
    <td><?php echo $stagiaire->nom ?></td>
    <td><?php echo $stagiaire->prenom ?></td>
    <td><?php echo $stagiaire->age ?></td>
    <td><?php echo $stagiaire->login ?></td>
    <td><a href="delete.php?id=<?php echo $stagiaire->id ?>"><button>DELETE</button></a> </td>
    <td><a href="edit.php?id=<?php echo $stagiaire->id ?>"><button>UPDATE</button></a> </td>
    </tr>

    
    <?php endforeach; ?>
    </tbody>

 <?php $content = ob_get_clean(); ?>

<?php include_once 'views/laout.php'; ?>
 