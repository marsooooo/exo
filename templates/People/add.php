<div class="people form content">
    <h1>Ajouter une personne</h1>
    
    <?= $this->Form->create($person) ?>
    <fieldset>
        <?php
            echo $this->Form->control('lastname', [
                'label' => 'Nom',
                'required' => true,
            ]);
            echo $this->Form->control('name', [
                'label' => 'Prénom',
                'required' => true,
            ]);
            echo $this->Form->control('birth', [
                'label' => 'Date de naissance',
                'type' => 'date',
            ]);
            echo $this->Form->control('bio', [
                'label' => 'Biographie',
                'type' => 'textarea',
                'rows' => 4,
            ]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Enregistrer')) ?>
    <?= $this->Form->end() ?>
    
    <?= $this->Html->link('Retour à la liste', ['action' => 'index']) ?>
</div>
