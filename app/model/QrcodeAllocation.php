<?php
namespace app\model;

use think\Model;

class QrcodeAllocation extends Model
{
    protected $autoWriteTimestamp = true;
    protected $createTime = 'created_at';
    protected $updateTime = 'updated_at';
    protected $type = ['created_at' => 'integer','updated_at'=>'integer'];
    
}