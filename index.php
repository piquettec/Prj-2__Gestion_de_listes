<?php
$niveau = "";
include($niveau . 'inc/config.inc.php');

$strRequete = 'SELECT id_liste, id_utilisateur, nom_liste, t_liste.id_couleur, nom_couleur_fr, hexadecimale, rgb
                FROM t_liste
                INNER JOIN t_couleur
                ON t_liste.id_couleur = t_couleur.id_couleur';

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$arrListe = array();
$ligne = $pdosResultat->fetch();

for ($intCpt = 0; $intCpt < $pdosResultat->rowCount(); $intCpt++) {
    $arrListe[$intCpt]['nom_liste'] = $ligne['nom_liste'];
    $arrListe[$intCpt]['id_couleur'] = $ligne['id_couleur'];
    $arrListe[$intCpt]['nom_couleur_fr'] = $ligne['nom_couleur_fr'];
    $arrListe[$intCpt]['hexadecimale'] = $ligne['hexadecimale'];
    $arrListe[$intCpt]['rgb'] = $ligne['rgb'];

    $ligne = $pdosResultat->fetch();
}

$pdosResultat->closeCursor();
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
        <h1>Accueil gestionnaire des listes</h1>
    </header>

    <h1>Listes</h1>
    <main>
        <div class="liste">
            <ul>
                <?php
                for ($intCpt = 0; $intCpt < count($arrListe); $intCpt++) { ?>
                    <li>
                        <a href="utilisateur/Liste/index.php?id_liste=<?php $arrListe[$intCpt]["nom_liste"]; ?>">
                            <?php echo $arrListe[$intCpt]["nom_liste"] ?>
                        </a>
                        <br>
                        <?php echo $arrListe[$intCpt]["hexadecimale"] ?>

                        <div class="cercle" style="background-color: #<?php echo $arrListe[$intCpt]['hexadecimale'] ?>"></div>
                    </li><br>
                <?php } ?>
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