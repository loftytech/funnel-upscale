<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class ShareHolderModel extends BaseModel {
    protected static $tableName = 'share_holders';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->integer('share_id', 11);
        $schema->string('share_name');
        $schema->double('share_price', 11);
        $schema->double('amount', 11);
        $schema->string('status');
        $schema->create();
    }
}

?>