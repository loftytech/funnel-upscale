<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class EbookSaleModel extends BaseModel {
    protected static $tableName = 'ebook_sales';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('author');
        $schema->integer('ebook_id');
        $schema->integer('user_id');
        $schema->string('coupon');
        $schema->string('amount');
        $schema->string('reference', 225);
        $schema->text('meta');
        $schema->string('status');
        $schema->create();
    }
}

?>