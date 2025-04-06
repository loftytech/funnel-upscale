<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class TeamRequest extends BaseModel {
    protected static $tableName = 'team_requests';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->string('team_id', 500);
        $schema->string('username', 500);
        $schema->string('slug', 500);
        $schema->string('status');
        $schema->create();
    }
}

?>