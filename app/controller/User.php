<?php
namespace app\controller;

use app\BaseController;
use think\facade\Db;
class User extends BaseController
{
    public function index(){
        //$where1=['or',['{{%user}}.id'=>Yii::$app->user->id]];
        // if (Yii::$app->user->identity->role_level==Yii::$app->params['userAgentRoleLevel']){
        //     $where2=['and',['>','{{%user}}.role_level',Yii::$app->user->identity->role_level],['or',['{{%user}}.agent_id'=>Yii::$app->user->identity->id],['{{%user}}.agent_id'=>0]]];
        // }else{
        //     $where2=['>','{{%user}}.role_level',Yii::$app->user->identity->role_level];
        // }
        // $where1[]=$where2;
        //$where[]=$where1;
        $userDataPagination=Db::name('user')->paginate(10);
        return json(['errorNo' => 0,'errorCode'=>'success', 'data'=>$userDataPagination,'message' => '登录成功']);
    }
}
