<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class ReferralModel extends BaseModel {
    protected static $tableName = 'referrals';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('referrer_id', 11);
        $schema->integer('user_id', 11);
        $schema->integer('amount', 11);
        $schema->string('type');
        $schema->string('description', 500);
        $schema->create();
    }
}

?>