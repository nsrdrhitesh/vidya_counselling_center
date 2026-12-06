<?php
namespace App\Http\Controllers;
use App\Services\{WebsiteSettings,ArticleContent,HeroMedia};
use App\Models\{Media,Activity};
use Illuminate\Http\Request;
class WebsiteController extends Controller {
 public function edit(WebsiteSettings $s){$settings = $s->all();
  $media = Media::latest()->limit(100)->get();
  $hero = Media::find($settings['hero_media_id'] ?? null);
  if ($hero && !$media->contains($hero)) {
   $media->prepend($hero);
  }
  return view('centre.website', compact('settings', 'media'));}
 public function update(Request $r,WebsiteSettings $s,HeroMedia $heroMedia){$rules=[];foreach(['brand_name','founder_name','hero_title','phone','whatsapp','service_area','opening_hours','consent_version','review_consent_version'] as $k)$rules[$k]=['nullable','string','max:255'];foreach(['founder_intro','hero_description','default_description','address','consent_copy'] as $k)$rules[$k]=['nullable','string','max:2000'];$rules['story_html']=['nullable','string','max:100000'];$rules['email']=['nullable','email','max:254'];$rules['map_url']=['nullable','url:http,https','max:1000'];
 foreach (['instagram', 'facebook'] as $platform) {
  $rules[$platform] = ['nullable', 'string', 'max:1000', function ($attribute, $value, $fail) use ($platform) {
   if (!WebsiteSettings::isSocialUrl($platform, $value)) $fail('Enter a valid HTTPS '.ucfirst($platform).' URL.');
  }];
 }
 $rules['whatsapp'] = ['nullable', 'string', 'max:30', function ($attribute, $value, $fail) {
  if (!WebsiteSettings::whatsAppDigits($value)) $fail('Enter a WhatsApp number with its country code.');
 }];foreach(['hero_media_id','founder_media_id','logo_media_id','default_social_image'] as $k)$rules[$k]=['nullable','exists:media,id'];foreach(['contact_verified','whatsapp_verified','faq_schema_enabled'] as $k)$rules[$k]=['required','boolean'];$rules['inquiry_retention_days']=['required','integer','between:30,3650'];$d=$r->validate($rules);$d['story_html']=app(ArticleContent::class)->sanitize($d['story_html']??'');$d['brand_name']='Vidya Counseling Centre';$heroMedia->saveSettings($s,$d);Activity::record('Website settings updated','Centre settings');return back()->with('success','Website settings saved. Review retention manually; no automatic deletion is scheduled.');}
}
