<?php
namespace App\Http\Controllers\Admin;

use App\Models\FreshFlowerModel;
use App\Models\ActivityType;
use App\Models\AccountType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Str;

class ShopbyfreshflowerController extends Controller
{
    public function index()
    {
        $page_heading = "Fresh FLowers";
        $categories = FreshFlowerModel::with('activity')->where('deleted',0)->orderBy('id','desc')->get();
        foreach($categories as $key => $val){
            $prnt = FreshFlowerModel::where('id', $val->parent_id)->first();
            $categories[$key]->parent_name = $prnt->name ?? '';
        }
        return view('admin.freshflowers.list', compact('page_heading','categories'));
    }

    public function create()
    {
        
        $page_heading = "Fresh Flower";
        $mode = "create";
        $id = "";
        $name = "";
        $parent_id = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $activity_id = "";
        $home_page = "";
        $sub_title = "";
        $meta_title = "";
        $meta_description = "";
        $meta_keywords = "";
        $is_gift = "";
        $is_handmade = "";
        $show_gift_page = "";
        $main_id = "";
        $slug = "";
        $short_description = "";
        $page_description = "";
        $schema_code = "";

        $activity_types = ActivityType::select('id','name as activity_name')
            ->where(['deleted'=>0,'account_id'=>AccountType::COMMERCIAL_CENTER])->get();

        $categories = FreshFlowerModel::where(['deleted'=>0,'parent_id'=>0])->get();

        return view("admin.freshflowers.create", compact(
            'page_heading','meta_title','meta_keywords','meta_description','mode','id','name','parent_id','image','active','banner_image','activity_id',
            'home_page','sub_title','is_gift','is_handmade','show_gift_page','main_id','slug',
            'short_description','page_description','schema_code','categories','activity_types'
        ));
    }

    public function edit($id)
    {
        
        $category = FreshFlowerModel::findOrFail($id);
        $page_heading = "Fresh Flower";
        $mode = "edit";
        $id = $category->id;
        $name = $category->name;
        $parent_id = $category->parent_id;
        $image = $category->image;
        $active = $category->active;
        $banner_image = $category->banner_image;
        $activity_id = $category->activity_id;
        $home_page = $category->home_page;
        $sub_title = $category->sub_title;
        $meta_title = $category->meta_title;
        $meta_keywords = $category->meta_keywords;
        $meta_description = $category->meta_description;
        $is_gift = $category->is_gift;
        $main_id = $category->main_category_id;
        $is_handmade = $category->is_handmade;
        $show_gift_page = $category->show_gift_page;
        $slug = $category->slug;
        $short_description = $category->short_description;
        $page_description = $category->page_description;
        $schema_code = $category->schema_code;

        $activity_types = ActivityType::select('id','name as activity_name')
            ->where(['deleted'=>0,'account_id'=>AccountType::COMMERCIAL_CENTER])->get();

        $categories = FreshFlowerModel::where(['deleted'=>0,'parent_id'=>0])
            ->where('id','!=',$id)->where('activity_id',$activity_id)->get();

        return view("admin.freshflowers.create", compact(
            'page_heading','mode','id','name','meta_title','meta_keywords','meta_description','parent_id','image','active','banner_image','activity_id',
            'home_page','sub_title','is_gift','is_handmade','show_gift_page','main_id','slug',
            'short_description','page_description','schema_code','categories','activity_types'
        ));
    }

    public function store(Request $request)
    {
        $status = 0;
        $message = "";
        $errors = [];

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:ocasions,slug,' . ($request->id ?? 'NULL') ,
            'image' => $request->id ? 'nullable|mimes:webp' : 'required|mimes:webp',
        ]);

        if($validator->fails()){
            $errors = $validator->messages();
            $message = "Validation error occured";
        } else {
            $check_exist = FreshFlowerModel::where('deleted',0)
                ->where('name',$request->name)
                ->where('parent_id',$request->parent_id)
                ->where('id','!=',$request->id)->get();

            if($check_exist->isEmpty()){
                $ins = [
                    'name' => $request->name,
                    'meta_title' => $request->meta_title,
                    'meta_description' => $request->meta_description,
                    'meta_keywords' => $request->meta_keywords,
                    'slug' => $request->slug ?: Str::slug($request->name),
                    'short_description'=>$request->short_description,
                    'page_description'=>$request->page_description,
                    'schema_code'=>$request->schema_code,
                    'updated_at'=>now(),
                    'updated_uid'=>session('user_id'),
                    'parent_id'=>$request->parent_id ?? 0,
                    //'home_page'=>$request->home_page ?? 0,
                    'sub_title'=>$request->sub_title,
                    'active'=>$request->active,
                    'activity_id'=>$request->activity_id,
                    'is_gift'=>$request->is_gift??0,
                    'is_handmade'=>$request->is_handmade??0,
                    'main_category_id'=>$request->main_category_id??0,
                    'show_gift_page'=>$request->show_gift_page??0
                ];

                if($request->file("image")){
                    $response = image_upload($request,'category','image');
                    if($response['status']) $ins['image'] = $response['link'];
                }

                if($request->file("banner_image")){
                    $response = image_upload($request,'category','banner_image');
                    if($response['status']) $ins['banner_image'] = $response['link'];
                }

                if($request->id){
                    FreshFlowerModel::find($request->id)->update($ins);
                    $status = 1;
                    $message = "Fresh Flower updated successfully";
                } else {
                    $ins['created_uid'] = session('user_id');
                    $ins['created_at'] = now();
                    FreshFlowerModel::create($ins);
                    $status = 1;
                    $message = "Fresh Flower added successfully";
                }
            } else {
                $status = 0;
                $message = "Name should be unique";
                $errors['name'] = $request->name." already added";
            }
        }

        return response()->json(['status'=>$status,'message'=>$message,'errors'=>$errors]);
    }
    
    public function destroy($id)
    {
        $category = FreshFlowerModel::find($id);
        if($category){
            $category->deleted = 1;
            $category->active = 0;
            $category->slug = "";
            $category->updated_at = now();
            $category->updated_uid = session('user_id');
            $category->save();
            $status = 1;
            $message = "Fresh Flower removed successfully";
        } else {
            $status = 0;
            $message = "Something went wrong";
        }

        return response()->json(['status'=>$status,'message'=>$message]);
    }

    public function change_status(Request $request)
    {
               $status = "0";
        $message = "";
        if (FreshFlowerModel::where('id', $request->id)->update(['active' => $request->status])) {
            $status = "1";
            $msg = "Successfully activated";
            if (!$request->status) {
                $msg = "Successfully deactivated";
            }
            regenerate_sitemap();
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }

    public function sort(Request $request)
    {
        if($request->ajax()){
            $items = explode(',',$request->items);
            FreshFlowerModel::sort_item($items);
            return response()->json(['status'=>1]);
        }
    }
}
