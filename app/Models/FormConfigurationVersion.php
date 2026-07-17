<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FormConfigurationVersion extends Model { protected $guarded=[]; protected function casts(): array { return ['snapshot'=>'array','published_at'=>'datetime']; } }
