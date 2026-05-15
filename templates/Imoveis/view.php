<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Imovei $imovei
 */
?>
<div class="imoveis view content">
    <h1 class="page-title"><?= h($imovei->nome) ?></h1>
    
    <div class="actions">
        <?= $this->Html->link('✏️ Editar', ['action' => 'edit', $imovei->id], ['class' => 'button']) ?>
        <?= $this->Form->postLink('🗑️ Deletar', ['action' => 'delete', $imovei->id], ['confirm' => 'Tem certeza que deseja deletar este imóvel?', 'class' => 'button delete']) ?>
        <?= $this->Html->link('📋 Voltar para Lista', ['action' => 'index'], ['class' => 'button']) ?>
    </div>
    
    <div class="view-details">
        <dl>
            <dt>ID</dt>
            <dd><?= $this->Number->format($imovei->id) ?></dd>
            
            <dt>Nome</dt>
            <dd><?= h($imovei->nome) ?></dd>
            
            <dt>Endereço</dt>
            <dd><?= h($imovei->endereco) ?></dd>
            
            <dt>Status</dt>
            <dd>
                <?php if ($imovei->ocupado): ?>
                    <span class="badge badge-danger">Ocupado</span>
                <?php else: ?>
                    <span class="badge badge-success">Disponível</span>
                <?php endif; ?>
            </dd>
            
            <dt>Proprietário</dt>
            <dd>
                <?php if ($imovei->has('pessoa')): ?>
                    <?= $this->Html->link($imovei->pessoa->nome, ['controller' => 'Pessoas', 'action' => 'view', $imovei->pessoa->id]) ?>
                <?php else: ?>
                    <em>Sem proprietário</em>
                <?php endif; ?>
            </dd>
            
            <dt>Data de Criação</dt>
            <dd><?= h($imovei->criado) ?></dd>
            
            <dt>Última Modificação</dt>
            <dd><?= h($imovei->modificado) ?></dd>
        </dl>
        
        <?php if (!empty($imovei->descricao)): ?>
            <div class="related-items">
                <h3>Descrição</h3>
                <p><?= $this->Text->autoParagraph(h($imovei->descricao)); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>
