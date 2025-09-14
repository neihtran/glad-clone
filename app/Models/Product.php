<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    use HasFactory;
    protected $fillable = ['category_id','name','slug','short_desc','description','price','sale_price','is_featured','stock','attributes'];
    protected $casts = ['attributes'=>'array'];
    public function category(){ return $this->belongsTo(Category::class); }
    public function images(){ return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function variants(){ return $this->hasMany(ProductVariant::class); }

    public function effectivePrice(): int {
        return $this->sale_price ?? $this->price;
    }
}

