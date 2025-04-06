<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class WithdrawalLog extends BaseModel {
    protected static $tableName = 'withdrawal_logs';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->text('description');
        $schema->string('type', 11);
        $schema->create();
    }
}

?>