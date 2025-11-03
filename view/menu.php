<style>
.sidebar {
    background-color:rgb(21, 27, 33); /* bleu foncé */
    padding: 20px;
    height: 100vh;
    width: 250px;
    color: #ffffff;
}

.sidebar h4 {
    color: #f0f0f0;
    border-bottom: 1px solid #3c4a5a;
    padding-bottom: 10px;
}

.sidebar .nav-link {
    color: #d1d1d1;
    margin-bottom: 10px;
    transition: background-color 0.3s, color 0.3s;
    border-radius: 4px;
}

.sidebar .nav-link:hover {
    background-color: #32485c;
    color: #ffffff;
}

.sidebar .nav-link.active {
    background-color: #007bff;
    color: #ffffff;
    font-weight: bold;
}

.sidebar .nav-link i {
    margin-right: 8px;
}
</style>
<?php
$pageActive = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h4 class="text-white mb-4 text-center">GESTION DE SALLES D'EXAMENS</h4>
    <ul class="nav nav-pills flex-column">
        <li>
            <a href="tableau-de-bord.php" class="nav-link <?= $pageActive === 'tableau-de-bord.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i> Accueil
            </a>
        </li>
        <li>
            <a href="categorie.php" class="nav-link <?= $pageActive === 'categorie.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Salles
            </a>
        </li>
        <li>
            <a href="personnel.php" class="nav-link <?= $pageActive === 'personnel.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Etudiant(Enrôlés)
            </a>
        </li>
        <li>
            <a href="prime.php" class="nav-link <?= $pageActive === 'prime.php' ? 'active' : '' ?>">
                <i class="bi bi-cash-stack"></i> Affectation Locales Examens
            </a>
        </li>
    </ul>
    <a class="nav-link" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)
    </a>
</div>
