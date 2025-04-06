<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class CouponModel extends BaseModel {
    protected static $tableName = 'coupons';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('name');
        $schema->string('value');
        $schema->string('type');
        $schema->string('status', 10);
        $schema->string('used_by', 100);
        $schema->string('vendor');
        $schema->string('batch_code');
        $schema->create();
    }
}

?>