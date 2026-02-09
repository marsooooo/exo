<?php
declare(strict_types=1);

namespace App\Controller;

class PeopleController extends AppController
{
    public function index()
    {
        $people = $this->paginate($this->People->find());
        $this->set(compact('people'));
    }

    public function view($id = null)
    {
        $person = $this->People->findById($id)->firstOrFail();
        $this->set(compact('person'));
    }

    public function add()
    {
        $person = $this->People->newEmptyEntity();
        if ($this->getRequest()->is('post')) {
            $person = $this->People->patchEntity($person, $this->getRequest()->getData());
            if ($this->People->save($person)) {
                $this->Flash->success('La personne a été créée.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Erreur lors de la création.');
        }
        $this->set(compact('person'));
    }
}
