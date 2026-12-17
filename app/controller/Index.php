<?php

namespace app\controller;

use app\BaseController;
use think\facade\Db;

class Index extends BaseController
{

    public function index()
    {
        Db::name('account')->where('id', 1)->update(['name' => 'thinkphp8']);
        return '<style>*{ padding: 0; margin: 0; }</style>1111111111111111';
    }

    public function hello($name = 'ThinkPHP8')
    {
        return 'hello,' . $name;
    }

}
