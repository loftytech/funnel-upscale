<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Team extends BaseModel {
    protected static $tableName = 'teams';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->string('name', 500);
        $schema->string('slug', 500);
        $schema->double('earnings', 11);
        $schema->integer('members');
        $schema->string('status');
        $schema->create();
    }
}

?>