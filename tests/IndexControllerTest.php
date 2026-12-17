<?php
namespace tests;
use \think\App;
use \think\Request;
require_once    __DIR__. '/TestsTestCase.php';
class IndexControllerTest extends TestsTestCase
{
    public function testExample()
    {
        $request=$this->app->request;
        $request->url('/index/index');
        $response=$this->app->http->run($request);
        $this->assertEquals(200, $response->getCode());
        $this->app->http->end($response);
    }

    
}