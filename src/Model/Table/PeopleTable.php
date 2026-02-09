<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class PeopleTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('people');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
        
        $schema = $this->getSchema();
        $schema->setColumnType('lastname', 'string');
        $schema->setColumnType('name', 'string');
        $schema->setColumnType('bio', 'text');
        $schema->setColumnType('birth', 'date');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('lastname')
            ->maxLength('lastname', 255)
            ->requirePresence('lastname', 'create')
            ->notEmptyString('lastname');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('bio')
            ->allowEmptyString('bio');

        $validator
            ->date('birth')
            ->allowEmptyDate('birth');

        return $validator;
    }
}
