<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class CouponVendor extends BaseModel {
    protected static $tableName = 'coupon_vendors';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id');
        $schema->string('username', 1000);
        $schema->string('display_name', 1000);
        $schema->text('social_link');
        $schema->string('contact', 1000);
        $schema->string('profile_img', 1000);
        $schema->string('status');
        $schema->string('is_foreign', 64);
        $schema->create();
    }
}

?>