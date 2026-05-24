<?php

namespace App\Models;

use App\Core\Model;

class Faq extends Model
{
    protected string $table = 'faqs';

    public function listOrdered(): array
    {
        return \App\Core\DB::fetchAll('SELECT * FROM faqs ORDER BY position ASC, id ASC');
    }
}
