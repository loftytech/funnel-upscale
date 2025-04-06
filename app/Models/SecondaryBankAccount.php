<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class SecondaryBankAccount extends BaseModel {
    protected static $tableName = 'second_bank_accounts';

    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->string('first_name', 200);
        $schema->string('last_name', 200);
        $schema->string('other_name', 200);
        $schema->string('account_name', 200);
        $schema->string('account_number', 11);
        $schema->string('bank_code', 200);
        $schema->string('status', 11);
        $schema->text('meta_data');
        $schema->create();
    }
}

?>