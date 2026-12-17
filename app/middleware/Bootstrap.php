<?php
declare (strict_types = 1);

namespace app\middleware;
use think\facade\Session;
use app\model\Account;
class Bootstrap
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
        app()->debug(true);
        if (strpos($request->pathinfo(),'mobile.')!==false){
            return $response = $next($request);
        }
        if (!in_array($request->pathinfo(),array('site/login','site/init','site/checklogin','site/captcha'))){
           if (!Session::get('user_id')){
                return json(['errorNo'=>2,'message'=>'退出登录成功'.$request->pathinfo().var_export(Session::all(),true),'data'=>[],'errorCode'=>'no login','@app'=>'']);
           }
        }
        if ($request->param('aid')){
            Session::set('aid',$request->param('aid'));
        }
        if (Session::has('aid')){
            $account=Account::where('id',Session::has('aid'))->find();
            Session::set('account.name',$account['name']);
            Session::set('account.app_id',$account['app_id']);
            Session::set('account.app_secret',$account['app_secret']);
        }
        return $response = $next($request);;
    }
}
