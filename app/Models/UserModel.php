<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class UserModel extends BaseModel {
    protected static $tableName = 'users';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('username');
        $schema->string('password');
        $schema->string('first_name', 200);
        $schema->string('last_name', 200);
        $schema->string('email', 200);
        $schema->string('phone');
        $schema->string('type');
        $schema->string('pin');
        $schema->string('verified_email', 10);
        $schema->string('verified_phone', 10);
        $schema->string('country');
        $schema->string('tracked_country');
        $schema->string('skill');
        $schema->string('is_vendor');
        $schema->string('is_locked');
        $schema->create();
    }
}

?>