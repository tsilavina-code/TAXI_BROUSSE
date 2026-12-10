<nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= e(url('/admin/users')) ?>">Utilisateurs</a><span aria-hidden="true">/</span><span>Détails</span>
</nav>

<h1>Détail du compte</h1>
<section class="card detail-card">
    <dl class="detail-grid">
        <div><dt>Nom complet</dt><dd><?= e($item['name']) ?></dd></div>
        <div><dt>Téléphone</dt><dd><?= e($item['phone'] ?: 'Non renseigné') ?></dd></div>
        <div><dt>Adresse e-mail</dt><dd><?= e($item['email']) ?></dd></div>
        <div><dt>Rôle</dt><dd><span class="badge"><?= e(role_label($item['role'])) ?></span></dd></div>
        <div><dt>Compte créé le</dt><dd><?= e($item['created_at']) ?></dd></div>
        <div><dt>Dernière mise à jour</dt><dd><?= e($item['updated_at']) ?></dd></div>
    </dl>
</section>

<p><a class="btn btn-secondary" href="<?= e(url('/admin/users')) ?>">Retour à la liste des utilisateurs</a></p>
