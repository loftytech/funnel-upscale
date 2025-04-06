<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class SquidGame extends BaseModel {
    protected static $tableName = 'squid_game';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('name');
        $schema->string('description', 1000);
        $schema->text('link');
        $schema->create();
    }
}

?>