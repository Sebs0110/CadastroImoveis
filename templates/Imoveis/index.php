<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Imovei> $imoveis
 */
?>
<div class="imoveis index content">
    <h1 class="page-title">Imóveis</h1>
    
    <div class="actions">
        <?= $this->Html->link('➕ Novo Imóvel', ['action' => 'add'], ['class' => 'button']) ?>
        <?= $this->Html->link('👥 Gerenciar Pessoas', ['controller' => 'Pessoas', 'action' => 'index'], ['class' => 'button']) ?>
    </div>
    
    <?php if (empty($imoveis)): ?>
        <div class="no-items">
            <p>Nenhum imóvel cadastrado. <?= $this->Html->link('Clique aqui para adicionar um novo.', ['action' => 'add']) ?></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                        <th><?= $this->Paginator->sort('nome', 'Nome') ?></th>
                        <th><?= $this->Paginator->sort('endereco', 'Endereço') ?></th>
                        <th><?= $this->Paginator->sort('ocupado', 'Status') ?></th>
                        <th><?= $this->Paginator->sort('pessoa_id', 'Proprietário') ?></th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($imoveis as $imovei): ?>
                    <tr>
                        <td><?= $this->Number->format($imovei->id) ?></td>
                        <td><?= h($imovei->nome) ?></td>
                        <td><?= h(substr($imovei->endereco, 0, 50)) ?></td>
                        <td>
                            <?php if ($imovei->ocupado): ?>
                                <span class="badge badge-danger">Ocupado</span>
                            <?php else: ?>
                                <span class="badge badge-success">Disponível</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($imovei->has('pessoa')): ?>
                                <?= $this->Html->link($imovei->pessoa->nome, ['controller' => 'Pessoas', 'action' => 'view', $imovei->pessoa->id]) ?>
                            <?php else: ?>
                                <em>Sem proprietário</em>
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <?= $this->Html->link('👁️ Ver', ['action' => 'view', $imovei->id]) ?>
                            <?= $this->Html->link('✏️ Editar', ['action' => 'edit', $imovei->id]) ?>
                            <?= $this->Form->postLink('🗑️ Deletar', ['action' => 'delete', $imovei->id], ['confirm' => 'Tem certeza que deseja deletar este imóvel?']) ?>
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
