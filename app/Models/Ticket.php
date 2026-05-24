<?php

namespace App\Models;

use App\Core\DB;
use App\Core\Model;

class Ticket extends Model
{
    protected string $table = 'tickets';

    public function listAll(): array
    {
        return DB::fetchAll('SELECT * FROM tickets ORDER BY created_at DESC');
    }
}
