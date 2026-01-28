<?php

namespace console\controllers;

use common\models\User;
use yii\console\Controller;

class InitController extends Controller
{
    public function actionAdmin()
    {
        echo "Admin foydalanuvchi yaratilmoqda...\n";

        $username = 'admin';
        $email = 'admin@srs.uz';
        $password = 'admin123'; // <-- Mana shu parol bo'ladi

        $user = User::findByUsername($username);

        if ($user) {
            echo "Admin allaqachon mavjud!\n";
            return Controller::EXIT_OK;
        }

        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->name = "Super Admin";
        $user->role = "admin";
        $user->status = User::STATUS_ACTIVE;
        $user->setPassword($password);
        $user->generateAuthKey();

        if ($user->save()) {
            echo "Muvaffaqiyatli! \nLogin: admin\nParol: admin123\n";
        } else {
            echo "Xatolik yuz berdi!\n";
            print_r($user->errors);
        }
    }
}
