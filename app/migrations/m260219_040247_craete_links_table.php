<?php

use yii\db\Migration;

class m260219_040247_craete_links_table extends Migration
{
    protected string $tableName = "{{%links}}";

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        
        $this->createTable($this->tableName, [
            "id" => $this->bigPrimaryKey(),
            "original_link" => $this->string()->notNull(),
            "hash" => $this->string()->notNull(),
            "qr_data" => $this->text()->notNull(),
            "counter" => $this->integer()->defaultValue(0),
            "created_at" => $this->timestamp(),
            "updated_at" => $this->timestamp(),
        ]);

        $this->createIndex("original_linkx", $this->tableName, "original_link");
        $this->createIndex("hashx", $this->tableName, "hash");
        $this->createIndex("original_link_hash_unique", $this->tableName, ["original_link", "hash"], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex("original_linkx", $this->tableName);
        $this->dropIndex("hashx", $this->tableName);
        $this->dropIndex("original_link_hash_unique", $this->tableName);

        $this->dropTable($this->tableName);
    }
}
