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
    $arrListe[$intCpt]['id_liste'] = $ligne['id_liste'];
    $arrListe[$intCpt]['nom_liste'] = $ligne['nom_liste'];
    $arrListe[$intCpt]['id_couleur'] = $ligne['id_couleur'];
    $arrListe[$intCpt]['nom_couleur_fr'] = $ligne['nom_couleur_fr'];
    $arrListe[$intCpt]['hexadecimale'] = $ligne['hexadecimale'];
    $arrListe[$intCpt]['rgb'] = $ligne['rgb'];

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
    $arrNbrItem[$arrListe[$intCpt]['id_liste']] = $ligne['nombre_item'];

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
        <h1>PAS LE MANDAT (cliqué sur les liens pour le bon mandat)</h1>
    </header>

    <h1>Listes</h1>
    <p class="contenu__nombre">
        <?php echo count($arrListe); ?> liste(s)
    </p>

    <main>
        <form action="utilisateur/maj/index.php" method="get">
            <input type="submit" name="btn_nouveau" value="Nouveau">
        </form>
        <div class="liste__disponible">
            <ul>
                <?php
                for ($intCpt = 0; $intCpt < count($arrListe); $intCpt++) { ?>
                    <li>
                        <a href="utilisateur/consulterListe/index.php?id_liste=<?php echo $arrListe[$intCpt]["id_liste"]; ?>">
                            <?php echo $arrListe[$intCpt]["nom_liste"] ?>
                        </a>
                        <br>
                        <p class="carte-liste__nombre">

                            <?php
                            $intNbrItem = $arrNbrItem[$arrListe[$intCpt]['id_liste']];

                            echo $intNbrItem;
                            
                            if ($intNbrItem > 1) { ?>
                                items
                            <?php } else { ?>
                                item
                            <?php } ?>

                        </p>

                        <div class="cercle" style="background-color: #<?php echo $arrListe[$intCpt]['hexadecimale'] ?>"></div>
                    </li>
                    <form action="<?php echo $niveau?>utilisateur/maj/index.php" method="get">
                        <input type="submit" name="btn_modifier" value="Modifier">
                        <input type="submit" name="btn_suppression" value="Supprimer">
                    </form>
                    <br>
                <?php } ?>
            </ul>
        </div>
    </main>

    <footer class="footer">
        <a class="footer__courriel" href="mailto:ListEclaire@gmail.com">ListEclaire@gmail.com</a>
        <p class="footer__droits">© 2026 ListEclaire</p>
    </footer>
</body>

</html>