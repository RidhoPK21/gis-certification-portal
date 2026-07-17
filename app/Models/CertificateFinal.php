<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class CertificateFinal extends Model { protected $guarded=[]; protected function casts(): array { return ['issued_date'=>'date','expiry_date'=>'date']; } public function application(): BelongsTo{return $this->belongsTo(CertificationApplication::class,'application_id');} public function surveillanceSchedules(): HasMany{return $this->hasMany(SurveillanceSchedule::class);} }
