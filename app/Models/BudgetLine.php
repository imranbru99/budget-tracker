<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetLine extends Model
{
    protected $table = 'budget_lines';

    protected $fillable = ['envelope', 'planned', 'spent', 'month', 'note'];

    protected $casts = ['planned' => 'decimal:2', 'spent' => 'decimal:2'];
}
