<?php
declare (strict_types = 1);

namespace app\command;

use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\input\Option;
use think\console\Output;
use think\facade\Db;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Exchange\AMQPExchangeType;
use PhpAmqpLib\Wire\AMQPTable;
class Hello extends Command
{
    protected function configure()
    {
        // 指令配置
        $this->setName('hello')
            ->setDescription('the hello command');
    }

    protected function execute(Input $input, Output $output)
    {
        // 指令输出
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
        $channel = $connection->channel();
        $maxRetries = 3;
        $callback = function ($msg) use ($channel,$maxRetries){
            $headers = $msg->get_properties()['application_headers'] ?? [];
            $retryCount = $headers['x-retry-count'] ?? 0;
            try{
                echo ('死信:'.$msg->body.'|'.$headers['x-retry-count']."\r\n\r\n");
                $channel->basic_ack($msg->getDeliveryTag());
            }catch (\Throwable $e) {
                $channel->basic_ack($msg->getDeliveryTag(),false,false);
            }
        };

        $callback_normal = function ($msg) use ($channel,$maxRetries){
            $headers = $msg->get_properties()['application_headers'] ?? [];
            $retryCount = $headers['x-retry-count'] ?? 0;
            try{
                $msg_arr=json_decode($msg->body,true);
                foreach($msg_arr as $index=>$item){
                    if ($item['type']=='redpack'){
                        $number_encrypt=$item['data']['number_encrypted'];
                        list($number,$aid)=\Encrypt::decrypt($number_encrypt);
                        $account=Db::name('account')->where('id',$aid)->find();
                        echo ('正常：'.$number.''.json_encode($account)."\r\n\r\n");
                    }
                }
                $channel->basic_ack($msg->getDeliveryTag());
            }catch (\Throwable $e) {
                if ($retryCount < $maxRetries) {
                    // 重试次数 +1，重新投递
                    $newHeaders = new AMQPTable([
                        'x-retry-count' => $retryCount + 1
                    ]);
                    $newMsg = new AMQPMessage($msg->getBody().$e->getMessage(), [
                        'delivery_mode' => 2,
                        'application_headers' => $newHeaders
                    ]);
                    $channel->basic_publish($newMsg, '', 'queue.normal');
                    $msg->ack(); // 确认原消息
                } else {
                    // 超过最大次数，进死信或记录日志
                    $channel->basic_nack($msg->getDeliveryTag(),false,false);
                }
            }
        };
        // 4. 订阅队列（第4个参数 false = 手动 ACK）
        $channel->basic_consume('queue.dlx', '', false, false, false, false, $callback);
        $channel->basic_consume('queue.normal', '', false, false, false, false, $callback_normal);
        // 5. 阻塞等待消息
        while ($channel->is_consuming()) {
            $channel->wait();
        }
        $channel->close();
        $connection->close();
    }
}
