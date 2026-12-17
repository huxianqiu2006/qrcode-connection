<?php
namespace app\controller;

use app\BaseController;
use think\facade\Db;
use think\facade\App;
use think\facade\Config;
use think\Request;
use app\model\QrcodeAllocation as QrcodeAllocationModel;
class QrcodeAllocation extends BaseController
{
    public function index(){
        $qrcode_allocations=Db::name('qrcode_allocation')->order('id','desc')->paginate(10)->toArray();
        return response_data(['error_no'=>0,'error_code'=>'','data'=>['qrcode_allocations'=>$qrcode_allocations]]);
    }

    public function qrcodeList(){
        $request=app('request');
        $qrcode_allocation=Db::name('qrcode_allocation')->where('id',$request->get('id'))->find();
        $activity=Db::name('activity')->where('id',$qrcode_allocation['act_id'])->find();
        $account=Db::name('account')->where('id',$activity['aid'])->find();
        $page=$request->get('page')?$request->get('page'):1;
        $pagesize=config('app.pagesize');
        $total=$qrcode_allocation['number'];
        if ($total>($page-1)*$pagesize){
            $start=($page-1)*$pagesize+1;
            if ($total>=$page*$pagesize){
                $length=$pagesize;
            }else{
                $length=$total-(($page-1)*$pagesize+1)+1;
            }
        }else{
            $start=floor($total / $pagesize) * $pagesize + 1;
            $length=$total-$start+1;
        }
        $qrcodes=[];
        for($i=$start;$i<$start+$length;$i++){
            $qrcodes[]=[
                'number'=>$i,
                'number_encrypt'=>\Encrypt::encrypt($i,$account['id']),
                'created_at'=>$qrcode_allocation['created_at']
            ];
        }
        $data=compact('qrcode_allocation','total','page','qrcodes','start','length');
        return response_data(0,'success',$data);
    }

    public function edit(Request $request){
        $act_id=$request->get('act_id');
        $id=$request->get('id');
        $activity=Db::name('activity')->where('id',$act_id)->find();
        $account=Db::name('account')->where('id',$activity['aid'])->find();
        $last_qrcode_allocation=Db::name('qrcode_allocation')->where('aid',$account['id'])->order('start_number','desc')->find();
        $data=compact(
            'activity',
            'account',
            'last_qrcode_allocation'
        );
        if ($id){
            $qrcode_allocation=Db::name('qrcode_allocation')->where('id',$id)->find();
            $data['qrcode_allocation']=$qrcode_allocation;
        }
        return response_data(['error_no'=>0,'error_code'=>'','data'=>$data]);
    }

    public function save(Request $request){
        $post=$request->post('qrcode_allocation');
        $model=new QrcodeAllocationModel($post);
        $where_exists=[
            ['start_number','<=',$post['start_number']],
            ['end_number','>=',$post['start_number']],
        ];
        $exists=Db::name('qrcode_allocation')->where($where_exists)->find();
        if ($exists){
            return response_data(['error_no'=>-1,'error_code'=>'','message'=>'码段已存在'. Db::getLastSql()]);
        }
        // 启动事务
        Db::startTrans();
        try {
            $model->save();
            // 提交事务
            Db::commit();
            return response_data(['error_no'=>0,'error_code'=>'','message'=>Db::getLastSql()]);
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return response_data(['error_no'=>-1,'error_code'=>'','message'=>var_export($e,true)]);
        }
    }

    public function resetQrcode(){
        
    }

    public function showQrcode(){
        
    }

    
}

