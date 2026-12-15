<?php 

require_once '/view_debut.php';
require_once '/../Utils/affiche_requete.php';

if (isset($result, $type)) {
    afficherListe($title, $result, $type);
}
?>

<p>
    <a href="index.php?controller=comparaison&action=default"> <button>Nouvelle comparaison</button> </a>
</p>

<?php require_once '/view_fin.php'; ?>
