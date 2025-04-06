<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class MessageQueue extends BaseModel {
    protected static $tableName = 'message_queue';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('from_user');
        $schema->string('title', 1000);
        $schema->text('body');
        $schema->integer('current_id');
        $schema->integer('last_id');
        $schema->string('status');
        $schema->create();
    }
}

?>