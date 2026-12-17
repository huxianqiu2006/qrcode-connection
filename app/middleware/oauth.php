<?php
declare (strict_types = 1);

namespace app\middleware;
use app\model\Account;
use think\facade\Session;
class CorsMiddleware
{
    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next)
    {
        $response = $next($request);
        if (strpos($request->route(),'mobile.')!==false&&$request->route()!='mobile.scan/index'&&$request->param('aid')&&!Session::has('oauth_openid')){
            $_SESSION['dest_url'] = urlencode($request->url());
            $app_id=Session::get('app_id');
            $app_secret=Session::get('app_secret');
            $callback='/mobile.auth/oauth';
            $response->redirect('/mobile.auth/oauth');
            $state='';
            $wx_oauth_url="https://open.weixin.qq.com/connect/oauth2/authorize?appid={$app_id}&redirect_uri={$callback}&response_type=code&scope=snsapi_base&state={$state}#wechat_redirect";
            $response->redirect($wx_oauth_url);
        }
        return $response;
    }
}
