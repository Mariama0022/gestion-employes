<?php 

// 1 initialisation

function initialisationEmployes() : array{
    $Employes = [
        0 => [
            "nom" => "Aly tall", "matricule" => "1234",
            "departement" => ["code" => "1004", "nom" => "copmtabilite"],
            "subordonnee" => [1]
        ],
        1 => [
            "nom" => "Baila Wane", "matricule" => "0034",
            "departement" => ["code" => "2534", "nom" => "Gestion"],
            "subordonnee" => [2]
        ],
        2 => [
            "nom" => "Mari ly", "matricule" => "1200",
            "departement" => ["code" => "1234", "nom" => "Informatique"],
            "subordonnee" => []
        ],
    ];
    return $Employes;
}



//2 liste departement sans doublons

function listeDepartementsSansDoublons($employes)
{
    $departements = [];

    foreach ($employes as $employe) {
        $code = $employe["departement"]["code"];

      
        if (!isset($departements[$code])) {
            $departements[$code] = $employe["departement"];
        }
    }

    return array_values($departements);
}


$liste = listeDepartementsSansDoublons($employes);

print_r($liste);

?>
