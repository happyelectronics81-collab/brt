<?php

namespace App\Models;

use App\Core\Model;

class Testimonial extends Model
{
    protected string $table = 'testimonials';

    public function listOrdered(): array
    {
        return \App\Core\DB::fetchAll('SELECT * FROM testimonials ORDER BY position ASC, id ASC');
    }
}
