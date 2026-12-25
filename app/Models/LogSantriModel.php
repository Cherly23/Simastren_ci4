<?php

namespace App\Models;

use CodeIgniter\Model;

class LogSantriModel extends Model
{
    protected $table            = 'log_santri';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'email',
        'waktu_perubahan',
        'keterangan',
    ];
}
