<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class WebsiteSettings {
 public const KEYS=['brand_name','founder_name','founder_intro','story_html','hero_title','hero_description','phone','email','whatsapp','contact_verified','whatsapp_verified','address','map_url','service_area','opening_hours','instagram','facebook','default_description','hero_media_id','founder_media_id','logo_media_id','default_social_image','faq_schema_enabled','inquiry_retention_days','consent_copy','consent_version','review_consent_version'];
 public function all():array {return DB::table('site_settings')->whereIn('key',self::KEYS)->pluck('value','key')->all()+['brand_name'=>'Vidya Counseling Centre'];}
 public function get(string $key,string $default=''):string{return (string)($this->all()[$key]??$default);}
 public static function isSocialUrl(string $platform, string $url): bool
 {
  $host = strtolower((string) parse_url($url, PHP_URL_HOST));
  return filter_var($url, FILTER_VALIDATE_URL) !== false
      && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https'
      && in_array($host, [$platform.'.com', 'www.'.$platform.'.com', 'm.'.$platform.'.com'], true);
 }
 public static function whatsAppDigits(string $number): ?string
 {
  if (!preg_match('/^\+?[0-9(). -]+$/D', $number)) return null;
  $digits = preg_replace('/\D/', '', $number);
  return preg_match('/^[1-9][0-9]{6,14}$/D', $digits) ? $digits : null;
 }
 public function save(array $data):void{DB::transaction(function()use($data){foreach(array_intersect_key($data,array_flip(self::KEYS)) as $key=>$value)DB::table('site_settings')->updateOrInsert(['key'=>$key],['value'=>(string)($value??''),'updated_at'=>now()]);});}
}
