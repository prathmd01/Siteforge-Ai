<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WebsiteSection extends Model { protected $fillable=['business_id','type','title','content','position','visible']; protected $casts=['content'=>'array','visible'=>'boolean']; public function business(){return $this->belongsTo(Business::class);} }
