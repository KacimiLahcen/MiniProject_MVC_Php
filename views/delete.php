<?php  
$title = "remove Stagiaire";

ob_start();
?>
<p>r u sure to remove stagiaire ?</p>
<a href="destroy.php?id=<?php echo $id ?>"> <button>SURE</button></a>
<a href="index.php"> <button>CANCEL</button></a>





<?php
$content = ob_get_clean();




include_once 'views/laout.php';
?>
 