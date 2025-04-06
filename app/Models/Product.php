<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Product extends BaseModel {
    protected static $tableName = 'products';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id');
        $schema->string('title', 1000);
        $schema->text('description');
        $schema->string('preview', 1000);
        $schema->integer('price');
        $schema->string('category');
        $schema->string('status');
        $schema->create();
    }
}

?>