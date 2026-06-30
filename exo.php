<?php

$categories = [
   0 => [
            "code" => "coo0",
            "nom" => "categorie0",
            "produits" => [
                  0 => ["nom" => "produit1", "reference" => "ref1", "prix" => 3000, "quantite" => 5],
                  1 => ["nom" => "produit2", "reference" => "ref2", "prix" => 2000, "quantite" => 3]
            ]
         ],
   1 => [
            "code" => "coo1",
            "nom" => "categorie1",
            "produits" => []
         ]
];

function afficheCategorieSansProduit(array $categories): void {
    foreach ($categories as $categorie) {
        if (empty($categorie["produits"])) {
            echo $categorie["nom"]."\n";
        }
    }
}

afficheCategorieSansProduit($categories);
function saisieChaine(string $message): string {
    return readline($message);
}

function champObligatoire(string $value, string $message): bool {
    if (empty($value)) {
        echo $message."\n";
        return false;
    }
    return true;
}
function rechercheCategorieParCle(array $categories, string $key, string $value): int|bool {
    foreach ($categories as $index => $categorie) {
        if (($categorie[$key]) === $value) {
            return $index;
        }
    }
    return false;
}

function saisieChampObligatoireEtUnique(array $categories, string $smsSaisie, string $smsError, string $key): string {
    $valueIsValid = true;
    do {
        $value = saisieChaine($smsSaisie);
        $valueIsValid = champObligatoire($value, $smsError);
        if ($valueIsValid) {
            $valueIsValid = !rechercheCategorieParCle($categories, $key, $value);
        }
    } while (!$valueIsValid);
    return $value;
}
function enregistrerCategorie(): void {
    global $categories;
    $code = saisieChampObligatoireEtUnique($categories, "Entrez le code :", "champs obligatoire : ", "code");
    $nom = saisieChampObligatoireEtUnique($categories, "Entrez le nom :", "champs obligatoire : ", "nom");
    $categorie = [
        "code" => $code,
        "nom" => $nom,
        "produits" => []
    ];
    $categories[] = $categorie;
}

enregistrerCategorie();
=======
foreach ($categories as $categorie) {
    if (empty($categorie["produits"])) {
        echo $categorie["nom"]."\n";
    }
}

$codeIsValid = true;
do {
    $code = readline("saisir le code :");
    if (empty($code)) {
        echo "le code est obligatoire \n";
        $codeIsValid = false;
    } else {
        $codeIsValid = true;
        foreach ($categories as $categorie) {
            if (($categorie["code"]) === $code) {
                $codeIsValid = false;
                echo "le code existe deja ...\n";
            }
        }
    }
} while (!$codeIsValid);

$nomIsValid = true;
do {
    $nom = readline("saisir le nom : ");
    if (empty($nom)) {
        echo "le nom est obligatoire \n";
        $nomIsValid = false;
    } else {
        $nomIsValid = true;
        foreach ($categories as $categorie) {
            if (($categorie["nom"]) === $nom) {
                $nomIsValid = false;
                echo "le nom existe deja ...\n";
            }
        }
    }
} while (!$nomIsValid);

$categorie = [
    "code" => $code,
    "nom" => $nom,
    "produits" => []
];
$categories[] = $categorie;
$categorieExiste = false;
$code = readline("saisir le code :");
foreach ($categories as $index => $categorie) {
    if (($categorie["code"]) === $code) {
        $categorieExiste = true;
        break;
    }
}

if ($categorieExiste) {
    $produit = [
        "nom" => readline("saisir le nom : "),
        "reference" => readline("saisir la reference : "),
        "prix" => (int)readline("saisir le prix : "),
        "quantite" => (int)readline("saisir la quantite : ")
    ];
    $categories[$index]["produits"][] = $produit;
} else {
    echo "desole, la categorie n'existe pas...\n";
}
$codeIsValid = true;
do {
    $code = readline("saisir le code :");
    if (empty($code)) {
        echo "le code est obligatoire \n";
        $codeIsValid = false;
    } else {
        $codeIsValid = true;
        foreach ($categories as $categorie) {
            if (($categorie["code"]) === $code) {
                $codeIsValid = false;
                echo "le code existe deja ...\n";
            }
        }
    }
} while (!$codeIsValid);

$nomIsValid = true;
do {
    $nom = readline("saisir le nom : ");
    if (empty($nom)) {
        echo "le nom est obligatoire \n";
        $nomIsValid = false;
    } else {
        $nomIsValid = true;
        foreach ($categories as $categorie) {
            if (($categorie["nom"]) === $nom) {
                $nomIsValid = false;
                echo "le nom existe deja ...\n";
            }
        }
    }
} while (!$nomIsValid);

$produits = [];
do {
    $produit = [
        "nom" => readline("saisir le nom : "),
        "reference" => readline("saisir la reference : "),
        "prix" => (int)readline("saisir le prix : "),
        "quantite" => (int)readline("saisir la quantite : ")
    ];
    $produits[] = $produit;
    $choix = strtolower(readline("voulez vous continuer oui/non "));
} while ($choix === "oui");

$categorie = [
    "code" => $code,
    "nom" => $nom,
    "produits" => $produits
];
$categories[] = $categorie;
