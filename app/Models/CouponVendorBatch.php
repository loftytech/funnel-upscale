<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class CouponVendorBatch extends BaseModel {
    protected static $tableName = 'coupon_batch';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('author');
        $schema->string('vendor_name', 1000);
        $schema->string('value');
        $schema->string('type', 1000);
        $schema->integer('no_coupon');
        $schema->string('status');
        $schema->string('batch_code');
        $schema->create();
    }
}

?>