<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class PurchasedAccount extends BaseModel {
    protected static $tableName = 'purchased_accounts';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('order_id', 11);
        $schema->integer('user_id', 11);
        $schema->integer('price', 11);
        $schema->string('type', 64);
        $schema->string('category', 1000);
        $schema->integer('category_id', 11);
        $schema->text('body');
        $schema->integer('num_acct', 11);
        $schema->create();
    }
}

?>