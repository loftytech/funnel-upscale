<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Advert extends BaseModel {
    protected static $tableName = 'adverts';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('title', 500);
        $schema->string('link', 1000);
        $schema->text('body');
        $schema->string('type');
        $schema->string('img', 1000);
        $schema->string('status');
        $schema->create();
    }
}

?>