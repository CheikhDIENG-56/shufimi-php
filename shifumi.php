<?php

$fichier = "historique.json";

if (!file_exists($fichier)) {
    file_put_contents($fichier, json_encode([]));
}

function menuPrincipal() {
    echo "\n===== JEU SHIFUMI =====\n";
    echo "1 - Nouvelle partie\n";
    echo "2 - Historique\n";
    echo "3 - Statistiques\n";
    echo "4 - Quitter\n";
    echo "Votre choix : ";
}

function nouvellePartie($fichier) {

    echo "\nTapez pierre, feuille ou ciseau (ou 'annuler') : ";
    $joueur = trim(fgets(STDIN));

    if ($joueur == "annuler") {
        return;
    }

    $choixPossibles = ["pierre", "feuille", "ciseau"];

    if (!in_array($joueur, $choixPossibles)) {
        echo "Choix invalide.\n";
        return;
    }

    $cpu = $choixPossibles[array_rand($choixPossibles)];

    echo "CPU a choisi : $cpu\n";

    if ($joueur == $cpu) {
        $resultat = "egalite";
    } elseif (
        ($joueur == "pierre" && $cpu == "ciseau") ||
        ($joueur == "feuille" && $cpu == "pierre") ||
        ($joueur == "ciseau" && $cpu == "feuille")
    ) {
        $resultat = "victoire";
    } else {
        $resultat = "defaite";
    }

    echo "Résultat : $resultat\n";

    $historique = json_decode(file_get_contents($fichier), true);

    $historique[] = [
        "date" => date("Y-m-d H:i:s"),
        "joueur" => $joueur,
        "cpu" => $cpu,
        "resultat" => $resultat
    ];

    file_put_contents($fichier, json_encode($historique, JSON_PRETTY_PRINT));
}

function afficherHistorique($fichier) {

    $historique = json_decode(file_get_contents($fichier), true);

    if (empty($historique)) {
        echo "Aucune partie jouée.\n";
        return;
    }

    echo "\n===== HISTORIQUE =====\n";

    foreach ($historique as $partie) {
        echo $partie["date"] . " | ";
        echo $partie["joueur"] . " | ";
        echo $partie["cpu"] . " | ";
        echo $partie["resultat"] . "\n";
    }
}

function afficherStatistiques($fichier) {

    $historique = json_decode(file_get_contents($fichier), true);

    $total = count($historique);

    if ($total == 0) {
        echo "Aucune statistique disponible.\n";
        return;
    }

    $victoires = 0;
    $mains = [
        "pierre" => 0,
        "feuille" => 0,
        "ciseau" => 0
    ];

    foreach ($historique as $partie) {
        if ($partie["resultat"] == "victoire") {
            $victoires++;
            $mains[$partie["joueur"]]++;
        }
    }

    $taux = ($victoires / $total) * 100;

    echo "\n===== STATISTIQUES =====\n";
    echo "Nombre de parties : $total\n";
    echo "Taux de victoire : " . round($taux, 2) . "%\n";

    echo "Détail victoires par main :\n";
    foreach ($mains as $main => $nb) {
        echo "$main : $nb victoire(s)\n";
    }
}

while (true) {

    menuPrincipal();
    $choix = trim(fgets(STDIN));

    switch ($choix) {
        case 1:
            nouvellePartie($fichier);
            break;
        case 2:
            afficherHistorique($fichier);
            break;
        case 3:
            afficherStatistiques($fichier);
            break;
        case 4:
            echo "Au revoir !\n";
            exit;
        default:
            echo "Choix invalide.\n";
    }
}