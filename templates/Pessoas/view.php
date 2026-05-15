<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Pessoa $pessoa
 */
?>
<div class="pessoas view content">
    <h1 class="page-title"><?= h($pessoa->nome) ?></h1>
    
    <div class="actions">
        <?= $this->Html->link('✏️ Editar', ['action' => 'edit', $pessoa->id], ['class' => 'button']) ?>
        <?= $this->Form->postLink('🗑️ Deletar', ['action' => 'delete', $pessoa->id], ['confirm' => 'Tem certeza que deseja deletar esta pessoa?', 'class' => 'button delete']) ?>
        <?= $this->Html->link('👥 Voltar para Lista', ['action' => 'index'], ['class' => 'button']) ?>
    </div>
    
    <div class="view-details">
        <dl>
            <dt>ID</dt>
            <dd><?= $this->Number->format($pessoa->id) ?></dd>
            
            <dt>Nome</dt>
            <dd><?= h($pessoa->nome) ?></dd>
            
            <dt>Telefone</dt>
            <dd><?= h($pessoa->telefone) ?: '<em>Não informado</em>' ?></dd>
            
            <dt>Email</dt>
            <dd><?= h($pessoa->email) ?: '<em>Não informado</em>' ?></dd>
            
            <dt>Data de Criação</dt>
            <dd><?= h($pessoa->criado) ?></dd>
            
            <dt>Última Modificação</dt>
            <dd><?= h($pessoa->modificado) ?></dd>
        </dl>
        
        <?php if (!empty($pessoa->imoveis)): ?>
            <div class="related-items">
                <h3>🏠 Imóveis Vinculados (<?= count($pessoa->imoveis) ?>)</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Endereço</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pessoa->imoveis as $imovei): ?>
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
                                <td class="actions">
                                    <?= $this->Html->link('👁️ Ver', ['controller' => 'Imoveis', 'action' => 'view', $imovei->id]) ?>
                                    <?= $this->Html->link('✏️ Editar', ['controller' => 'Imoveis', 'action' => 'edit', $imovei->id]) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="related-items">
                <p><em>Esta pessoa não possui imóveis vinculados.</em></p>
            </div>
        <?php endif; ?>
    </div>
</div>
