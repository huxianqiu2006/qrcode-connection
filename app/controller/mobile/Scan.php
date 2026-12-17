<?php
namespace app\controller\mobile;

use app\BaseController;
use app\model\Activity;
use app\model\QrcodeAllocation;
use think\facade\Db;
use think\facade\Request;
use think\facade\Config;
use think\facade\Session;
use app\model\Scan as ScanModel;
class Scan extends BaseController
{
    public function index(){
        if (!Request::param('ne')||strlen(Request::param('ne'))!=24){
            return '二维码不存在';
        }
        $qrcode_arr=\Encrypt::decrypt(Request::param('ne'));
        if ($qrcode_arr===false){
            return '二维码不存在';
        }
        list($aid,$number)=$qrcode_arr;
        Session::set('aid',$aid );
        $qrcode_allocation=QrcodeAllocation::where([
            ['start_number','<=',$number],
            ['end_number','>=',$number],
        ])->find();
        if (!$qrcode_allocation){
            return '二维码尚未启用';
        }
        $scan_data=[
            'aid'=>$aid,
            'act_id'=>$qrcode_allocation['act_id'],
            'number'=>$number,
            'number_encrypt'=>Request::param('ne'),
            'ip'=>get_ip(),
            'device'=>get_device(),
            'browser'=>get_browser_name($_SERVER['HTTP_USER_AGENT'])
        ];
        $scan_m=new ScanModel;
        $scan_m->save($scan_data);
        $scan_id=$scan_m->id;
        return redirect('/index.php?s=mobile.scan/check&sid='.$scan_id);
    }

    public function check(){
        $sid=Request::param('sid');
        $scan=ScanModel::where('id',$sid)->find();
        $aid=$scan['aid'];
        $act_id=$scan['act_id'];
        $activity=Activity::where('id',$act_id)->find();
        $recent_scan_rec=ScanModel::where('number_encrypt',$scan['number_encrypt'])->order('created_at','desc')->find();
        $scan_update=[];
        if (!$recent_scan_rec){
            $scan_update['sort']=1;
        }else{
            $scan_update['sort']=$recent_scan_rec['sort']+1;
        }
        $scan->save($scan_update);
        if ($activity['type']=='redpack'){
            return redirect('/index.php?s=mobile.activity.redpack/index&sid='.$scan->id.'&aid='.$aid);
        }
        return redirect('/index.php?s=mobile.activity.redpack/index&sid='.$scan->id.'&aid='.$aid);
    }
}

