<?php
namespace Database\Seeders;
use App\Models\Business; use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $demos=[
   ['name'=>'IKOI Tokyo · concept demo','slug'=>'ikoi-tokyo-demo','city'=>'Bengaluru','description'=>'Japanese café and bakery in Bengaluru. This independent concept demo is based on public information; it is not the business’s official website.','website_url'=>'https://ikoitokyo.com/','sections'=>[['type'=>'hero','title'=>'Japanese café & bakery','content'=>['headline'=>'Japan meets India in every bite.','body'=>'A Japanese café and bakery in Bengaluru, bringing people together over food.','source'=>'Official IKOI Tokyo website: https://ikoitokyo.com/']],['type'=>'about','title'=>'A place to gather','content'=>['headline'=>'Harmony served on a plate.','body'=>'IKOI Tokyo describes its vision as a Japanese café-bakery where people gather.','source'=>'Official IKOI Tokyo website: https://ikoitokyo.com/']]]],
   ['name'=>'Kora Bengaluru · concept demo','slug'=>'kora-bengaluru-demo','city'=>'Bengaluru','description'=>'Specialty coffee and all-day food in Bengaluru. This independent concept demo is based on public information; it is not the business’s official website.','website_url'=>'https://www.korablr.in/','sections'=>[['type'=>'hero','title'=>'Coffee, food & community','content'=>['headline'=>'A warm space for work, conversation and time together.','body'=>'Kora describes itself as a Bengaluru café serving specialty coffee and all-day food.','source'=>'Official Kora website: https://www.korablr.in/']],['type'=>'about','title'=>'Find Kora','content'=>['headline'=>'A Bengaluru café.','body'=>'Explore Kora’s flagship café and other locations through the official website.','source'=>'Official Kora locations page: https://www.korablr.in/contact']]]]
  ];
  foreach($demos as $demo){$sections=$demo['sections'];unset($demo['sections']);$b=Business::updateOrCreate(['slug'=>$demo['slug']],$demo+['status'=>'published','published_at'=>now()]);$b->sections()->delete();foreach($sections as $i=>$s)$b->sections()->create($s+['position'=>$i]);$url=$demo['website_url'];$b->sources()->updateOrCreate(['kind'=>'website','url'=>$url],['label'=>'Official public website','metadata'=>['note'=>'Reference source for concept demo; independently generated showcase, not the official site.']]);}
 }
}
