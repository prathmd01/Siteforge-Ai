<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Source extends Model { protected $fillable=['business_id','kind','label','url','file_path','extracted_text','metadata']; protected $casts=['metadata'=>'array']; public function business(){return $this->belongsTo(Business::class);} }
