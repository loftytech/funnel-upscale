<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Payment extends BaseModel {
    protected static $tableName = 'payments';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->integer('order_id', 11);
        $schema->string('type', 11);
        $schema->integer('amount', 11);
        $schema->string('status', 64);
        $schema->create();
    }
}

?>