<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * `id`, `name`, `country_id`, `country_code`, `fips_code`, `iso2`, `type`, `latitude`, `longitude`, `created_at`, `updated_at`, `flag`, `wikiDataId` FROM `states`
 */
class State extends Model
{
    use HasFactory;

    protected $table = 'states';

}
