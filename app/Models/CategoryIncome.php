<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CategoryIncome extends Pivot
{
    protected $table = 'role_user';
}
