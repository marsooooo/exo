<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Person extends Entity
{
    protected array $_accessible = [
        'lastname' => true,
        'name' => true,
        'bio' => true,
        'birth' => true,
        'created' => true,
        'modified' => true,
    ];
}
