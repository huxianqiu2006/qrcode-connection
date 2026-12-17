<?php

use think\migration\Migrator;
use think\migration\db\Column;

class QmScan extends Migrator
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
    public function up(){


    }

    public function down(){
        
    }

    public function change()
    {
        $this->table('scan')
        ->addColumn('aid', 'integer', ['default'=>0,'comment' => '账号id'])
        ->addColumn('uid', 'integer', ['default'=>0,'comment' => '客户id'])
        ->addColumn('act_id', 'integer', ['default'=>0,'comment' => '活动id'])
        ->addColumn('oauth_openid', 'string', ['limit'=>30,'null'=>false,'comment' => 'oauth获取openid'])
        ->addColumn('openid', 'string', ['limit'=>30,'null'=>false,'comment' => '本账号获取的openid'])
        ->addColumn('created_at', 'datetime')
        ->addColumn('updated_at', 'datetime', ['null' => true])
        ->create();
    }

}
