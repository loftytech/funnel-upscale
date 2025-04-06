<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class ShareModel extends BaseModel {
    protected static $tableName = 'shares';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('name');
        $schema->string('description', 1000);
        $schema->string('status');
        $schema->integer('price', 11);
        $schema->integer('active_holders', 11);
        $schema->integer('total_users', 11);
        $schema->integer('last_price');
        $schema->integer('bonus', 10);
        $schema->create();
    }
}

?>