<?php
namespace tests;

use Override;
use SplFixedArray;
use \think\App;
use \think\Request;
use \think\Http;
require_once    __DIR__. '/TestsTestCase.php';
class SiteControllerTest extends TestsTestCase
{

    public function testLogin()
    {
        
        try{
            $captchaResponse=curl_request('http://thinkphp-6.test/site/captcha',['method'=>'post','cookie_file'=>'cookie.txt']);
        }catch (Throwable $e){
            throw new RuntimeException('cURL 请求失败：' . var_export($e,true));
        }
        $code=json_decode($captchaResponse['body'],true)['data']['captcha']['code'];
        $response=curl_request('http://thinkphp-6.test/site/login',['method'=>'post','data'=>['username'=>'admin','password'=>'123456','captcha'=>$code],'cookie_file'=>'cookie.txt']);
        
        $message=json_decode($response['body'],true)['message'];
        $this->assertEquals($message,'登录成功');

    }
}