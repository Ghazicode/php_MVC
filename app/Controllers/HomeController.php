<?php

namespace App\Controllers;

use App\Models\User;

class HomeController
{
    public function index(): void
    {
        redirect('/users', 'کاربر با موفقیت ایجاد شد.', 'success');
    }
}