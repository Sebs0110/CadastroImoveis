<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Imoveis Controller
 *
 * @property \App\Model\Table\ImoveisTable $Imoveis
 * @method \App\Model\Entity\Imovei[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ImoveisController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $imoveis = $this->paginate($this->Imoveis->find()->contain(['Pessoas']));

        $this->set(compact('imoveis'));
    }

    /**
     * View method
     *
     * @param string|null $id Imovei id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $imovei = $this->Imoveis->get($id, [
            'contain' => ['Pessoas'],
        ]);

        $this->set(compact('imovei'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $imovei = $this->Imoveis->newEmptyEntity();
        if ($this->request->is('post')) {
            $imovei = $this->Imoveis->patchEntity($imovei, $this->request->getData());
            if ($this->Imoveis->save($imovei)) {
                $this->Flash->success(__('The imovei has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The imovei could not be saved. Please, try again.'));
        }
        $pessoas = $this->Imoveis->Pessoas->find('list', ['limit' => 200])->all();
        $this->set(compact('imovei', 'pessoas'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Imovei id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $imovei = $this->Imoveis->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $imovei = $this->Imoveis->patchEntity($imovei, $this->request->getData());
            if ($this->Imoveis->save($imovei)) {
                $this->Flash->success(__('The imovei has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The imovei could not be saved. Please, try again.'));
        }
        $pessoas = $this->Imoveis->Pessoas->find('list', ['limit' => 200])->all();
        $this->set(compact('imovei', 'pessoas'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Imovei id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $imovei = $this->Imoveis->get($id);
        if ($this->Imoveis->delete($imovei)) {
            $this->Flash->success(__('The imovei has been deleted.'));
        } else {
            $this->Flash->error(__('The imovei could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
