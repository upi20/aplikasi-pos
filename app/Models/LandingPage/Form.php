<?php

namespace App\Models\LandingPage;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
    ];

    protected $primaryKey = 'id';
    protected $table = 'landing_page_form';
    const tableName = 'landing_page_form';
    const settingKey = 'setting.landing_page.form';

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }
}
