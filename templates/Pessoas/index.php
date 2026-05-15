<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Pessoa> $pessoas
 */
?>
<div class="pessoas index content">
    <h1 class="page-title">Pessoas / Proprietários</h1>
    
    <div class="actions">
        <?= $this->Html->link('➕ Nova Pessoa', ['action' => 'add'], ['class' => 'button']) ?>
        <?= $this->Html->link('🏠 Gerenciar Imóveis', ['controller' => 'Imoveis', 'action' => 'index'], ['class' => 'button']) ?>
    </div>
    
    <?php if (empty($pessoas)): ?>
        <div class="no-items">
            <p>Nenhuma pessoa cadastrada. <?= $this->Html->link('Clique aqui para adicionar uma nova.', ['action' => 'add']) ?></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                        <th><?= $this->Paginator->sort('nome', 'Nome') ?></th>
                        <th><?= $this->Paginator->sort('telefone', 'Telefone') ?></th>
                        <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                        <th><?= $this->Paginator->sort('criado', 'Data de Criação') ?></th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pessoas as $pessoa): ?>
                    <tr>
                        <td><?= $this->Number->format($pessoa->id) ?></td>
                        <td><?= h($pessoa->nome) ?></td>
                        <td><?= h($pessoa->telefone) ?></td>
                        <td><?= h($pessoa->email) ?></td>
                        <td><?= h($pessoa->criado) ?></td>
                        <td class="actions">
                            <?= $this->Html->link('👁️ Ver', ['action' => 'view', $pessoa->id]) ?>
                            <?= $this->Html->link('✏️ Editar', ['action' => 'edit', $pessoa->id]) ?>
                            <?= $this->Form->postLink('🗑️ Deletar', ['action' => 'delete', $pessoa->id], ['confirm' => 'Tem certeza que deseja deletar esta pessoa?']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="paginator">
            <ul class="pagination">
                <?= $this->Paginator->first('⏮️ Primeira') ?>
                <?= $this->Paginator->prev('⏪ Anterior') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('Próxima ⏩') ?>
                <?= $this->Paginator->last('Última ⏭️') ?>
            </ul>
            <p><?= $this->Paginator->counter('Página {{page}} de {{pages}}, mostrando {{current}} registro(s) de {{count}} total') ?></p>
        </div>
    <?php endif; ?>
</div>
