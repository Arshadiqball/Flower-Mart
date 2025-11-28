<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class FreshFlowerModel extends Model
{
    //
    protected $table = "freshflowers";
    protected $primaryKey = "id";

    protected $guarded = [];

     public function activity() {
        return $this->belongsTo(ActivityType::class, 'activity_id');
    }
    public function products()
    {
        return $this->hasMany(ProductModel::class, 'id')
            ->whereJsonContains('freshflower_ids', $this->id)
            ->where('product_status', 1)
            ->where('deleted', 0);
    }

    public function parent() {
        return $this->belongsTo(OcasionModel::class, 'parent_id');
    }

    public static function sort_item($items) {
        foreach ($items as $index => $id) {
            self::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        return true;
    }

       public function getImageAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value,'category_image_upload_dir');
        }
        else
        {
            return '';//asset('uploads/company/17395e3aa87745c8b488cf2d722d824c.jpg');
        }
    }
    public function getBannerImageAttribute($value)
    {
        if($value)
        {
            return get_uploaded_image_url($value);
        }
        else
        {
            return '';//asset('uploads/company/17395e3aa87745c8b488cf2d722d824c.jpg');
        }
    }

}
