<?php

use think\migration\Migrator;
use think\migration\db\Column;

class QmScanUpdate extends Migrator
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-abstractmigration-class
     *
     * The following commands can be used in this method and Phinx will
     * automatically reverse them when rolling back:
     *
     *    createTable
     *    renameTable
     *    addColumn
     *    renameColumn
     *    addIndex
     *    addForeignKey
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change()
    {
        $this->table('scan')
        ->addColumn('ip', 'string', ['limit'=>32,'null'=>false,'comment' => '客户ip'])
        ->addColumn('device', 'string', ['limit'=>100,'null'=>false,'comment' => '设备'])
        ->update();
    }
}
