<div class="people index content">
    <h1>Liste des personnes</h1>
    
    <?= $this->Html->link('Ajouter une personne', ['action' => 'add'], ['class' => 'button']) ?>
    
    <?php if (empty($people)): ?>
        <p>Aucune personne enregistrée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date de naissance</th>
                    <th>Biographie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($people as $person): ?>
                    <tr>
                        <td><?= h($person->lastname) ?></td>
                        <td><?= h($person->name) ?></td>
                        <td>
                            <?php if ($person->birth): ?>
                                <?= $person->birth->format('d/m/Y') ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= h($person->bio) ?></td>
                        <td>
                            <?= $this->Html->link('Voir', ['action' => 'view', $person->id]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
