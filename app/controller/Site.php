<?php
namespace app\controller;
use app\BaseController;
use think\facade\Db;
use app\model\User;
use think\facade\Cookie;
use think\facade\Session;
use think\captcha\facade\Captcha;
use think\facade\Config;
use think\facade\Request;
class Site extends BaseController
{

    public function init()
    {
        $siteConfig=Config::get('app.site_config');
        $data=['config'=>$siteConfig];
        $site_info=[
            'scheme'=>Request::scheme()
        ];
        $data['site_info']=$site_info;
        if (Session::get('user_id')){
            $user=Db::name('user')->where('id',Session::get('user_id'))->find();
            $data['user']=$user;
        }
        return response_data(['error_no'=>0,'message'=>'','data'=>$data,'error_code'=>'','@app'=>'']);
    }


    public function hello($name = 'ThinkPHP8')
    {
        return password_hash('123456', PASSWORD_DEFAULT).'hello,' . $name;
    }

    public function logout(){
        Session::delete('user_id');
        return json(['errorNo'=>0,'message'=>'退出登录成功','data'=>[],'errorCode'=>'','@app'=>'']);
    }

    public function captcha(){
        $captcha=\think\captcha\facade\Captcha::create();
        return json(['errorNo' => -1, 'data' => ['captcha' => $captcha],'message' => '']);
    }

    public function login()
    {
        $username = trim((string) input('post.username', ''));
        $password = (string) input('post.password', '');
        $captcha  = trim((string) input('post.captcha', ''));
        $remember = (int) input('post.remember', 0) === 1;

        if ($username === '' || $password === '' || $captcha === '') {
            return json(['errorNo' => -1, 'message' => '请填写用户名、密码和验证码']);
        }

        if (!Captcha::check($captcha)) {
            return json(['errorNo' => -1, 'message' => '验证码错误或已过期'.$captcha.'----'.$_COOKIE['PHPSESSID']]);
        }

        $user = Db::name('user')->where('user_name', $username)->find();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return json(['errorNo' => -1, 'message' => '用户名或密码错误']);
        }

        Session::set('user_id', (int) $user['id']);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = time() + 7 * 24 * 60 * 60;

            Db::name('user')->where('id', $user['id'])->update([
                'remember_token_hash' => hash('sha256', $token),
                'remember_expires_at' => $expiresAt,
            ]);

            Cookie::set('remember_token', $user['id'] . ':' . $token, [
                'expire'   => 7 * 24 * 60 * 60,
                'httponly' => true,
                'secure'   => request()->isSsl(),
                'samesite' => 'Lax',
            ]);
        } else {
            Db::name('user')->where('id', $user['id'])->update([
                'remember_token_hash' => null,
                'remember_expires_at' => null,
            ]);
            Cookie::delete('remember_token');
        }

        return json(['errorNo' => 0, 'data'=>['user'=>$user],'message' => '登录成功']);
    }


public function checklogin()
{
    if (Session::has('user_id')) {
        return json(['errorNo' => 0, 'errorCode'=>'logined','message' => '已登录']);
    }

    $value = Cookie::get('remember_token');
    if (!is_string($value) || !str_contains($value, ':')) {
        return json(['errorNo' => -1, 'message' => '未登录']);
    }

    [$userId, $token] = explode(':', $value, 2);

    if (!ctype_digit($userId) || $token === '') {
        Cookie::delete('remember_token');
        return json(['errorNo' => -1, 'message' => '未登录']);
    }

    $user = Db::name('user')->where('id', (int) $userId)->find();

    if (
        !$user
        || empty($user['remember_token_hash'])
        || empty($user['remember_expires_at'])
        || (int) $user['remember_expires_at'] < time()
        || !hash_equals($user['remember_token_hash'], hash('sha256', $token))
    ) {
        Cookie::delete('remember_token');
        return json(['errorNo' => -1, 'message' => '未登录']);
    }

    Session::set('user_id', (int) $user['id']);

    return json(['errorNo' => 0, 'message' => '已自动登录']);
}
}

