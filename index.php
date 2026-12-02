<?php
$niveau = "";
include($niveau . 'inc/config.inc.php');

$strRequete = 'SELECT id_liste, nom_liste, id_couleur, id_utilisateur 
                FROM t_liste';

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$arrListe = array();
$ligne = $pdosResultat->fetch();

for ($intCpt = 0; $intCpt < $pdosResultat->rowCount(); $intCpt ++) {
    $arrListe[$intCpt]['nom_liste'] = $ligne['nom_liste'];
    $arrListe[$intCpt]['id_couleur'] = $ligne['id_couleur'];
    $arrListe[$intCpt]['id_utilisateur'] = $ligne['id_utilisateur'];
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestions des listes</title>
    <link rel="stylesheet" href="<?php echo $niveau ?>style.css">

</head>

<body>
    <header>

    </header>

    <h1>Listes</h1>
    <main>
        <div class="liste">
            <ul>
                <li></li>
            </ul>
        </div>

        <dialog id="confirmDialog" class="modal-confirm" aria-labelledby="dialogTitle" aria-describedby="dialogDesc">
            <div class="modal-content">
                <div class="modal-header">
                    <span aria-hidden="true" style="font-size: 1.5rem;">⚠️</span>
                    <h2 id="dialogTitle">Confirmer la suppression</h2>
                </div>

                <p id="dialogDesc" class="modal-body">
                    Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.
                </p>

                <div class="modal-footer">
                    <button type="button" id="cancelBtn" class="btn">Annuler</button>
                    <button type="button" id="confirmBtn" class="btn btn-danger">Supprimer définitivement</button>
                </div>
            </div>
        </dialog>
    </main>

    <footer>

    </footer>
</body>

</html>