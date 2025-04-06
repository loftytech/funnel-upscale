<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class GameModel extends BaseModel {
    protected static $tableName = 'games';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('user_id');
        $schema->string('type', 1000);
        $schema->string('prediction');
        $schema->double('stake');
        $schema->text('description');
        $schema->string('result');
        $schema->integer('bonus', 10);
        $schema->datetime('tag');
        $schema->string('status', 11);
        $schema->create();
    }
}

?>