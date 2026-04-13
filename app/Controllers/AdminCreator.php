<?php

namespace App\Controllers;

use Myth\Auth\Entities\User;
use Myth\Auth\Models\UserModel;
use Myth\Auth\Models\GroupModel;

$userModel = new UserModel();

$user = new User([
    'email'    => 'superadminn@gmail.com',
    'username' => 'superadminn',
    'password' => 'superadminn0101',
    'active'   => 2
]);

if (! $userModel->save($user)) {
    // Kalau gagal simpan user, hentikan dan tampilkan error validasi
    dd($userModel->errors());
    return;
}

$userId = $userModel->getInsertID();

$groupModel = new GroupModel();
$group = $groupModel->where('name', 'admin')->first();

if ($group) {
    $groupModel->addUserToGroup($userId, $group->id);
} else {
    echo "Grup admin tidak ditemukan!";
}