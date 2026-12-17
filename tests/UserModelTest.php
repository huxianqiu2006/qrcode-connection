<?php
declare(strict_types=1);

namespace tests;

use \PHPUnit\Framework\TestCase;
use \think\App;
use \app\model\User;
require_once    __DIR__. '/TestsTestCase.php';

class UserModelTest extends TestsTestCase
{
    protected function setUp(): void
    {
        // 手动初始化 ThinkPHP 应用
        $app = new App();
        $app->http->run();
    }

    public function testFindUser()
    {
        $user = User::find(1);
        $this->assertNotNull($user);
    }
}