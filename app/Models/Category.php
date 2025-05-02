<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Category extends BaseModel {
    protected static $tableName = 'categories';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('title', 1000);
        $schema->string('slug', 1000);
        $schema->string('type', 54);
        $schema->integer('count', 11);
        $schema->create();
    }
}

?>