<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Business extends Model {
 protected $fillable=['name','slug','city','phone','description','website_url','instagram_url','facebook_url','linkedin_url','google_business_url','status','published_at','unresolved_conflicts'];
 protected $casts=['published_at'=>'datetime','unresolved_conflicts'=>'array'];
 public function sources(): HasMany { return $this->hasMany(Source::class); }
 public function sections(): HasMany { return $this->hasMany(WebsiteSection::class)->orderBy('position'); }
}
