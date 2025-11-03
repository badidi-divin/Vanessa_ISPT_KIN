<?php
session_start();

// Export Excel
if (isset($_GET['export5'])) {
    header('Location: presence_export.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord | Collège Père Damien</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar {
            margin-bottom: 30px;
        }

        .dashboard-header {
            text-align: center;
            margin-top: 100px;
            margin-bottom: 40px;
            color: #343a40;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .dashboard-header p {
            font-size: 1.2rem;
            color: #6c757d;
        }

        .card-stats {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card-stats h3 {
            font-size: 2.5rem;
            color: #007bff;
        }

        .card-stats p {
            font-size: 1rem;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">COLLEGE PERE DAMIEN</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="tableau-de-bord.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="personnel.php">Personnel</a></li>
                <li class="nav-item"><a class="nav-link active" href="presence.php">Présence</a></li>
                <li class="nav-item"><a class="nav-link" href="salaire.php">Salaire</a></li>
            </ul>
            <a class="btn btn-outline-light" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)
            </a>
        </div>
    </div>
</nav>

    <?php
    require_once("../bdd/connexion.php");
    require_once('../model/selection_presence.php');
    ?>

    <div class="container">
        <h1 class="main-title">Gestion des Prestations de Services</h1>

        <!-- Formulaire de recherche -->
        <div class="panel-custom">
            <form method="get" class="form-inline text-center">
                <div class="form-group mr-3 mb-2">
                    <label for="mot1" class="mr-2">Matricule :</label>
                    <input type="text" name="mot1" id="mot1" class="form-control" placeholder="Entrez le matricule" value="<?php echo isset($mot1) ? htmlspecialchars($mot1) : ''; ?>">
                </div>
                <div class="btn-group mb-2 ml-2">
                    <button type="submit" class="btn btn-success">Rechercher</button>
                    <a href="ajout-Presence.php" class="btn btn-primary">Ajouter</a>
                    <a href="imprimer-presence.php" class="btn btn-danger">Imprimer</a>
                    <button type="submit" name="export5" class="btn btn-warning">Exporter</button>
                </div>
            </form>
        </div>

        <!-- Tableau des présences -->
        <div class="panel-custom">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nombre de Prestations</th>
                            <th>Mois</th>
                            <th>Année</th>
                            <th>Date d'enregistrement</th>
                            <th>Observation</th>
                            <th colspan="2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['matr_enseignant']); ?></td>
                                <td><?= htmlspecialchars($et['nbre_prest']); ?></td>
                                <td><?= htmlspecialchars($et['mois']); ?></td>
                                <td><?= htmlspecialchars($et['annee']); ?></td>
                                <td><?= htmlspecialchars($et['date_enreg']); ?></td>
                                <td><?= htmlspecialchars($et['obsr']); ?></td>
                                <td>
                                    <a href="editer-presence.php?id=<?= $et['id']; ?>" class="btn btn-primary btn-sm">Éditer</a>
                                </td>
                                <td>
                                    <a href="../model/supprimer-presence.php?id=<?= $et['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette présence ?');">Supprimer</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr><td colspan="8">Aucune présence trouvée.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
