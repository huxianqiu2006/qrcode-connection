<?php
namespace tests;

use \think\App;
use \PHPUnit\Framework\TestCase;

class TestsTestCase extends TestCase
{    
    protected $app;

    protected function setUp(): void
    {
        // 手动初始化 ThinkPHP 应用
        $app = new App();
        $app->http->run();
        $this->app=$app;
    }

    public function tearDown(): void
    {
        parent::tearDown();
        restore_error_handler();
        restore_exception_handler();
    }
}