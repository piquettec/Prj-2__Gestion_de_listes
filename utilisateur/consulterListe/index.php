<?php
$niveau = "../../";
include($niveau . 'inc/config.inc.php');

$liste_id = $_GET['id_liste'];

if (isset($_GET['btn_suppression'])) {
    $idItem = $_GET['id_item'];

    $strRequete = 'DELETE FROM t_item
                    WHERE id_item=' . $idItem . '
                    AND id_liste=' . $liste_id;

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->execute();

    $pdosResultat->closeCursor();
}

if (isset($_GET['btn_complete'])) {
    $idItem = $_GET['id_item'];
    $intEtat = $_GET['est_complete'];

    if ($intEtat == 0) {
        $intEtat = 1;
    } else {
        $intEtat = 0;
    }

    $strRequete = 'UPDATE t_item
                    SET est_complete=' . $intEtat . '
                    WHERE id_item=' . $idItem . '
                    AND id_liste=' . $liste_id;

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->execute();

    $pdosResultat->closeCursor();
}

$strRequete = 'SELECT id_item, item, echeance, est_complete, id_liste
                FROM t_item
                WHERE id_liste=' . $liste_id . '
                ORDER BY id_liste DESC';

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$arrItem = array();
$ligne = $pdosResultat->fetch();

for ($intCpt = 0; $intCpt < $pdosResultat->rowCount(); $intCpt++) {
    $arrItem[$intCpt]['id_item'] = $ligne['id_item'];
    $arrItem[$intCpt]['item'] = $ligne['item'];
    $arrItem[$intCpt]['echeance'] = $ligne['echeance'];
    $arrItem[$intCpt]['est_complete'] = $ligne['est_complete'];
    $arrItem[$intCpt]['id_liste'] = $ligne['id_liste'];

    $ligne = $pdosResultat->fetch();
}
$pdosResultat->closeCursor();


$strRequete = 'SELECT t_couleur.id_couleur, t_liste.id_couleur, id_liste, nom_liste, hexadecimale
                FROM t_couleur
                INNER JOIN t_liste
                ON t_couleur.id_couleur = t_liste.id_couleur
                WHERE id_liste=' . $liste_id;

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$arrNomListe = array();
$arrCouleurListe = array();
$ligne = $pdosResultat->fetch();

for ($intCpt = 0; $intCpt < $pdosResultat->rowCount(); $intCpt++) {
    $arrNomListe[$intCpt]['nom_liste'] = $ligne['nom_liste'];
    $arrNomListe[$intCpt]['id_liste'] = $ligne['id_liste'];
    $arrCouleurListe[$intCpt]['hexadecimale'] = $ligne['hexadecimale'];

    $ligne = $pdosResultat->fetch();
}
$pdosResultat->closeCursor();

$strRequete = 'SELECT t_liste.id_liste, COUNT(id_item) AS nombre_item
                FROM t_item
                INNER JOIN t_liste
                ON t_item.id_liste = t_liste.id_liste
                GROUP BY t_liste.id_liste
                ORDER BY t_liste.id_liste ASC';

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$arrNbrItem = array();
$ligne = $pdosResultat->fetch();

for ($intCpt = 0; $intCpt < $pdosResultat->rowCount(); $intCpt++) {
    $arrNbrItem[$ligne['id_liste']] = $ligne['nombre_item'];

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

    </header>

    <main id="main">
        <h1>ListEclaire</h1>
        <a class="carte__bouton" href="<?php echo $niveau ?>utilisateur/index.php">
            Retour
        </a>
        <h2>Infos de liste</h2>
        <?php
        for ($intCpt = 0; $intCpt < count($arrNomListe); $intCpt++) {
            echo $arrNomListe[$intCpt]['nom_liste'] . ' ' . $arrCouleurListe[$intCpt]['hexadecimale'];
        } ?>
        <h2>Items de la liste</h2>

        <?php for ($intCpt = 0; $intCpt < count($arrNomListe); $intCpt++) { ?>
            <p class="nbr__item">
                <?php
                $intNbrItem = $arrNbrItem[$arrNomListe[$intCpt]['id_liste']];

                echo $intNbrItem;
                if ($intNbrItem > 1) { ?>
                    items
                <?php } else { ?>
                    item
                <?php } ?>
            </p>
        <?php } ?>

        <a class="item__bouton--ajouter item__bouton" href="<?php echo $niveau ?>utilisateur/maj/index.php?id_item=<?php echo $arrItem[$intCpt]["id_item"]; ?>&id_liste=<?php echo $liste_id; ?>">
            Ajouter un item
        </a>
        <?php
        for ($intCpt = 0; $intCpt < count($arrItem); $intCpt++) { ?>
            <ul>
                <li>
                    <?php echo $arrItem[$intCpt]['id_item'] ?>
                </li>
                <li>
                    <?php echo $arrItem[$intCpt]['item']; ?>
                </li>
                <?php if ($arrItem[$intCpt]['echeance'] != null) { ?>
                    <li>
                        <?php echo $arrItem[$intCpt]['echeance']; ?>
                    </li>
                <?php } ?>
                <li>
                    <?php echo $arrItem[$intCpt]['est_complete']; ?>
                </li>

            </ul>
            <div class="carte__bouton">
                <form action="index.php" method="get">
                    <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">
                    <input type="hidden" name="id_item" value="<?php echo $arrItem[$intCpt]['id_item']; ?>">
                    <input type="hidden" name="est_complete" value="<?php echo $arrItem[$intCpt]['est_complete']; ?>">
                    <?php if ($arrItem[$intCpt]['est_complete'] == 1) { ?>
                        <input class="item__bouton--completer item__bouton" type="submit" name="btn_complete" value="À compléter">
                    <?php } else { ?>
                        <input class="item__bouton--completer item__bouton" type="submit" name="btn_complete" value="Complété">
                    <?php } ?>
                </form>

                <a class="item__bouton--modifier item__bouton" href="<?php echo $niveau ?>utilisateur/maj/index.php?id_item=<?php echo $arrItem[$intCpt]["id_item"]; ?>&id_liste=<?php echo $liste_id; ?>">
                    Éditer l'item
                </a>

                <form action="index.php" method="get">
                    <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">
                    <input type="hidden" name="id_item" value="<?php echo $arrItem[$intCpt]['id_item']; ?>">
                    <input class="item__bouton--supprimer item__bouton" type="submit" name="btn_suppression" value="Supprimer l'item">
                </form>
            </div>
        <?php } ?>
    </main>

    <footer>

    </footer>
</body>

</html>