<?php
require 'inc.php';

if (!est_connecte()) {
    entete('Détail commande');
    echo '<p class="err">Connectez-vous pour voir le détail d\'une commande.</p>';
    pied();
    exit;
}

$id = (int)($_GET['id'] ?? 0);

// ⚠️ VULNÉRABLE (OWASP Top 10:2025 - A01 Broken Access Control / IDOR) :
//    on vérifie seulement que l'utilisateur est CONNECTÉ, jamais que la
//    commande "id" lui appartient. N'importe quel compte peut lire la
//    commande de n'importe quel autre client en changeant juste l'id
//    dans l'URL (ex. commande.php?id=1, puis ?id=2, ?id=3...).
$c   = db();
$res = mysqli_query($c, "SELECT id, username, produit, adresse_livraison, carte_masquee, statut FROM commandes WHERE id = $id");
$cmd = $res ? mysqli_fetch_assoc($res) : null;

entete('Détail commande');
?>
<h1>Détail de la commande</h1>
<?php if (!$cmd): ?>
  <p class="err">Commande introuvable.</p>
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
