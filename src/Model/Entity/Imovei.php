<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Imovei Entity
 *
 * @property int $id
 * @property string $nome
 * @property string $endereco
 * @property string|null $descricao
 * @property bool|null $ocupado
 * @property int|null $pessoa_id
 * @property \Cake\I18n\FrozenTime|null $criado
 * @property \Cake\I18n\FrozenTime|null $modificado
 *
 * @property \App\Model\Entity\Pessoa $pessoa
 */
class Imovei extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'nome' => true,
        'endereco' => true,
        'descricao' => true,
        'ocupado' => true,
        'pessoa_id' => true,
        'criado' => true,
        'modificado' => true,
        'pessoa' => true,
    ];
}
