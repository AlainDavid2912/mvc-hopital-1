<?php
include "../core/Controller.php";
include "../core/Model.php";
include "../app/controllers/MedicamentController.php";
include "../app/models/Medicament.php";

$medicament = new MedicamentController();

$page = $_GET['page'];
if($page == "insererMedoc"){
    $medicament->displayAddMedicament();
} elseif($page == "liste"){
    $medicament->displayMedicament();
} elseif($page == "insert"){
    $medicament->insertMedicament();
}elseif($page == "delete") {
    // Vérifier si un ID est bien présent dans l'URL
    if (isset($_GET['id'])) {
        $medicament->deleteMedicament($_GET['id']);
    } else {
        echo "Erreur : Aucun ID spécifié pour la suppression.";
    }
}

