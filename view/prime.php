<?php 
session_start(); 

try {
    $connection = 'mysql:host=localhost;dbname=gestion_remuneration;charset=utf8';
    $pdo = new PDO($connection, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("ERREUR PDO : " . $e->getMessage());
}

// Requête avec recherche
if (!empty($_GET['mot1'])) {
    $id = trim($_GET['mot1']);
    $sql = "SELECT a.*, 
                   p.nom, p.postnom, p.prenom, p.date_embauche, p.fonction, 
                   c.designation 
            FROM affectation a
            JOIN personnels p ON a.code_etudiant = p.id
            JOIN categories_agents c ON a.id_salle = c.id
            WHERE p.nom LIKE :mot 
               OR p.postnom LIKE :mot 
               OR p.prenom LIKE :mot
               OR p.fonction LIKE :mot
            ORDER BY a.date_affectation DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['mot' => "%$id%"]);
} else {
    $sql = "SELECT a.*, 
                   p.nom, p.postnom, p.prenom, p.date_embauche, p.fonction, 
                   c.designation 
            FROM affectation a
            JOIN personnels p ON a.code_etudiant = p.id
            JOIN categories_agents c ON a.id_salle = c.id
            ORDER BY a.date_affectation DESC";
    $stmt = $pdo->query($sql);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des paiements de primes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #c8102e;
            border-radius: 5px;
        }
        .main-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }
        .card-header {
            background: linear-gradient(90deg, #002147, #c8102e);
            color: #fff;
            font-weight: bold;
        }
        h3 {
            color: #c8102e;
        }
        .btn-icon i {
            margin-right: 5px;
        }
        .table th {
            background-color: #dee2e6;
            color: #002147;
        }
        .table td,
        .table th {
            vertical-align: middle;
        }
        .header-bar {
            background-color: white;
            padding: 15px 30px;
            border-bottom: 1px solid #dee2e6;
        }
        .header-bar h5 {
            color: #002147;
            margin: 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <?php include 'menu.php'; ?>

    <div class="main-content">
        <h3 class="mb-4">Affectations Salles</h3>

        <div class="card mb-4">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
                <form method="get" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="mot1" class="form-control" placeholder="Nom, postnom, prénom, fonction..." 
                               value="<?= isset($_GET['mot1']) ? htmlspecialchars($_GET['mot1']) : '' ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success btn-icon">
                            <i class="bi bi-search"></i> Rechercher
                        </button>
                    </div>
                    <div class="col-auto">
                        <a href="imprimer-prime.php" class="btn btn-danger btn-icon">
                            <i class="bi bi-printer"></i> Imprimer
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="affecter.php" class="btn btn-success btn-icon">Affectation</a>
                        <a onclick="return confirm('Etes-vous sûr ?')" href="supprimer.php" class="btn btn-danger">Supprimer</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">Affectation des Etudiants</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Etudiant</th>
                            <th>Salle</th>
                            <th>Date Affectation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($stmt && $stmt->rowCount() > 0): ?>
                            <?php $i = 1; while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td>
                                        <?= htmlspecialchars($row['nom']." ".$row['postnom']." ".$row['prenom']) ?>
                                        (<?= htmlspecialchars($row['date_embauche']) ?>)
                                        (<?= htmlspecialchars($row['fonction']) ?>)
                                    </td>
                                    <td><?= htmlspecialchars($row['designation']) ?></td>
                                    <td><?= htmlspecialchars($row['date_affectation']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucune Affectation</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
