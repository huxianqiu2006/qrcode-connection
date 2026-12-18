<?php
namespace app\controller;

use app\BaseController;
use think\facade\Db;
use think\Request;
use app\model\Account as AccountModel;
class Account extends BaseController
{
    public function index(){
        $accounts=Db::name('account')->paginate(10);
        return json(['errorNo'=>0,'errorCode'=>'','data'=>['accounts'=>$accounts]]);
    }

    public function modify(Request $request){
        $account_id=$request->get('accountId');
        $account=Db::name('account')->where('id',$account_id)->find();
        return json(['errorNo'=>0,'errorCode'=>'','data'=>['account'=>$account]]);
    }

    public function add(Request $request){
        $post=$request->post('Account');
        // 启动事务
        Db::startTrans();
        try {
            Db::name('account')->where('id',$post['id'])->update($post);
            // 提交事务
            Db::commit();
            return json(['errorNo'=>0,'errorCode'=>'']);
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return json(['errorNo'=>-1,'errorCode'=>'','message'=>var_export($e,true)]);
        }
    }

    public function delete(Request $request){
        $account_id=$request->get('accountId');
        // 启动事务
        Db::startTrans();
        try {
            Db::name('account')->where('id',$account_id)->delete();
            // 提交事务
            Db::commit();
            return json(['errorNo'=>0,'errorCode'=>'']);
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return json(['errorNo'=>-1,'errorCode'=>'','message'=>var_export($e,true)]);
        }
    }

    
}

