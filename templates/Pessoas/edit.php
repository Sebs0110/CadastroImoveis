<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Pessoa $pessoa
 */
?>
<div class="pessoas form content">
    <h1 class="page-title">Editar Pessoa</h1>
    
    <?= $this->Form->create($pessoa) ?>
    <fieldset>
        <div class="form-group">
            <?= $this->Form->label('nome', 'Nome') ?>
            <?= $this->Form->control('nome', ['label' => false, 'placeholder' => 'Ex: João da Silva']) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->label('telefone', 'Telefone') ?>
            <?= $this->Form->control('telefone', ['label' => false, 'placeholder' => 'Ex: (11) 98765-4321']) ?>
        </div>
        
        <div class="form-group">
            <?= $this->Form->label('email', 'Email') ?>
            <?= $this->Form->control('email', ['label' => false, 'type' => 'email', 'placeholder' => 'Ex: joao@example.com']) ?>
        </div>
    </fieldset>
    
    <div class="form-actions">
        <?= $this->Form->button('💾 Salvar Alterações', ['type' => 'submit']) ?>
        <?= $this->Html->link('❌ Cancelar', ['action' => 'index'], ['class' => 'button']) ?>
        <?= $this->Form->postLink('🗑️ Deletar', ['action' => 'delete', $pessoa->id], ['confirm' => 'Tem certeza que deseja deletar esta pessoa?', 'class' => 'button delete']) ?>
    </div>
    <?= $this->Form->end() ?>
</div>
