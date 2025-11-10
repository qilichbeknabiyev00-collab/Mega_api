<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = ['debtor_name', 'amount', 'reason', 'is_paid'];
}

