<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class Account extends BaseModel {
    protected static $tableName = 'accounts';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('username',1000);
        $schema->string('password', 1000);
        $schema->string('fa_key', 1000);
        $schema->string('mail', 1000);
        $schema->string('mail_password', 1000);
        $schema->string('recovery_email', 1000);
        $schema->integer('friends', 11);
        $schema->string('type', 64);
        $schema->string('category', 64);
        $schema->integer('category_id', 11);
        $schema->string('status');
        $schema->create();
    }
}

?>