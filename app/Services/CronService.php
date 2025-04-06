<?php

namespace App\Services;

use App\Models\AppBuildModel;
use App\Models\AppDeployModel;
use App\Models\AppModel;
use App\Models\LogsModel;
use App\Models\Message;
use App\Models\MessageQueue;
use App\Models\UserModel;

include __DIR__ . "/../../vendor/autoload.php";

require_once __DIR__ ."/../../core/env_loader.php";

class CronService {
    public function __construct() {
        
        $this->checkMessageQueue();
    }


    public function checkMessageQueue() {
        $MessageQueue = new MessageQueue();
        $User = new UserModel();
        $Message = new Message();

        $messageQueue = $MessageQueue->where('status', 'queued')->or('status', 'pending')->order(order: "ASC")->first();

        if ($messageQueue) {
            $current_id = $messageQueue->current_id;
            $last_id = $messageQueue->last_id;


            $MessageQueue->where('id', $messageQueue->id)->update([
                "status"=> "started"
            ]);
            
		    $users = $User->where('id', '>',  $current_id)->order(order: "ASC")->limit(10000)->get("id");

            $messageList = [];

            foreach ($users as $user) {
                array_push($messageList, [
                    "id"=> null,
                    "from_user"=> $messageQueue->from_user,
                    "to_user"=> $user->id,
                    "title"=> "",
                    "body"=> $messageQueue->body,
                    "status"=> "sent",
                    "message_id"=>$messageQueue->id
                ]);
            }

            $Message->insertMany($messageList);

            $last_user = end($users);

            $MessageQueue->where('id', $messageQueue->id)->update([
                "current_id"=> $last_user->id,
                "status"=> "pending"
            ]);

            if ($last_user->id >= $last_id) {
                $MessageQueue->where('id', $messageQueue->id)->update([
                    "status"=> "completed"
                ]);
            }
        } else {
        }
    }
}

new CronService();
?>

