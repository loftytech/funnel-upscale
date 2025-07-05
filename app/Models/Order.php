<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Order extends BaseModel {
    protected static $tableName = 'orders';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->integer('account_id', 11);
        $schema->string('type', 11);
        $schema->integer('quantity', 11);
        $schema->string('total', 11);
        $schema->integer('price', 11);
        $schema->string('status', 64);
        $schema->create();
    }
}

?>