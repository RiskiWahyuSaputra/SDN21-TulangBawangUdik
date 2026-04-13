<?php

namespace App\Controllers\User;

use CodeIgniter\Controller;

class User extends BaseController
{
    public function dashboard()
    {
        return view('welcome_message');
    }
}