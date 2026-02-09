<div class="people view content">
    <h1><?= h($person->name) ?> <?= h($person->lastname) ?></h1>
    
    <dl>
        <dt>Nom</dt>
        <dd><?= h($person->lastname) ?></dd>
        
        <dt>Prénom</dt>
        <dd><?= h($person->name) ?></dd>
        
        <dt>Date de naissance</dt>
        <dd>
            <?php if ($person->birth): ?>
                <?= $person->birth->format('d/m/Y') ?>
            <?php else: ?>
                Non renseignée
            <?php endif; ?>
        </dd>
        
        <dt>Biographie</dt>
        <dd>
            <?php if ($person->bio): ?>
                <?= nl2br(h($person->bio)) ?>
            <?php else: ?>
                Non renseignée
            <?php endif; ?>
        </dd>
        
        <dt>Créé le</dt>
        <dd><?= $person->created->format('d/m/Y H:i') ?></dd>
        
        <dt>Modifié le</dt>
        <dd><?= $person->modified->format('d/m/Y H:i') ?></dd>
    </dl>
    
    <div class="actions">
        <?= $this->Html->link('Retour à la liste', ['action' => 'index']) ?>
    </div>
</div>
