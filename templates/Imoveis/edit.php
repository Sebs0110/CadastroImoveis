<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Imovei $imovei
 * @var string[]|\Cake\Collection\CollectionInterface $pessoas
 */
?>
<div class="imoveis form content">
    <h1 class="page-title">Editar Imóvel</h1>
    
    <?= $this->Form->create($imovei) ?>
    <fieldset>
        <div class="form-group">
            <?= $this->Form->label('nome', 'Nome do Imóvel') ?>
            <?= $this->Form->control('nome', ['label' => false, 'placeholder' => 'Ex: Casa na Praia']) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->label('endereco', 'Endereço') ?>
            <?= $this->Form->control('endereco', ['label' => false, 'placeholder' => 'Ex: Rua das Flores, 123, Apt 456, São Paulo - SP']) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->label('descricao', 'Descrição') ?>
            <?= $this->Form->control('descricao', ['label' => false, 'type' => 'textarea', 'placeholder' => 'Descreva características, amenidades, etc.']) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->label('ocupado', 'Status') ?>
            <?= $this->Form->control('ocupado', ['label' => false, 'type' => 'checkbox', 'hiddenField' => true]) ?>
            <small>Marque se o imóvel está ocupado</small>
        </div>
        
        <div class="form-group">
            <?= $this->Form->label('pessoa_id', 'Proprietário') ?>
            <?= $this->Form->control('pessoa_id', ['label' => false, 'options' => $pessoas, 'empty' => '-- Selecione um proprietário --']) ?>
        </div>
    </fieldset>
    
    <div class="form-actions">
        <?= $this->Form->button('💾 Salvar Alterações', ['type' => 'submit']) ?>
        <?= $this->Html->link('❌ Cancelar', ['action' => 'index'], ['class' => 'button']) ?>
        <?= $this->Form->postLink('🗑️ Deletar', ['action' => 'delete', $imovei->id], ['confirm' => 'Tem certeza que deseja deletar este imóvel?', 'class' => 'button delete']) ?>
    </div>
    <?= $this->Form->end() ?>
</div>
