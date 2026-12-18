<?php
namespace app\controller\mobile\activity;

use app\BaseController;
use app\model\Activity;
use app\model\QrcodeAllocation;
use think\facade\Db;
use think\facade\Request;
use think\facade\Config;
use think\facade\Session;
use think\facade\View;
use think\Template;
use app\model\Scan as Scan;
use app\model\Award;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Exchange\AMQPExchangeType;
use PhpAmqpLib\Wire\AMQPTable;
class CheckSource extends BaseController
{
    public function index(){
        $scan=Scan::where('id',Request::param('sid'))->find();
        $activity=Activity::where('id',$scan['act_id'])->find();
        $awards=Award::where('act_id',$scan['act_id'])->select()->toArray();
        $redpack=Lottery::save_award($awards);
        $assign_data=compact('scan','activity','redpack');
        return View::fetch('mobile/activity/redpack/index',$assign_data);
    }

    public function getRedpack(){
        $scan=Scan::where('id',Request::param('sid'))->find();
        $activity=Activity::where('id',$scan['act_id'])->find();
        //$award=Redpack::lottery($awards);
        // 声明队列（参数：名称, passive, durable, exclusive, auto_delete）
        $connection = new AMQPStreamConnection(
            'localhost', // 主机
            5672,        // 端口
            'guest',     // 用户名
            'guest',     // 密码
            '/',
            false,
            'AMQPLAIN',
            null,
            'en_US',
            3.0,
            3.0,
            context:null,
            keepalive:false,
            heartbeat:600
        );
        $channel=$connection->channel();
        #声明死信交换机和队列
        $channel->exchange_declare('exchange.dlx',AMQPExchangeType::DIRECT, false, true);
        $channel->queue_declare('queue.dlx',false,true,false,false);
        $channel->queue_bind('queue.dlx','exchange.dlx','routingkey.dlx');
        #声明业务队列
        $args=new AMQPTable();
        $args->set('x-message-ttl',10000);
        $args->set('x-max-length',1000);
        $args->set('x-dead-letter-exchange','exchange.dlx');
        $args->set('x-dead-letter-routing-key','routingkey');
        $channel->exchange_declare('exchange.normal',AMQPExchangeType::DIRECT, false, true);
        $channel->queue_declare('queue.normal',false,true,false,false,false,$args);
        $channel->queue_bind('queue.normal','exchange.normal','routingkey.normal');
        $msg=[
            [
                'type'=>'redpack',
                'data'=>['number_encrypted'=>'SihquOUEcsHXFVy+Fvx7IQ=='],
            ]
        ];
        $msg_arr=json_encode($msg);
        $message=new AMQPMessage($msg_arr,['delivery_mode'=>AMQPMessage::DELIVERY_MODE_NON_PERSISTENT]);
        $channel->basic_publish($message,'','queue.normal');
        $channel->close();
        $connection->close();
        $activity=Activity::where('id',$scan['act_id'])->find();
        return response_data(0,'success',[],'');
    }

    
}

