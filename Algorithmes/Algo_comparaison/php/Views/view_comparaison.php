<?php 

require_once __DIR__ . '/view_debut.php';

?>

<h2>Comparer deux éléments</h2>


<?php if (!empty($error_message)): ?>

    <p class="error">
        <?= htmlspecialchars($error_message, ENT_QUOTES,'UTF-8') ?>
    </p>

<?php endif; ?>


<form method="GET" action="index.php">

    <input type="hidden" name="controller" value="comparaison">
    <input type="hidden" name="action" value="comparer">

    <label for="type">
        Type de comparaison :
    </label>

    <select name="type" id="type">
        <option value="film">Film</option>
        <option value="personne">Personne</option>
    </select>

    <p>
        <label for="element1">
            Premier élément :
        </label>

        <input type="text" name="element1" id="element1" required>
        <button id="bouton1" formaction="index.php?controller=recherche&action=rechercher">chercher</button>
    </p>

    <p>
        <label for="element2">
            Deuxième élément :
        </label>

        <input type="text" name="element2" id="element2" required>
        <button id="bouton2" formaction="index.php?controller=recherche&action=rechercher">chercher</button>
    </p>

    <button type="submit"> Comparer </button>

</form>

<script>
    let bouton1 = document.getElementById('bouton1');
    let bouton2 = document.getElementById('bouton2');
    
    let input1 = document.getElementById('element1');
    let input2 = document.getElementById('element2');
    

    bouton1.addEventListener('click', function(){
        let saisie1 = input1.value;
        
    })

    bouton2.addEventListener('click', function(){
        let saisie2 = input2.value;
    })

</script>

<?php require_once __DIR__ . '/view_fin.php'; ?>
