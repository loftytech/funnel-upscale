<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class AttackLog extends BaseModel {
    protected static $tableName = 'attack_logs';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->text('details');
        $schema->create();
    }
}

?>