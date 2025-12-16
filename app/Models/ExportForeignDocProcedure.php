<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExportForeignDocProcedure extends Model
{
    protected $fillable = [
        'code',
        'label',
        'manifest',
        'gatepass',
        'weight_statement',
        'notoc',
        'dokumentacija',
        'tegovi',
        'letovi',
        'mejlovi',
        'napomene',
    ];
}
