<?php
namespace App\Services;
use App\Models\Business;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use JsonException;
use RuntimeException;
class GeminiWebsiteBuilder {
 public function researchAndGenerate(Business $business): array {
  $key=config('services.gemini.key'); if(!$key) throw new RuntimeException('Add GEMINI_API_KEY to .env to use AI generation. You can still create and edit the website manually.');
  $prompt="Research the business with Google Search grounding and create a polished website outline. Use facts explicitly supplied below and reliable public web pages about THIS business only. Never infer or invent hours, prices, reviews, services, phone numbers or contact details. Every factual claim must be supported by either an owner-provided field/document or a Google Search grounding source. Do not include a claim if you cannot cite it. Compare researched contact/location/identity facts with owner-provided values; return conflicts for materially different values and do not choose a disputed value in website copy. Output one raw JSON object only, without markdown fences: {\"sections\":[{\"type\":\"hero|about|services|contact|custom\",\"title\":\"...\",\"content\":{\"headline\":\"...\",\"body\":\"...\",\"items\":[{\"name\":\"...\",\"description\":\"...\",\"source\":\"exact source URL or owner input\"}],\"source\":\"exact source URL or owner input\"}}],\"conflicts\":[{\"field\":\"phone|city|name|other\",\"provided\":\"...\",\"researched\":\"...\",\"source\":\"source URL\"}]}. Business supplied by owner: name={$business->name}; city={$business->city}; phone={$business->phone}; description={$business->description}; website={$business->website_url}; Google listing={$business->google_business_url}. Uploaded source excerpts: ". $business->sources()->whereNotNull('extracted_text')->get()->map(fn($s)=>$s->label.': '.mb_substr(strip_tags($s->extracted_text??''),0,1600))->implode("\n");
  try {
   $response=Http::withHeaders(['x-goog-api-key'=>$key])->timeout(60)->post('https://generativelanguage.googleapis.com/v1beta/models/'.config('services.gemini.model').':generateContent',['contents'=>[['parts'=>[['text'=>$prompt]]]],'tools'=>[['google_search'=>new \stdClass()]],'generationConfig'=>['temperature'=>0.2]]);
   $response->throw(); $candidate=$response->json('candidates.0'); $text=trim($candidate['content']['parts'][0]['text']??''); $text=preg_replace('/^```(?:json)?\s*|\s*```$/i','',$text); $parsed=json_decode($text,true,512,JSON_THROW_ON_ERROR);
   $webSources=[]; foreach($candidate['groundingMetadata']['groundingChunks']??[] as $chunk){$web=$chunk['web']??null;$uri=$web['uri']??null;if(!$uri||!filter_var($uri,FILTER_VALIDATE_URL)||!in_array(parse_url($uri,PHP_URL_SCHEME),['http','https'],true))continue;$webSources[]=['url'=>$uri,'label'=>$web['title']??$uri];} $allowed=array_column($webSources,'url');
   $hasOwnerFacts=filled($business->name)||filled($business->city)||filled($business->phone)||filled($business->description)||$business->sources()->whereNotNull('extracted_text')->where('extracted_text','!=','')->exists(); $sections=[];
   foreach($parsed['sections']??[] as $section){if(!is_array($section))continue;$content=$section['content']??[];$source=$content['source']??null;if(!(($source==='owner input'&&$hasOwnerFacts)||in_array($source,$allowed,true)))continue;
    if(isset($content['items'])&&is_array($content['items'])){$items=[];foreach($content['items'] as $item){$itemSource=$item['source']??null;if(($itemSource==='owner input'&&$hasOwnerFacts)||in_array($itemSource,$allowed,true))$items[]=$item;}$content['items']=$items;}
    $section['content']=$content;$sections[]=$section;
   }
   if(!$sections)throw new RuntimeException('Gemini returned no sections with verifiable source references. Try adding business details or source files.');
   $conflicts=[];foreach($parsed['conflicts']??[] as $conflict)if(isset($conflict['source'])&&in_array($conflict['source'],$allowed,true))$conflicts[]=$conflict;
   return ['sections'=>$sections,'sources'=>$webSources,'conflicts'=>$conflicts];
  }
  catch(RequestException $e){$status=$e->response->status();$message=match($status){400=>'Gemini rejected the request (HTTP 400). Check the configured model and Google Search grounding request.',401,403=>'Gemini denied the request (HTTP '.$status.'). Check API key validity and Gemini API access without sharing the key.',429=>'Gemini rate limit or quota reached (HTTP 429). Check account quota and retry later.',default=>'Gemini returned an HTTP '.$status.' error. Check model access and service availability.'};throw new RuntimeException($message,0,$e);}
  catch(ConnectionException $e){throw new RuntimeException('Gemini could not be reached before the request timed out or the connection failed. Check network access and retry.',0,$e);}
  catch(JsonException $e){throw new RuntimeException('Gemini returned a response that could not be parsed as the required website outline. Retry generation.',0,$e);}
  catch(RuntimeException $e){if(str_starts_with($e->getMessage(),'Gemini returned no sections with verifiable source references.'))throw $e;throw new RuntimeException('An unexpected error interrupted generation. Retry, and contact the application maintainer if it persists.',0,$e);}
  catch(\Throwable $e){throw new RuntimeException('An unexpected error interrupted generation. Retry, and contact the application maintainer if it persists.',0,$e);}
 }
}
