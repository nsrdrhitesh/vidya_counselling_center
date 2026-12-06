<?php
namespace App\Models;
use Illuminate\Support\Facades\Storage;
class Media extends \Illuminate\Database\Eloquent\Model {
    protected $table='media'; protected $guarded=['id'];
    public function getUrlAttribute(): string { return url('/media/'.$this->filename); }
    public const FILENAME_PATTERN = '/^(?:hero-)?[a-f0-9]{40}\.(jpg|png|webp)$/D';
    public function isAvailable(): bool
    {
        return preg_match(self::FILENAME_PATTERN, $this->filename)
            && Storage::disk('local')->exists('blog-media/'.$this->filename);
    }
    public function getSrcsetAttribute(): string { $parts=[];foreach([640,1200] as $size)if($this->width>$size)$parts[]=$this->url.'?w='.$size.' '.$size.'w';$parts[]=$this->url.' '.$this->width.'w';return implode(', ',$parts); }
}
