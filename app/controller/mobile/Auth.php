<?php
namespace app\controller\mobile;

use app\BaseController;
use think\facade\Db;
use think\facade\Request;
use think\facade\Config;
use think\facade\Session;
use app\model\Customer;
class Auth extends BaseController
{

    public function oauth(){
        return redirect(Session::get('dest_url'));
        $code = Request->param('code');
        $scope = Request->param('scope');
        if (empty($code)){
            exit('请在微信中访问');
        }
        $oauth=\WeixinAccount::getOauthInfo($code);
        Session::set('openid',$openid=$oauth['openid']);
        $customer=Customer::where('openid',$openid)->find();
        if (!$customer){
            $customer_data=[
                'openid'=>$openid,
                'aid'=>Session::get('aid'),
            ];
            $customer=new Customer;
            $customer->save($customer_data);
            Session::set('cid',$customer->cid);
        }
        if ($scope=='snsapi_userinfo'){
            $user_info=\WeixinAccount::getOauthUserInfo($oauth['access_token'], $oauth['openid']);
            $user_info['nickname'] = stripcslashes($user_info['nickname']);
            $user_info['avatar'] = $user_info['headimgurl'];
            $_SESSION['userinfo'] = base64_encode(iserializer($user_info));
            $customer->save([
                'nickname'=>$user_info['nickname'],
                'avatar'=>$user_info['avatar'],
                ]
            );
        }
        return redirect(Session::get('dest_url'));
    }

}

