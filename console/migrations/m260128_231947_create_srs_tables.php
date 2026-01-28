<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%categories}}`, `{{%tasks}}`, etc.
 */
class m260128_231947_create_srs_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        // 0. USER jadvalini yangilash (Name va Role qo'shamiz)
        // Yii2 default user jadvalida 'username' bor, lekin bizga 'name' (F.I.SH) kerak
        $this->addColumn('{{%user}}', 'name', $this->string()->after('username'));
        $this->addColumn('{{%user}}', 'role', $this->string(20)->defaultValue('student')->after('email'));
        
        // 1. CATEGORIES (Yo'nalishlar)
        $this->createTable('{{%categories}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'weight' => $this->float()->defaultValue(1.0), // Koeffitsiyent
        ], $tableOptions);

        // Default kategoriyalarni kiritamiz
        $this->batchInsert('{{%categories}}', ['name', 'weight'], [
            ['Ekologiya', 1.0],
            ['Ijtimoiy faollik', 1.0],
            ['Akademik o‘zlashtirish', 1.5], // O'qish muhimroq bo'lishi mumkin
            ['Shaxsiy rivojlanish', 1.0],
            ['Sport va salomatlik', 1.0],
            ['Xayriya', 1.2],
        ]);

        // 2. TASKS (Vazifalar)
        $this->createTable('{{%tasks}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'description' => $this->text(),
            'points' => $this->integer()->defaultValue(10),
            'start_date' => $this->dateTime(),
            'end_date' => $this->dateTime(),
            'location' => $this->string()->null(),
            'verification_type' => "ENUM('UPLOAD', 'QR', 'MANUAL') DEFAULT 'UPLOAD'",
            'status' => $this->integer()->defaultValue(1), // 1=Active, 0=Inactive
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);

        // Bog'lanish (Foreign Key)
        $this->addForeignKey('fk-tasks-category', '{{%tasks}}', 'category_id', '{{%categories}}', 'id', 'CASCADE');

        // 3. TASK REGISTRATIONS (Talaba vazifaga yozildi)
        $this->createTable('{{%task_registrations}}', [
            'id' => $this->primaryKey(),
            'task_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'registered_at' => $this->integer(),
        ], $tableOptions);

        $this->addForeignKey('fk-reg-task', '{{%task_registrations}}', 'task_id', '{{%tasks}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-reg-user', '{{%task_registrations}}', 'user_id', '{{%user}}', 'id', 'CASCADE');

        // 4. TASK SUBMISSIONS (Natija yuborish)
        $this->createTable('{{%task_submissions}}', [
            'id' => $this->primaryKey(),
            'task_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'evidence_file' => $this->string()->null(), // Rasm yoki PDF url
            'submission_text' => $this->text()->null(), // Qo'shimcha izoh
            'status' => "ENUM('PENDING', 'APPROVED', 'REJECTED') DEFAULT 'PENDING'",
            'awarded_points' => $this->integer()->defaultValue(0),
            'submitted_at' => $this->integer(),
            'reviewed_at' => $this->integer()->null(),
            'reviewed_by' => $this->integer()->null(), // Moderator ID
        ], $tableOptions);

        $this->addForeignKey('fk-sub-task', '{{%task_submissions}}', 'task_id', '{{%tasks}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-sub-user', '{{%task_submissions}}', 'user_id', '{{%user}}', 'id', 'CASCADE');

        // 5. SCORES (Umumiy ballar jadvali - optimizatsiya uchun)
        $this->createTable('{{%scores}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'points_total' => $this->integer()->defaultValue(0),
            'updated_at' => $this->integer(),
        ], $tableOptions);

        $this->addForeignKey('fk-score-user', '{{%scores}}', 'user_id', '{{%user}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-score-category', '{{%scores}}', 'category_id', '{{%categories}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%scores}}');
        $this->dropTable('{{%task_submissions}}');
        $this->dropTable('{{%task_registrations}}');
        $this->dropTable('{{%tasks}}');
        $this->dropTable('{{%categories}}');
        $this->dropColumn('{{%user}}', 'role');
        $this->dropColumn('{{%user}}', 'name');
    }
}
