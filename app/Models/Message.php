<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Message extends BaseModel {
    protected static $tableName = 'messages';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('from_user');
        $schema->integer('to_user');
        $schema->string('title', 1000);
        $schema->text('body');
        $schema->string('status');
        $schema->integer('message_id');
        $schema->create();
    }
}

?>