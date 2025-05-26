<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Account extends BaseModel {
    protected static $tableName = 'accounts';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('price', 11);
        $schema->string('type', 64);
        $schema->string('category', 1000);
        $schema->integer('category_id', 11);
        $schema->integer('stock',11);
        $schema->text('body');
        $schema->string('status');
        $schema->create();
    }
}

?>