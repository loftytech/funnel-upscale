<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class TransferModel extends BaseModel {
    protected static $tableName = 'transfers';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('from_user', 11);
        $schema->string('to_user', 11);
        $schema->integer('amount', 11);
        $schema->create();
    }
}

?>