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

$strRequete = 'SELECT id_item, item, echeance, DATE(echeance) as echeance_date, est_complete, id_liste
                FROM t_item
                WHERE id_liste=' . $liste_id . '
                ORDER BY id_item DESC';

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();

$arrItem = array();
$ligne = $pdosResultat->fetch();

for ($intCpt = 0; $intCpt < $pdosResultat->rowCount(); $intCpt++) {
    $arrItem[$intCpt]['id_item'] = $ligne['id_item'];
    $arrItem[$intCpt]['item'] = $ligne['item'];
    $arrItem[$intCpt]['echeance'] = $ligne['echeance'];
    $arrItem[$intCpt]['echeance_date'] = $ligne['echeance_date'];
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
    <script defer src="<?php echo $niveau ?>assets/js/app.js"></script>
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
        <a class="bouton__retour" href="<?php echo $niveau ?>utilisateur/index.php">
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
            <div class="champ_recherche">
                <svg class="recherche__icone" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                </svg>
                <input class="recherche__exemple" type="search" name="q" placeholder="Rechercher..." aria-label="Rechercher">
            </div>
            <button class="recherche__bouton" type="submit">Rechercher</button>
        </form>

        <?php for ($intCpt = 0; $intCpt < count($arrNomListe); $intCpt++) { ?>
            <p class="nbr__item">
                <?php
                $intNbrItem = count($arrItem);

                echo $intNbrItem;
                if ($intNbrItem > 1) { ?>
                    items totaux
                <?php } else { ?>
                    item total
                <?php } ?>
            </p>
        <?php } ?>

        <div class="separateur"></div>

        <a class="item__bouton--ajouter item__bouton" href="<?php echo $niveau ?>utilisateur/maj/index.php?id_item=<?php echo $arrItem[$intCpt]["id_item"]; ?>&id_liste=<?php echo $liste_id; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M19 11H13V5C13 4.73478 12.8946 4.48043 12.7071 4.29289C12.5196 4.10536 12.2652 4 12 4C11.7348 4 11.4804 4.10536 11.2929 4.29289C11.1054 4.48043 11 4.73478 11 5V11H5C4.73478 11 4.48043 11.1054 4.29289 11.2929C4.10536 11.4804 4 11.7348 4 12C4 12.2652 4.10536 12.5196 4.29289 12.7071C4.48043 12.8946 4.73478 13 5 13H11V19C11 19.2652 11.1054 19.5196 11.2929 19.7071C11.4804 19.8946 11.7348 20 12 20C12.2652 20 12.5196 19.8946 12.7071 19.7071C12.8946 19.5196 13 19.2652 13 19V13H19C19.2652 13 19.5196 12.8946 19.7071 12.7071C19.8946 12.5196 20 12.2652 20 12C20 11.7348 19.8946 11.4804 19.7071 11.2929C19.5196 11.1054 19.2652 11 19 11Z" fill="currentColor" />
            </svg>
            Ajouter un item
        </a>

        <?php
        for ($intCpt = 0; $intCpt < count($arrItem); $intCpt++) { ?>
            <div class="carte <?php if ($arrItem[$intCpt]['est_complete'] == 1) {
                                    echo 'carte--complete';
                                } ?>">
                <div class="carte_infos">
                    <h2 class="carte__titre">
                        <?php echo $arrItem[$intCpt]['item']; ?>
                    </h2>

                    <?php if ($arrItem[$intCpt]['echeance'] != null) { ?>
                        <p class="carte__echeance">
                            <?php if ($arrItem[$intCpt]['echeance'] != null) { ?>
                                Échéance le : <?php echo $arrItem[$intCpt]['echeance_date']; ?>
                            <?php } else { ?>
                                Aucune échéance
                            <?php } ?>
                        </p>
                    <?php } ?>

                    <p class="carte_etat">
                        <?php if ($arrItem[$intCpt]['est_complete'] == 1) { ?>
                            Terminé
                        <?php } else { ?>
                            En cours
                        <?php } ?>
                    </p>
                </div>
                <div class="carte__bouton">
                    <form action="index.php" method="get">
                        <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">
                        <input type="hidden" name="id_item" value="<?php echo $arrItem[$intCpt]['id_item']; ?>">
                        <input type="hidden" name="est_complete" value="<?php echo $arrItem[$intCpt]['est_complete']; ?>">

                        <?php if ($arrItem[$intCpt]['est_complete'] == 1) { ?>
                            <button class="item__bouton--completer item__bouton" type="submit" name="btn_complete" value="À compléter">
                                <svg class="item__icone" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M18.71 7.21001C18.617 7.11628 18.5064 7.04189 18.3846 6.99112C18.2627 6.94035 18.132 6.91422 18 6.91422C17.868 6.91422 17.7373 6.94035 17.6154 6.99112C17.4936 7.04189 17.383 7.11628 17.29 7.21001L9.84001 14.67L6.71001 11.53C6.61349 11.4368 6.49955 11.3635 6.37469 11.3143C6.24984 11.2651 6.11651 11.2409 5.98233 11.2432C5.84815 11.2456 5.71574 11.2743 5.59266 11.3278C5.46959 11.3813 5.35825 11.4585 5.26501 11.555C5.17177 11.6515 5.09846 11.7655 5.04925 11.8903C5.00005 12.0152 4.97592 12.1485 4.97824 12.2827C4.98056 12.4169 5.00929 12.5493 5.06278 12.6724C5.11628 12.7954 5.19349 12.9068 5.29001 13L9.13001 16.84C9.22297 16.9337 9.33358 17.0081 9.45543 17.0589C9.57729 17.1097 9.708 17.1358 9.84001 17.1358C9.97202 17.1358 10.1027 17.1097 10.2246 17.0589C10.3464 17.0081 10.457 16.9337 10.55 16.84L18.71 8.68001C18.8115 8.58637 18.8925 8.47272 18.9479 8.34622C19.0033 8.21972 19.0319 8.08312 19.0319 7.94501C19.0319 7.80691 19.0033 7.67031 18.9479 7.54381C18.8925 7.41731 18.8115 7.30366 18.71 7.21001V7.21001Z" fill="currentColor" />
                                </svg>
                                Complété
                            </button>
                        <?php } else { ?>
                            <button class="item__bouton--completer item__bouton" type="submit" name="btn_complete" value="Complété">
                                <svg class="item__icone" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M18.71 7.21001C18.617 7.11628 18.5064 7.04189 18.3846 6.99112C18.2627 6.94035 18.132 6.91422 18 6.91422C17.868 6.91422 17.7373 6.94035 17.6154 6.99112C17.4936 7.04189 17.383 7.11628 17.29 7.21001L9.84001 14.67L6.71001 11.53C6.61349 11.4368 6.49955 11.3635 6.37469 11.3143C6.24984 11.2651 6.11651 11.2409 5.98233 11.2432C5.84815 11.2456 5.71574 11.2743 5.59266 11.3278C5.46959 11.3813 5.35825 11.4585 5.26501 11.555C5.17177 11.6515 5.09846 11.7655 5.04925 11.8903C5.00005 12.0152 4.97592 12.1485 4.97824 12.2827C4.98056 12.4169 5.00929 12.5493 5.06278 12.6724C5.11628 12.7954 5.19349 12.9068 5.29001 13L9.13001 16.84C9.22297 16.9337 9.33358 17.0081 9.45543 17.0589C9.57729 17.1097 9.708 17.1358 9.84001 17.1358C9.97202 17.1358 10.1027 17.1097 10.2246 17.0589C10.3464 17.0081 10.457 16.9337 10.55 16.84L18.71 8.68001C18.8115 8.58637 18.8925 8.47272 18.9479 8.34622C19.0033 8.21972 19.0319 8.08312 19.0319 7.94501C19.0319 7.80691 19.0033 7.67031 18.9479 7.54381C18.8925 7.41731 18.8115 7.30366 18.71 7.21001V7.21001Z" fill="currentColor" />
                                </svg>
                                À compléter
                            </button>
                        <?php } ?>
                    </form>

                    <a class="item__bouton--modifier item__bouton" href="<?php echo $niveau ?>utilisateur/maj/index.php?id_item=<?php echo $arrItem[$intCpt]["id_item"]; ?>&id_liste=<?php echo $liste_id; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M22 7.23999C22.0008 7.10838 21.9756 6.97792 21.9258 6.85608C21.876 6.73424 21.8027 6.62343 21.71 6.52999L17.47 2.28999C17.3766 2.1973 17.2658 2.12398 17.1439 2.07421C17.0221 2.02445 16.8916 1.99923 16.76 1.99999C16.6284 1.99923 16.4979 2.02445 16.3761 2.07421C16.2543 2.12398 16.1435 2.1973 16.05 2.28999L13.22 5.11999L2.29002 16.05C2.19734 16.1434 2.12401 16.2542 2.07425 16.3761C2.02448 16.4979 1.99926 16.6284 2.00002 16.76V21C2.00002 21.2652 2.10537 21.5196 2.29291 21.7071C2.48045 21.8946 2.7348 22 3.00002 22H7.24002C7.37994 22.0076 7.51991 21.9857 7.65084 21.9358C7.78176 21.8858 7.90073 21.8089 8.00002 21.71L18.87 10.78L21.71 7.99999C21.8013 7.90307 21.8757 7.79152 21.93 7.66999C21.9397 7.59028 21.9397 7.5097 21.93 7.42999C21.9347 7.38344 21.9347 7.33654 21.93 7.28999L22 7.23999ZM6.83002 20H4.00002V17.17L13.93 7.23999L16.76 10.07L6.83002 20ZM18.17 8.65999L15.34 5.82999L16.76 4.41999L19.58 7.23999L18.17 8.65999Z" fill="currentColor" />
                        </svg>
                        Éditer l'item
                    </a>

                    <form action="index.php" method="get">
                        <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">
                        <input type="hidden" name="id_item" value="<?php echo $arrItem[$intCpt]['id_item']; ?>">

                        <button class="item__bouton--supprimer item__bouton btn-open-modal" type="button" data-item-id="item-<?php echo $arrItem[$intCpt]['id_item']; ?>" data-item-name="<?php echo $arrItem[$intCpt]['item']; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M10 18C10.2652 18 10.5196 17.8946 10.7071 17.7071C10.8946 17.5196 11 17.2652 11 17V11C11 10.7348 10.8946 10.4804 10.7071 10.2929C10.5196 10.1054 10.2652 10 10 10C9.73478 10 9.48043 10.1054 9.29289 10.2929C9.10536 10.4804 9 10.7348 9 11V17C9 17.2652 9.10536 17.5196 9.29289 17.7071C9.48043 17.8946 9.73478 18 10 18ZM20 6H16V5C16 4.20435 15.6839 3.44129 15.1213 2.87868C14.5587 2.31607 13.7956 2 13 2H11C10.2044 2 9.44129 2.31607 8.87868 2.87868C8.31607 3.44129 8 4.20435 8 5V6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7C3 7.26522 3.10536 7.51957 3.29289 7.70711C3.48043 7.89464 3.73478 8 4 8H5V19C5 19.7956 5.31607 20.5587 5.87868 21.1213C6.44129 21.6839 7.20435 22 8 22H16C16.7956 22 17.5587 21.6839 18.1213 21.1213C18.6839 20.5587 19 19.7956 19 19V8H20C20.2652 8 20.5196 7.89464 20.7071 7.70711C20.8946 7.51957 21 7.26522 21 7C21 6.73478 20.8946 6.48043 20.7071 6.29289C20.5196 6.10536 20.2652 6 20 6ZM10 5C10 4.73478 10.1054 4.48043 10.2929 4.29289C10.4804 4.10536 10.7348 4 11 4H13C13.2652 4 13.5196 4.10536 13.7071 4.29289C13.8946 4.48043 14 4.73478 14 5V6H10V5ZM17 19C17 19.2652 16.8946 19.5196 16.7071 19.7071C16.5196 19.8946 16.2652 20 16 20H8C7.73478 20 7.48043 19.8946 7.29289 19.7071C7.10536 19.5196 7 19.2652 7 19V8H17V19ZM14 18C14.2652 18 14.5196 17.8946 14.7071 17.7071C14.8946 17.5196 15 17.2652 15 17V11C15 10.7348 14.8946 10.4804 14.7071 10.2929C14.5196 10.1054 14.2652 10 14 10C13.7348 10 13.4804 10.1054 13.2929 10.2929C13.1054 10.4804 13 10.7348 13 11V17C13 17.2652 13.1054 17.5196 13.2929 17.7071C13.4804 17.8946 13.7348 18 14 18Z" fill="currentColor" />
                            </svg>
                            Supprimer l'item
                        </button>
                    </form>
                </div>
            </div>
            <dialog id="confirmDialog" class="modal-confirm" aria-labelledby="dialogTitle" aria-describedby="dialogDesc">
                <form action="index.php" method="get">
                    <input type="hidden" name="id_liste" value="<?php echo $liste_id; ?>">
                    <input type="hidden" name="id_item" value="<?php echo $arrItem[$intCpt]['id_item']; ?>">
                    <div class="modal-content">
                        <div class="modal-header">
                            <span aria-hidden="true" style="font-size: 1.5rem;">⚠️</span>
                            <h2 id="dialogTitle">Confirmer la suppression</h2>
                        </div>

                        <p id="dialogDesc" class="modal-body">
                            Êtes-vous sûr de vouloir supprimer cet item ? Cette action est irréversible.
                        </p>

                        <div class="modal-footer">
                            <button type="button" id="cancelBtn" class="item__bouton item__bouton--annuler">Annuler</button>
                            <button type="submit" id="confirmBtn" name="btn_suppression" class="item__bouton item__bouton--supprimer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M10 18C10.2652 18 10.5196 17.8946 10.7071 17.7071C10.8946 17.5196 11 17.2652 11 17V11C11 10.7348 10.8946 10.4804 10.7071 10.2929C10.5196 10.1054 10.2652 10 10 10C9.73478 10 9.48043 10.1054 9.29289 10.2929C9.10536 10.4804 9 10.7348 9 11V17C9 17.2652 9.10536 17.5196 9.29289 17.7071C9.48043 17.8946 9.73478 18 10 18ZM20 6H16V5C16 4.20435 15.6839 3.44129 15.1213 2.87868C14.5587 2.31607 13.7956 2 13 2H11C10.2044 2 9.44129 2.31607 8.87868 2.87868C8.31607 3.44129 8 4.20435 8 5V6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7C3 7.26522 3.10536 7.51957 3.29289 7.70711C3.48043 7.89464 3.73478 8 4 8H5V19C5 19.7956 5.31607 20.5587 5.87868 21.1213C6.44129 21.6839 7.20435 22 8 22H16C16.7956 22 17.5587 21.6839 18.1213 21.1213C18.6839 20.5587 19 19.7956 19 19V8H20C20.2652 8 20.5196 7.89464 20.7071 7.70711C20.8946 7.51957 21 7.26522 21 7C21 6.73478 20.8946 6.48043 20.7071 6.29289C20.5196 6.10536 20.2652 6 20 6ZM10 5C10 4.73478 10.1054 4.48043 10.2929 4.29289C10.4804 4.10536 10.7348 4 11 4H13C13.2652 4 13.5196 4.10536 13.7071 4.29289C13.8946 4.48043 14 4.73478 14 5V6H10V5ZM17 19C17 19.2652 16.8946 19.5196 16.7071 19.7071C16.5196 19.8946 16.2652 20 16 20H8C7.73478 20 7.48043 19.8946 7.29289 19.7071C7.10536 19.5196 7 19.2652 7 19V8H17V19ZM14 18C14.2652 18 14.5196 17.8946 14.7071 17.7071C14.8946 17.5196 15 17.2652 15 17V11C15 10.7348 14.8946 10.4804 14.7071 10.2929C14.5196 10.1054 14.2652 10 14 10C13.7348 10 13.4804 10.1054 13.2929 10.2929C13.1054 10.4804 13 10.7348 13 11V17C13 17.2652 13.1054 17.5196 13.2929 17.7071C13.4804 17.8946 13.7348 18 14 18Z" fill="currentColor" />
                                </svg>
                                Supprimer définitivement
                            </button>
                        </div>
                    </div>
                </form>
            </dialog>
        <?php } ?>
    </main>

    <footer class="footer">
        <a class="footer__courriel" href="mailto:info@tada.ca">info@tada.ca</a>
        <p class="footer__droits">© 2026 tadaInc</p>
    </footer>
</body>

</html>