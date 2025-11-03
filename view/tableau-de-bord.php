<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_SESSION['nom'])) {
    header('location:../index.php');
    exit();
}

// Statistiques principales
$totalPersonnel = $pdo->query("SELECT COUNT(*) FROM personnels")->fetchColumn();
$totalSalles = $pdo->query("SELECT COUNT(*) FROM categories_agents")->fetchColumn();
$totalAffectations = $pdo->query("SELECT COUNT(*) FROM affectation")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - Gestion des salles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
        }
        .sidebar .nav-link:hover {
            background-color: #c8102e;
        }
        .content {
            margin-left: 260px;
            padding: 30px;
        }
        .card-header {
            background: linear-gradient(to right, #002147, #c8102e);
            color: white;
            font-weight: bold;
            font-size: 1rem;
        }
        .card h3 {
            font-size: 2rem;
            margin: 0;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <?php include 'menu.php'; ?>
</div>

<div class="content">
    <h1 class="mb-3">Bienvenue <?= htmlspecialchars($_SESSION['nom']) ?> 👋</h1>
    <p class="text-muted">Tableau de bord de gestion des salles d'Examen</p>

    <!-- Cartes de statistiques -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-header">👥 Etudiants</div>
                <div class="card-body">
                    <h3><?= $totalPersonnel ?></h3>
                    <p class="text-muted">Etudiants enregistrés</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-header">🏫 Salles</div>
                <div class="card-body">
                    <h3><?= $totalSalles ?></h3>
                    <p class="text-muted">Salles disponibles</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-header">📋 Affectations</div>
                <div class="card-body">
                    <h3><?= $totalAffectations ?></h3>
                    <p class="text-muted">Etudiants affectées</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
