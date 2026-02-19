<?php

use yii\db\Migration;

class m260219_040237_craete_logs_table extends Migration
{
    protected string $tableName = "{{%logs}}";

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';

        $this->createTable($this->tableName, [
            'id' => $this->bigPrimaryKey(),
            'level' => $this->integer(),
            'category' => $this->string(),
            'log_time' => $this->double(),
            'prefix' => $this->text(),
            'message' => $this->text(),
            'external_ip' => $this->string(),
        ], $tableOptions);

        $this->createIndex('idx_log_level', $this->tableName, 'level');
        $this->createIndex('idx_log_category', $this->tableName, 'category');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx_log_level', $this->tableName);
        $this->dropIndex('idx_log_category', $this->tableName);

        $this->dropTable($this->tableName);
    }
}
