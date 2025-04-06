<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class EbookModel extends BaseModel {
    protected static $tableName = 'ebooks';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('author');
        $schema->string('title', 1000);
        $schema->text('description');
        $schema->string('preview', 1000);
        $schema->string('file_name', 1000);
        $schema->integer('price');
        $schema->integer('impressions', 11);
        $schema->integer('sales', 200);
        $schema->string('status');
        $schema->create();
    }
}

?>