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

$strNom = "";
$strEcheance = NULL;

$intJour = 0;
$intMois = 0;
$intAnnee = 0;

if (isset($_POST['btn_ajouter']) || isset($_POST['btn_enregistrer'])) {
    $strNom = $_POST['nom'];
    $intJour = $_POST['jour'];
    $intMois = $_POST['mois'];
    $intAnnee = $_POST['annee'];
    $strEcheance = NULL;
    $strRegex = '/^[a-zA-Zà-ÿ0-9 \'\-#]{1,55}$/u';

    if ($strNom == "") {
        $strMessage = "Le nom ne peut pas être vide.";
    } else if (!preg_match($strRegex, $strNom)) {
        $strMessage = "Le nom de l'item n'est pas correct.";
    }

    if ($intJour != 0 || $intMois != 0 || $intAnnee != 0) {
        if (checkdate($intMois, $intJour, $intAnnee)) {
            $strEcheance = sprintf("%04d-%02d-%02d", $intAnnee, $intMois, $intJour);
        } else {
            $strMessageDate = "La date d'échéance n'est pas bonne.";
        }
    }

    if ($strMessage == "" && $strMessageDate == "") {
        if ($idItem == 0) {
            $strRequete = 'INSERT INTO t_item
                        (item, echeance, est_complete, id_liste)
                        VALUES (:item, :echeance, 0, :id_liste)';

            $pdosResultat = $pdoConnexion->prepare($strRequete);
            $pdosResultat->execute([
                'item' => $strNom,
                'echeance' => $strEcheance,
                'id_liste' => $liste_id
            ]);
        } else {
            $strRequete = 'UPDATE t_item
                        SET item = :item,
                            echeance = :echeance
                        WHERE id_item = :id_item
                        AND id_liste = :id_liste';

            $pdosResultat = $pdoConnexion->prepare($strRequete);
            $pdosResultat->execute(array(
                'item' => $strNom,
                'echeance' => $strEcheance,
                'id_item' => $idItem,
                'id_liste' => $liste_id
            ));
        }
        $pdosResultat->closeCursor();
    }
}

if (isset($_POST['btn_supprimer_date'])) {
    $strRequete = "UPDATE t_item SET " .
        "echeance='" . NULL . "
        WHERE id_item=" . $idItem . "
        AND id_liste=" . $liste_id;
}

$arrItem = array();

$arrItem['id_item'] = $idItem;
$arrItem['item'] = "";
$arrItem['echeance'] = NULL;
$arrItem['id_liste'] = $liste_id;

if ($idItem != 0) {

    $strRequete = 'SELECT id_item, item, echeance, id_liste
                    FROM t_item
                    WHERE id_item=' . $idItem . '
                    AND id_liste=' . $liste_id;

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->execute();

    $ligne = $pdosResultat->fetch();

    if ($ligne != false) {
        $arrItem['id_item'] = $ligne['id_item'];
        $arrItem['item'] = $ligne['item'];
        $arrItem['echeance'] = $ligne['echeance'];
        $arrItem['id_liste'] = $ligne['id_liste'];
    }

    $pdosResultat->closeCursor();

    $strNom = $arrItem['item'];
    $strEcheance = $arrItem['echeance'];

    if ($strEcheance != NULL) {
        $intJour = date('d', strtotime($strEcheance));
        $intMois = date('m', strtotime($strEcheance));
        $intAnnee = date('Y', strtotime($strEcheance));
    }
}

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
    <header class="header">
        <div class="header__conteneur">
            <a class="header__titre"
                href="<?php echo $niveau; ?>index.php">
                ListEclaire
            </a>

            <div class="header__compte">
                <svg xmlns="http://www.w3.org/2000/svg" width="62" height="62" viewBox="0 0 62 62" fill="none">
                    <path d="M32 2C28.0603 2 24.1593 2.77597 20.5195 4.28361C16.8797 5.79126 13.5726 8.00104 10.7868 10.7868C5.16071 16.4129 2 24.0435 2 32C2 39.9565 5.16071 47.5871 10.7868 53.2132C13.5726 55.999 16.8797 58.2087 20.5195 59.7164C24.1593 61.224 28.0603 62 32 62C39.9565 62 47.5871 58.8393 53.2132 53.2132C58.8393 47.5871 62 39.9565 62 32C62 28.0603 61.224 24.1593 59.7164 20.5195C58.2087 16.8797 55.999 13.5726 53.2132 10.7868C50.4274 8.00104 47.1203 5.79126 43.4805 4.28361C39.8407 2.77597 35.9397 2 32 2ZM17.21 50.84C18.5 48.14 26.36 45.5 32 45.5C37.64 45.5 45.5 48.14 46.79 50.84C42.5873 54.1866 37.3723 56.006 32 56C26.42 56 21.29 54.08 17.21 50.84ZM51.08 46.49C46.79 41.27 36.38 39.5 32 39.5C27.62 39.5 17.21 41.27 12.92 46.49C9.72896 42.3337 7.99945 37.24 8 32C8 18.77 18.77 8 32 8C45.23 8 56 18.77 56 32C56 37.46 54.14 42.5 51.08 46.49ZM32 14C26.18 14 21.5 18.68 21.5 24.5C21.5 30.32 26.18 35 32 35C37.82 35 42.5 30.32 42.5 24.5C42.5 18.68 37.82 14 32 14ZM32 29C30.8065 29 29.6619 28.5259 28.818 27.682C27.9741 26.8381 27.5 25.6935 27.5 24.5C27.5 23.3065 27.9741 22.1619 28.818 21.318C29.6619 20.4741 30.8065 20 32 20C33.1935 20 34.3381 20.4741 35.182 21.318C36.0259 22.1619 36.5 23.3065 36.5 24.5C36.5 25.6935 36.0259 26.8381 35.182 27.682C34.3381 28.5259 33.1935 29 32 29Z" fill="white" />
                </svg>
                <span class="header__texte">
                    Compte
                </span>
            </div>
        </div>
    </header>
    <main id="main" class="liste">
        <a class="bouton__retour" href="<?php echo $niveau ?>utilisateur/consulterListe/index.php?id_liste=<?php echo $liste_id; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M19 12L6.5 12" stroke-width="2" stroke-linecap="round" stroke="#2B71DB" />
                <path d="M12 5.5L5.78284 11.7172C5.62663 11.8734 5.62663 12.1266 5.78284 12.2828L12 18.5" stroke-width="2" stroke-linecap="round" stroke="currentColor" />
            </svg>
            Retour
        </a>
        <div class="liste__titre">
            <?php for ($intCpt = 0; $intCpt < count($arrNomListe); $intCpt++) { ?>
                <div class="couleur__liste" style="background-color: #<?php echo $arrCouleurListe[$intCpt]['hexadecimale'] ?>"></div>
            <?php } ?>

            <h1>
                <?php for ($intCpt = 0; $intCpt < count($arrNomListe); $intCpt++) {
                    echo $arrNomListe[$intCpt]['nom_liste'];
                } ?>
            </h1>
        </div>

        <form class='recherche' action='./recherche.php' method='get'>
            <div class="champ__recherche">
                <svg class="recherche__icone" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                </svg>
                <input class="recherche__exemple" type="search" name="q" placeholder="Rechercher..." aria-label="Rechercher">
            </div>
            <button class="recherche__bouton" type="submit">Rechercher</button>
        </form>

        <p class="nbr__item">
            <?php if ($idItem == 0) { ?>
                Ajouter un item
            <?php } else { ?>
                Modifier l'item
            <?php } ?>
        </p>

        <div class="separateur"></div>

        <form class="formulaire" action="index.php" method="post">
            <input type="hidden" name="id_item" value="<?php echo $idItem; ?>">
            <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">

            <div class="formulaire__nom">
                <label class="formulaire-item__nom" for="nom">Nom de l'item</label>
                <input class="formulaire__exemple" type="text" name="nom" id="nom" placeholder="Nom de l'item" value="<?php echo $strNom; ?>">

                <p class="formulaire__indice">
                    Champ obligatoire
                </p>

                <?php if ($strMessage != "") { ?>
                    <p class="erreur">
                        <?php echo $strMessage; ?>
                    </p>
                <?php } ?>
            </div>

            <div class="separateur__formulaire"></div>

            <fieldset class="formulaire__echeance">
                <legend>Date d'échéance (facultative)</legend>

                <div class="formulaire__dates">
                    <div class="formulaire__champ--date">
                        <label for="jour">Jour</label>
                        <select class="menu__deroulant" name="jour" id="jour">
                            <option value="0">JJ</option>
                            <?php for ($intCpt = 1; $intCpt <= 31; $intCpt++) { ?>
                                <option value="<?php echo $intCpt; ?>"
                                    <?php echo ecrireSelected($intCpt, $intJour); ?>>
                                    <?php echo $intCpt; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="formulaire__champ--date">
                        <label for="mois">Mois</label>
                        <select class="menu__deroulant" name="mois" id="mois">
                            <option value="0">MM</option>
                            <?php for ($intCpt = 1; $intCpt <= 12; $intCpt++) { ?>
                                <option value="<?php echo $intCpt; ?>"
                                    <?php echo ecrireSelected($intCpt, $intMois); ?>>
                                    <?php echo $intCpt; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="formulaire__champ--date">
                        <label for="annee">Année</label>
                        <select class="menu__deroulant" name="annee" id="annee">
                            <option value="0">AAAA</option>
                            <?php for ($intCpt = 2000; $intCpt <= 2050; $intCpt++) { ?>
                                <option value="<?php echo $intCpt; ?>"
                                    <?php echo ecrireSelected($intCpt, $intAnnee); ?>>
                                    <?php echo $intCpt; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <?php if ($strMessageDate != "") { ?>
                    <p class="erreur">
                        <?php echo $strMessageDate; ?>
                    </p>
                <?php } ?>
            </fieldset>

            <div class="separateur__formulaire"></div>

            <div class="formulaire__bouton">
                <?php if ($idItem == 0) { ?>
                    <button class="item__bouton item__bouton--annuler" type="submit" name="btn_ajouter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M19 11H13V5C13 4.73478 12.8946 4.48043 12.7071 4.29289C12.5196 4.10536 12.2652 4 12 4C11.7348 4 11.4804 4.10536 11.2929 4.29289C11.1054 4.48043 11 4.73478 11 5V11H5C4.73478 11 4.48043 11.1054 4.29289 11.2929C4.10536 11.4804 4 11.7348 4 12C4 12.2652 4.10536 12.5196 4.29289 12.7071C4.48043 12.8946 4.73478 13 5 13H11V19C11 19.2652 11.1054 19.5196 11.2929 19.7071C11.4804 19.8946 11.7348 20 12 20C12.2652 20 12.5196 19.8946 12.7071 19.7071C12.8946 19.5196 13 19.2652 13 19V13H19C19.2652 13 19.5196 12.8946 19.7071 12.7071C19.8946 12.5196 20 12.2652 20 12C20 11.7348 19.8946 11.4804 19.7071 11.2929C19.5196 11.1054 19.2652 11 19 11Z" fill="currentColor" />
                        </svg>
                        Ajouter l'item
                    </button>

                    <a class="item__bouton item__bouton--supprimer" href="<?php echo $niveau ?>utilisateur/consulterListe/index.php?id_liste=<?php echo $liste_id; ?>">
                        Annuler l'ajout d'item
                    </a>
                <?php } else { ?>
                    <button class="item__bouton item__bouton--annuler" type="submit" name="btn_enregistrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M21 14C20.7348 14 20.4804 14.1054 20.2929 14.2929C20.1054 14.4804 20 14.7348 20 15V19C20 19.2652 19.8946 19.5196 19.7071 19.7071C19.5196 19.8946 19.2652 20 19 20H5C4.73478 20 4.48043 19.8946 4.29289 19.7071C4.10536 19.5196 4 19.2652 4 19V15C4 14.7348 3.89464 14.4804 3.70711 14.2929C3.51957 14.1054 3.26522 14 3 14C2.73478 14 2.48043 14.1054 2.29289 14.2929C2.10536 14.4804 2 14.7348 2 15V19C2 19.7956 2.31607 20.5587 2.87868 21.1213C3.44129 21.6839 4.20435 22 5 22H19C19.7956 22 20.5587 21.6839 21.1213 21.1213C21.6839 20.5587 22 19.7956 22 19V15C22 14.7348 21.8946 14.4804 21.7071 14.2929C21.5196 14.1054 21.2652 14 21 14ZM11.29 15.71C11.3851 15.801 11.4972 15.8724 11.62 15.92C11.7397 15.9729 11.8691 16.0002 12 16.0002C12.1309 16.0002 12.2603 15.9729 12.38 15.92C12.5028 15.8724 12.6149 15.801 12.71 15.71L16.71 11.71C16.8983 11.5217 17.0041 11.2663 17.0041 11C17.0041 10.7337 16.8983 10.4783 16.71 10.29C16.5217 10.1017 16.2663 9.99591 16 9.99591C15.7337 9.99591 15.4783 10.1017 15.29 10.29L13 12.59V3C13 2.73478 12.8946 2.48043 12.7071 2.29289C12.5196 2.10536 12.2652 2 12 2C11.7348 2 11.4804 2.10536 11.2929 2.29289C11.1054 2.48043 11 2.73478 11 3V12.59L8.71 10.29C8.61676 10.1968 8.50607 10.1228 8.38425 10.0723C8.26243 10.0219 8.13186 9.99591 8 9.99591C7.86814 9.99591 7.73757 10.0219 7.61575 10.0723C7.49393 10.1228 7.38324 10.1968 7.29 10.29C7.19676 10.3832 7.1228 10.4939 7.07234 10.6158C7.02188 10.7376 6.99591 10.8681 6.99591 11C6.99591 11.1319 7.02188 11.2624 7.07234 11.3842C7.1228 11.5061 7.19676 11.6168 7.29 11.71L11.29 15.71Z" fill="currentColor" />
                        </svg>
                        Enregistrer les modifications
                    </button>

                    <a class="item__bouton item__bouton--supprimer" href="<?php echo $niveau ?>utilisateur/consulterListe/index.php?id_liste=<?php echo $liste_id; ?>">
                        Annuler les modifications
                    </a>
                <?php } ?>
            </div>
        </form>
    </main>
    <footer class="footer">
        <a class="footer__courriel" href="mailto:info@tada.ca">info@tada.ca</a>
        <p class="footer__droits">© 2026 tadaInc</p>
    </footer>
</body>

</html>