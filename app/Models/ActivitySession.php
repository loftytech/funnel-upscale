<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class ActivitySession extends BaseModel {
    protected static $tableName = 'avtivity_sessions';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('last_id', 11);
        $schema->integer('resolved_users', 11);
        $schema->integer('total_users', 11);
        $schema->string('status');
        $schema->create();
    }
}

?>