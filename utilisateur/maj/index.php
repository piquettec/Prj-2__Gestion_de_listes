<?php
$niveau = "../../";
include($niveau . 'inc/config.inc.php');

if (isset($_POST['id_item'], $_POST['id_liste'])) {
    $idItem = $_POST['id_item'];
    $liste_id = $_POST['id_liste'];
} else {
    $idItem = $_GET['id_item'];
    $liste_id = $_GET['id_liste'];
}

$strMessage = "";
$strMessageDate = "";


if (isset($_POST['btn_enregistrer'])) {
    $strNom = $_POST['nom'];
    $intJour = $_POST['jour'];
    $intMois = $_POST['mois'];
    $intAnnee = $_POST['annee'];
    $strEcheance = "NULL";
    $strRegex = '/^[a-zA-Zà-ÿ0-9 \'\-#]{1,55}$/u';

    if ($strNom == "") {
        $strMessage = "Le nom ne peut pas être vide.";
    } else if (!preg_match($strRegex, $strNom)) {
        $strMessage = "Le nom de l'item n'est pas correcte.";
    } else {
        $strRequete = "UPDATE items SET " .
            "nom='" . $strNom . "'," .
            "echeance='" . $strEcheance . "
                    WHERE id=" . $idItem . "
                    AND liste_id=" . $liste_id;

        $pdosResultat = $pdoConnexion->query($strRequete);
        $pdosResultat->closeCursor();
    }

    if ($intJour != 0 && $intMois != 0 && $intAnnee != 0) {

        if (checkdate($intMois, $intJour, $intAnnee)) {
            $strEcheance = $intAnnee . '/' . $intMois . '/' . $intJour;
            $strEcheance = $strEcheance;
        } else {
            $strMessageDate = "La date d'échéance n'est pas bonne.";
            $strEcheance = "NULL";
        }
    }
}

if (isset($_POST['btn_supprimer_date'])) {
    $strRequete = "UPDATE items SET " .
        "echeance='" . NULL . "
            WHERE id=" . $idItem . "
            AND liste_id=" . $liste_id;
}

$arrItem = array();

$strRequete = 'SELECT items.id, items.nom, echeance,
                liste_id, listes.nom AS nom_liste
                FROM items
                INNER JOIN listes
                ON items.liste_id = listes.id
                WHERE items.id=' . $idItem . '
                AND items.liste_id=' . $liste_id;

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$ligne = $pdosResultat->fetch();

$arrItem['id'] = $ligne['id'];
$arrItem['nom'] = $ligne['nom'];
$arrItem['echeance'] = $ligne['echeance'];
$arrItem['liste_id'] = $ligne['liste_id'];
$arrItem['nom_liste'] = $ligne['nom_liste'];

$intJour = 0;
$intMois = 0;
$intAnnee = 0;

if ($arrItem['echeance'] != null) {
    $intJour = date('d', strtotime($arrItem['echeance']));
    $intMois = date('m', strtotime($arrItem['echeance']));
    $intAnnee = date('Y', strtotime($arrItem['echeance']));
}

$pdosResultat->closeCursor();

function ecrireSelected($valeurOption, $nomSelection)
{
    $strSelection = "";

    if ($valeurOption == $nomSelection) {
        $strSelection = 'selected = "selected"';
    }

    return $strSelection;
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
    <main id="main">

        <h1>N'oublie pas le tofu!</h1>
        <h2>Éditer un item</h2>
        <p>Nom de la liste : <?php echo $arrItem['nom_liste']; ?></p>

        <form action="index.php" method="post">
            <input type="hidden" name="id_item" value="<?php echo $idItem; ?>">
            <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">

            <label for="nom">Nom de l'item</label>
            <input type="text" name="nom" id="nom" value="<?php echo $arrItem['nom']; ?>"> <br><br>

            <button type="button" id="btn_ajouter_date">
                Ajouter date d'échéance
            </button><br>

            <label for="jour">Jour</label>
            <select name="jour" id="jour">
                <option value="0">JJ</option>
                <?php for ($intCpt = 1; $intCpt <= 31; $intCpt++) { ?>
                    <option value="<?php echo $intCpt; ?>"
                        <?php echo ecrireSelected($intCpt, $intJour); ?>>
                        <?php echo $intCpt; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="mois">Mois</label>
            <select name="mois" id="mois">
                <option value="0">MM</option>
                <?php for ($intCpt = 1; $intCpt <= 12; $intCpt++) { ?>
                    <option value="<?php echo $intCpt; ?>"
                        <?php echo ecrireSelected($intCpt, $intMois); ?>>
                        <?php echo $intCpt; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="annee">Année</label>
            <select name="annee" id="annee">
                <option value="0">AAAA</option>
                <?php for ($intCpt = 2000; $intCpt <= 2050; $intCpt++) { ?>
                    <option value="<?php echo $intCpt; ?>"
                        <?php echo ecrireSelected($intCpt, $intAnnee); ?>>
                        <?php echo $intCpt; ?>
                    </option>
                <?php } ?>
            </select> <br><br>

            <?php if ($strMessageDate != "") { ?>
                <p class="erreur">
                    <?php echo $strMessageDate; ?>
                </p>
            <?php } ?> <br><br>

            <button type="submit" name="btn_enregistrer">
                Enregistrer les modifications
            </button>

            <a href="<?php echo $niveau ?>utilisateur/liste/index.php?id_liste=<?php echo $liste_id; ?>">
                Annuler les modifications
            </a><br>

            <a href="<?php echo $niveau ?>utilisateur/liste/index.php?id_liste=<?php echo $liste_id; ?>">
                Retour
            </a>

        </form>

    </main>
</body>

</html>