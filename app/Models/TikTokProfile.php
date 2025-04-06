<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class TikTokProfile extends BaseModel {
    protected static $tableName = 'tiktok_profile';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id');
        $schema->string('handle', 200);
        $schema->string('link', 200);
        $schema->string('fullname', 200);
        $schema->create();
    }
}

?>