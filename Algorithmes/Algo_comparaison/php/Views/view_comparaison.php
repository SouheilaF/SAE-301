<?php
// Affiche la page de comparaison de deux éléments et permet de les sélectionner.

require_once __DIR__ . '/view_debut.php';

?>

<h2>Comparer deux éléments</h2>

<?php if (!empty($error_message)): ?>

    <p class="error">
        <?= htmlspecialchars($error_message, ENT_QUOTES,'UTF-8') ?>
    </p>

<?php endif; ?>

<p>
    Type de comparaison :
    <select name="type" id="type">
        <option value="" selected disabled> Choisir... </option>
        <option value="Oeuvre">Film</option>
        <option value="Personne">Personne</option>
    </select>
</p> 

<p>
    Premiere recherche : <input type="text" name="mot" id="element1" required>
    <button id="bouton1">chercher</button>
</p>

<div id="resultats1"></div>

<p>
    Deuxième recherche : <input type="text" name="mot" id="element2" required>
    <button id="bouton2">chercher</button>
</p>

<div id="resultats2"></div>

<form method="GET" action="index.php">

    <input type="hidden" name="controller" value="comparaison">
    <input type="hidden" name="action" value="comparer">

    <input id="recup" type="hidden" name="type" value="">

    <p>
        Premier élément choisi : <input type="text" name="element1" id="elem1" disabled>
    </p>

    <p>
        Deuxième élément choisi : <input type="text" name="element2" id="elem2" disabled>
    </p>

    <input id="recup1" type="hidden" name="id1" value="">
    <input id="recup2" type="hidden" name="id2" value="">

    <button type="submit"> Comparer </button>

</form>

<script>
    let bouton1 = document.getElementById('bouton1');
    let bouton2 = document.getElementById('bouton2');

    let input1 = document.getElementById('element1');
    let input2 = document.getElementById('element2');

    let elem1 = document.getElementById('elem1');
    let elem2 = document.getElementById('elem2');

    let recup1 = document.getElementById('recup1');
    let recup2 = document.getElementById('recup2');

    let typeS = document.getElementById('type');
    let recup = document.getElementById('recup');

    // Met à jour le type de comparaison envoyé par le formulaire.
    typeS.addEventListener('change', function(){
        recup.value = typeS.value;
    });

    bouton1.addEventListener('click', function(){
        let type = document.getElementById('type').value;
        let saisie1 = input1.value;
        // Récupère les résultats de la recherche sans recharger la page.
        fetch("index.php?controller=recherche&action=rechercher&type=" + type + "&mot=" + saisie1)
            .then(response => response.text())
            .then(resultat => {
                document.getElementById('resultats1').innerHTML = resultat;

                let lignes = document.querySelectorAll('#resultats1 tr');

                // Commence à la deuxième ligne pour ignorer l'en-tête du tableau.
                for (let i = 1; i < lignes.length; i++) {
                    lignes[i].addEventListener('mouseover', function(event){
                        event.currentTarget.style.backgroundColor = 'grey';
                    });

                    lignes[i].addEventListener('mouseout', function(event){
                        event.currentTarget.style.backgroundColor = null;
                    });

                    // Récupère l'identifiant et le nom de l'élément sélectionné.
                    lignes[i].addEventListener('click', function(event){
                        recup1.value = lignes[i].children[0].textContent;
                        elem1.value = lignes[i].children[1].textContent;
                    });
                }

            });
    });

    bouton2.addEventListener('click', function(){
        let type = document.getElementById('type').value;
        let saisie2 = input2.value;
        fetch("index.php?controller=recherche&action=rechercher&type=" + type + "&mot=" + saisie2)
            .then(response => response.text())
            .then(resultat => {
                document.getElementById('resultats2').innerHTML = resultat;

                let lignes = document.querySelectorAll('#resultats2 tr');

                for (let i = 1; i < lignes.length; i++) {
                    lignes[i].addEventListener('mouseover', function (event) {
                        event.currentTarget.style.backgroundColor = 'grey';
                    });

                    lignes[i].addEventListener('mouseout', function (event) {
                        event.currentTarget.style.backgroundColor = null;
                    });

                    lignes[i].addEventListener('click', function(event){
                        recup2.value = lignes[i].children[0].textContent;
                        elem2.value = lignes[i].children[1].textContent;
                    });
                }
            });
    });

    let lignes = document.querySelectorAll('tr');

    for (let i = 1; i < lignes.length; i++) {
        lignes[i].addEventListener('mouseover', function (event) {
            event.target.style.backgroundColor = 'grey';
        });
    }

</script>

<?php require_once __DIR__ . '/view_fin.php'; ?>