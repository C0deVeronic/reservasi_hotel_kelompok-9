<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyExpenseModel extends Model
{
    protected $table            = 'daily_expenses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'report_id',
        'category',
        'description',
        'amount',
        'created_at',
    ];
}
