<?php
session_start();
require_once '../bdd/connexion.php'; // Connexion PDO

// Étape 1 : Récupérer tous les étudiants non encore affectés
$etudiants = $pdo->query("
    SELECT * FROM personnels 
    WHERE id NOT IN (SELECT code_etudiant FROM affectation)
    ORDER BY date_embauche ASC, fonction ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Étape 2 : Récupérer les salles avec leur capacité
$salles = $pdo->query("SELECT * FROM categories_agents ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

// Initialisation
$currentSalleIndex = 0;
$salleCount = [];

// Initialiser les compteurs d'occupation par salle
foreach ($salles as $salle) {
    $salleCount[$salle['id']] = 0;
}

foreach ($etudiants as $etudiant) {
    while ($currentSalleIndex < count($salles)) {
        $currentSalle = $salles[$currentSalleIndex];
        $salleId = $currentSalle['id'];
        $capaciteMax = (int)$currentSalle['code_abrege']; // Assurez-vous que ce champ existe en base

        // Vérifie si la salle a encore de la place
        if ($salleCount[$salleId] < $capaciteMax) {
            // Affectation de l'étudiant dans la salle
            $stmt = $pdo->prepare("INSERT INTO affectation (code_etudiant, id_salle) VALUES (?, ?)");
            $stmt->execute([$etudiant['id'], $salleId]);

            $salleCount[$salleId]++;
            break; // Passer à l'étudiant suivant
        } else {
            $currentSalleIndex++; // Passer à la salle suivante
        }
    }
}
?>
<script>
    alert("✅ Affectation automatique terminée avec succès !");
    window.location.href = 'prime.php';
</script>
