<?php
require 'inc.php';

if (!est_connecte()) {
    entete('Détail commande');
    echo '<p class="err">Connectez-vous pour voir le détail d\'une commande.</p>';
    pied();
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$c  = db();

// ✅ Requête préparée + CONTRÔLE D'AUTORISATION explicite (fix de l'IDOR,
//    OWASP Top 10:2025 - A01 Broken Access Control) : la commande n'est
//    affichée que si elle appartient à l'utilisateur connecté, ou si
//    celui-ci est admin. Être authentifié ne suffit plus : il faut aussi
//    être propriétaire de LA ressource précise demandée.
$st = mysqli_prepare($c, "SELECT id, username, produit, adresse_livraison, carte_masquee, statut FROM commandes WHERE id = ?");
mysqli_stmt_bind_param($st, 'i', $id);
mysqli_stmt_execute($st);
$cmd = mysqli_fetch_assoc(mysqli_stmt_get_result($st));

$refuse = $cmd && $cmd['username'] !== $_SESSION['user'] && !est_admin();

entete('Détail commande');
?>
<h1>Détail de la commande</h1>
<?php if (!$cmd): ?>
  <p class="err">Commande introuvable.</p>
<?php elseif ($refuse): ?>
  <?php http_response_code(403); ?>
  <p class="err">Accès refusé : cette commande ne vous appartient pas.</p>
<?php else: ?>
  <table>
    <tr><th>Commande</th><td>#<?= (int)$cmd['id'] ?></td></tr>
    <tr><th>Client</th><td><?= htmlspecialchars($cmd['username']) ?></td></tr>
    <tr><th>Produit</th><td><?= htmlspecialchars($cmd['produit']) ?></td></tr>
    <tr><th>Adresse de livraison</th><td><?= htmlspecialchars($cmd['adresse_livraison']) ?></td></tr>
    <tr><th>Carte (masquée)</th><td><?= htmlspecialchars($cmd['carte_masquee']) ?></td></tr>
    <tr><th>Statut</th><td><?= htmlspecialchars($cmd['statut']) ?></td></tr>
  </table>
<?php endif; ?>
<p><a href="commandes.php">&larr; Retour à mes commandes</a></p>
<?php pied(); ?>
