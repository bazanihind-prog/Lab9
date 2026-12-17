<?php
require 'inc.php';

if (!est_connecte()) {
    entete('Mes commandes');
    echo '<p class="err">Connectez-vous pour voir vos commandes.</p>';
    pied();
    exit;
}

$c = db();
$u = mysqli_real_escape_string($c, $_SESSION['user']);
$res = mysqli_query($c, "SELECT id, produit, statut FROM commandes WHERE username = '$u'");

entete('Mes commandes');
?>
<h1>Mes commandes</h1>
<p>Cliquez sur une commande pour voir son détail.</p>
<table>
  <tr><th>Commande</th><th>Produit</th><th>Statut</th></tr>
  <?php while ($r = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><a href="commande.php?id=<?= (int)$r['id'] ?>">#<?= (int)$r['id'] ?></a></td>
      <td><?= htmlspecialchars($r['produit']) ?></td>
      <td><?= htmlspecialchars($r['statut']) ?></td>
    </tr>
  <?php endwhile; ?>
</table>
<?php pied(); ?>
