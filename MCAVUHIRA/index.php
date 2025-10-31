<?php
$page = $_GET['page'] ?? 'accueil';
include 'includes/header.php';   // En-tête + menu
include "pages/$page.php";       // Contenu dynamique

?>
<footer><?php include 'includes/footer.php';   // Pied de page?></footer>