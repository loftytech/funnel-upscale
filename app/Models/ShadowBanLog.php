<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class ShadowBanLog extends BaseModel {
    protected static $tableName = 'shadow_ban_logs';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->integer('affiliate_id', 11);
        $schema->integer('referrer_id', 11);
        $schema->string('session_id', 64);
        $schema->create();
    }
}

?>