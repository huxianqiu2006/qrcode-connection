<?php
// +----------------------------------------------------------------------
// | 应用设置
// +----------------------------------------------------------------------

use think\facade\Env;

return [
    // 应用地址
    'app_host'         => Env::get('app.host', ''),
    // 应用的命名空间
    'app_namespace'    => '',
    // 是否启用路由
    'with_route'       => true,
    // 是否启用事件
    'with_event'       => true,
    // 默认应用
    'default_app'      => 'index',
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',

    // 应用映射（自动多应用模式有效）
    'app_map'          => [],
    // 域名绑定（自动多应用模式有效）
    'domain_bind'      => [],
    // 禁止URL访问的应用列表（自动多应用模式有效）
    'deny_app_list'    => [],

    // 异常页面的模板文件
    'exception_tmpl'   => app()->getThinkPath() . 'tpl/think_exception.tpl',

    // 错误显示信息,非调试模式有效
    'error_message'    => '页面错误！请稍后再试～',
    // 显示错误信息
    'show_error_msg'   => true,
    'url_model'=>1,
    'site_config' =>[
        'account_levels'=>[
          ['id'=>1,'name'=>'普通订阅号'],
          ['id'=>2,'name'=>'普通服务号'],
          ['id'=>3,'name'=>'认证订阅号'],
          ['id'=>4,'name'=>'认证服务号'],
        ],
        'menus'=>[
          [
            'key'=>'platform',
            'name' => '平台',
            'isModule'=>true
          ],
          [
            'key'=>'account',
            'name' => '公众号',
            'isModule'=>true
          ],
          [
            'key'=>'user',
            'name' => '管理员',
            'isModule'=>true
          ],
          [
            'key'=>'setting',
            'name' => '系统设置',
            'isModule'=>false
          ]
        ],
      'host'=>'thinkphp-6.test'
    ],
    'pagesize'=>10,
    'qrcode_encrypt_iv'=>'asdfasdfasdfasdf',
    'qrcode_encrypt_key'=>'asdfasdfasdfasdf',
];
