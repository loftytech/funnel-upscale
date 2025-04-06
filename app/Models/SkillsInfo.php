<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class SkillsInfo extends BaseModel {
    protected static $tableName = 'skills_info';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->string('title', 200);
        $schema->string('tag', 200);
        $schema->text('group_link');
        $schema->text('content');
        $schema->create();
    }
}

?>