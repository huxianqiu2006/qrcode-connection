<?php
namespace app\controller;

use app\BaseController;
use think\facade\Db;
use think\Request;
use app\model\Activity as ActivityModel;
class Activity extends BaseController
{
    public function index(){
        $activitys=Db::name('activity')->paginate(10);
        return json(['errorNo'=>0,'errorCode'=>'','data'=>['activitys'=>$activitys]]);
    }

    public function modify(Request $request){
        $act_id=$request->get('id');
        $activity=Db::name('activity')->where('id',$act_id)->find();
        return json(['errorNo'=>0,'errorCode'=>'','data'=>['activity'=>$activity]]);
    }

    public function add(Request $request){
        $post=$request->post('Activity');
        // 启动事务
        Db::startTrans();
        try {
            Db::name('activity')->where('id',$post['id'])->update($post);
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

