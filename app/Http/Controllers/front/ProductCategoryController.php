<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ReportReason;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\Categories;
use App\Models\Service;
use App\Models\MainCategories;
use App\Models\Wishlist;
use App\Models\HourlyRate;
use App\Models\Stores;
use App\Models\ServiceImage;
use App\Models\Cities;
use App\Models\ServiceTimings;
use App\Models\ActivityType;
use App\Models\AccountType;
use App\Models\ServiceType;
use App\Models\Rating;
use App\Models\VendorModel;
use App\Models\Servicefeatures;
use App\Models\ServiceCategorySelected;
use App\Models\Productfeatures;
use App\Models\RecentlyViewedProduct;
use App\Models\VendorFollower;
use App\Models\ProductAttribute;
use App\Models\ProductCategory;
use App\Models\VendorDetailsModel;
use Illuminate\Support\Facades\DB;
use App\Models\OcasionModel;
use App\Models\FreshFlowerModel;
use Validator;
use Illuminate\Support\Facades\Auth;

class ProductCategoryController extends Controller
{
    /**
     * Get products by category.
     *
     * @param int $categoryId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductDetails(Request $request, $slug)
    {
        

        $product = ProductModel::whereHas('product_category.category', function ($q) {
            $q->where('active', 1)->where('deleted', 0);
        })->where('slug', $slug)->first();
       


        if (!$product) {
             return redirect()->route('custom.404')->with('message', "The product '$slug' could not be found.");
        }
        // dd($product);
        $page_heading = $product->meta_title;
        return view('front_end.product_details', compact('product', 'page_heading'));
    }
    public function index(Request $request, $slug = null)
    {
        $category = Categories::where('slug', $slug)->first();
    
        if ($category) {
            $page_heading = "Flowermart || " . $category->name;
            $categories = Categories::where('active', 1)
                ->whereHas('products', function ($query) {
                    $query->where('product_status', 1)->where('deleted', 0);
                }, '>=', 1)
                ->get();
    
            $catId = $category->id;
            $minPrice = 0;
            $maxPrice = 8000;
    
            if ($catId) {
                $priceStats = \App\Models\ProductModel::whereHas('product_category.category', function ($q) {
                        $q->where('active', 1)->where('deleted', 0);
                    })
                    ->selectRaw('
                        MIN(CAST(sale_price AS DECIMAL(10,2))) as min_price,
                        MAX(CAST(sale_price AS DECIMAL(10,2))) as max_price
                    ')
                    ->where('product_status', 1)
                    ->where('deleted', 0)
                    ->whereHas('product_category', function ($q) use ($catId) {
                        $q->whereIn('category_id', [$catId]);
                    })
                    ->first();
    
                $minPrice = $priceStats->min_price == $priceStats->max_price ? 0 : $priceStats->min_price;
                $maxPrice = $priceStats->max_price;
            }
            $keyword ="";
    
            return view('front_end.search', compact('page_heading', 'categories', 'catId', 'category', 'minPrice', 'maxPrice','keyword'));
        }
    
     
        $category = null;
        $catId = null;
    
        $keyword = $slug;
        $page_heading = "Search Results for: " . $keyword;
    
        $searchTerms = explode(' ', strtolower($keyword));
        $products = \App\Models\ProductModel::where('product_status', 1)
            ->where('deleted', 0)
            ->where(function ($query) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $query->where(function ($subQ) use ($term) {
                        $subQ->whereRaw('LOWER(product_name) LIKE ?', ["%{$term}%"])
                             ->orWhereRaw('LOWER(product_desc_full) LIKE ?', ["%{$term}%"]);
                    });
                }
            })
            ->get();
    
        $categories = Categories::where('active', 1)
            ->whereHas('products', function ($query) {
                $query->where('product_status', 1)->where('deleted', 0);
            }, '>=', 1)
            ->get();
    
        // Default price range for search results
        $minPrice = 0;
        $maxPrice = 8000;
    
        return view('front_end.search', compact(
            'page_heading',
            'products',
            'keyword',
            'category',
            'categories',
            'catId',
            'minPrice',
            'maxPrice'
        ));
    }


    public function index_old(Request $request, $slug = null)
    {
        $category = Categories::where('slug', $slug)->first();
        $page_heading = "Flowermart || " . $category->name ?? '';
        $categories = Categories::where('active', 1)
            ->whereHas('products', function ($query) {
                $query->where('product_status', 1)->where('deleted', 0);
            }, '>=', 1)
            ->get();
        $catId = $category->id;

        $minPrice = 0;
        $maxPrice = 8000;
        if ($catId) {
            $priceStats = \App\Models\ProductModel::whereHas('product_category.category', function ($q) {
                $q->where('active', 1)->where('deleted', 0);
            })->selectRaw('
            MIN(CAST(sale_price AS DECIMAL(10,2))) as min_price,
            MAX(CAST(sale_price AS DECIMAL(10,2))) as max_price
        ')
                ->where('product_status', 1)
                ->where('deleted', 0)
                ->whereHas('product_category', function ($q) use ($catId) {
                    $q->whereIn('category_id', [$catId]);
                })
                ->first();

            $minPrice = $priceStats->min_price == $priceStats->max_price ? 0 : $priceStats->min_price;
            $maxPrice = $priceStats->max_price;
        }

        return view('front_end.search', compact('page_heading', 'categories', 'catId', 'category', 'minPrice', 'maxPrice'));
    }

    public function getProduct(Request $request)
    {
        $categoryIds = $request->categories;
        $query = ProductModel::whereHas('product_category.category', function ($q) {
            $q->where('active', 1)->where('deleted', 0);
        })->where('product_status', 1)->where('deleted', 0);

        if ($request->filled('search')) {
            $term = strtolower($request->search);
            $query->where(function ($subQ) use ($term) {
                $subQ->whereRaw('LOWER(product_name) ILIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(product_desc_full) ILIKE ?', ["%{$term}%"]);
            });
            // $searchTerms = explode(' ', strtolower($request->search));
            // $query->where(function ($q) use ($searchTerms) {
            //     foreach ($searchTerms as $term) {
            //         $q->where(function ($subQ) use ($term) {
            //             $subQ->whereRaw('LOWER(product_name) LIKE ?', ["%{$term}%"])
            //                 ->orWhereRaw('LOWER(product_desc_full) LIKE ?', ["%{$term}%"]);
            //         });
            //     }
            // });
        }

        if (!empty($categoryIds)) {
            $query->whereHas('product_category', function ($q) use ($categoryIds) {
                $q->whereIn('category_id', $categoryIds);
            });
        }

        if ($request->has('ratings') && !empty($request->ratings)) {
            // $productsWithRating = DB::table('ratings')
            //     ->select('product_id')
            //     ->groupBy('product_id')
            //     ->havingRaw('AVG(rating) >= '.min($request->ratings))
            //     ->pluck('product_id');

            // $query->whereIn('id', $productsWithRating);
            $query->whereHas('reviews', function ($q) use ($request) {
                $q->select('product_id')
                    ->groupBy('product_id')
                    ->havingRaw('AVG(rating) >= ?', [min($request->ratings)]);
            });
        }



        // Clone query to get min and max prices before pagination and sorting
        $priceQuery = (clone $query);

        $minPrice = $priceQuery->min(DB::raw('CAST(sale_price AS DECIMAL(10,2))'));
        $maxPrice = $priceQuery->max(DB::raw('CAST(sale_price AS DECIMAL(10,2))'));

        if ($request->has('min') && $request->has('max')) {
            $min = (float) $request->min ?? 0;
            $max = (float) $request->max ?? 1000000;
            if ($max == 0) $max = 1000000;

            $query->whereRaw('CAST(sale_price AS DECIMAL(10,2)) >= ? AND CAST(sale_price AS DECIMAL(10,2)) <= ?', [$min, ceil($max)]);
        }

        // Sorting
        switch ($request->input('sort_by')) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'best_seller':
                $query->where('is_best_seller', 1);
                break;
            case 'price_asc':
                $query->orderByRaw('CAST(sale_price AS DECIMAL(10,2)) ASC');
                break;

            case 'price_desc':
                $query->orderByRaw('CAST(sale_price AS DECIMAL(10,2)) DESC');
                break;
                break;
            default:
                $query->orderBy('id', 'desc'); // Default order
        }

        if ($request->input('type')) {
            switch ($request->input('type')) {
                case 'trending':
                    $query->where('trending', 1);
                    break;
                case 'new-arrival':
                    $query->where('new_arrival', 1);
                    break;
                case 'best-seller':
                    $query->where('is_bestdeal', 1);
                    break;
            }
        }
        //echo $query->toSql();
        $sql = $query->toSql();
        $bindings = $query->getBindings();

        // Replace placeholders with actual values (safely quoted)
        foreach ($bindings as $binding) {
            $value = is_numeric($binding) ? $binding : "'" . addslashes($binding) . "'";
            $sql = preg_replace('/\?/', $value, $sql, 1);
        }
        //echo $sql;

        $products = $query->paginate(12);

        $html = view('front_end.inc.product_list', compact('products'))->render();
        $pagination = $products->appends($request->except('page'))->links()->render();

        return response()->json([
            'html' => $html,
            'pagination' => $pagination,
            'total' => $products->total(),
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'products' => $products
        ]);
    }
    public function getProduct2(Request $request)
    {

        $categoryIds = $request->categories;
        $cityId = $request->city_id; // Get city ID from request

        $query = ProductModel::whereHas('product_category.category', function ($q) {
            $q->where('active', 1)->where('deleted', 0);
        })->where('product_status', 1)->where('deleted', 0)
            ->where(function ($q) use ($cityId) {
                $q->where('delivery_type', 'all')
                    ->orWhere(function ($q2) use ($cityId) {
                        $q2->where('delivery_type', 'selected')
                            ->whereHas('cities', fn($c) => $c->where('city_id', $cityId));
                    });
            });

        // Search filter
        if ($request->filled('search')) {
            $term = strtolower($request->search);
            $query->where(function ($subQ) use ($term) {
                $subQ->whereRaw('LOWER(product_name) ILIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(product_desc_full) ILIKE ?', ["%{$term}%"]);
            });
        }

        if (!empty($categoryIds)) {
            $query->whereHas('product_category', function ($q) use ($categoryIds) {
                $q->whereIn('category_id', $categoryIds);
            });
        }

        // if ($request->has('ratings') && !empty($request->ratings)) {
        //     $query->whereHas('reviews', function ($q) use ($request) {
        //         $q->select('product_id')
        //             ->groupBy('product_id')
        //             ->havingRaw('AVG(rating) >= ?', [min($request->ratings)]);
        //     });
        // }

        // Rating filter
        if ($request->has('ratings') && !empty($request->ratings)) {
            $minRating = min($request->ratings);
            $query->whereRaw('(
                SELECT AVG(rating) FROM ratings WHERE ratings.product_id = product.id
            ) >= ?', [$minRating]);
        }

    

        // Clone query for price calculation before applying price filters
        $priceQuery = clone $query;

        // Calculate min and max prices for current filtered results
        $minPrice = $priceQuery->min(\DB::raw('CAST(sale_price AS DECIMAL(10,2))')) ?? 0;
        $maxPrice = $priceQuery->max(\DB::raw('CAST(sale_price AS DECIMAL(10,2))')) ?? 8000;

        // Apply price range filter
        if ($request->has('min') && $request->has('max')) {
            $min = (float) $request->min ?? 0;
            $max = (float) $request->max ?? 1000000;

            if ($max == 0) $max = 1000000;

            $query->whereRaw('CAST(sale_price AS DECIMAL(10,2)) >= ? AND CAST(sale_price AS DECIMAL(10,2)) <= ?', [$min, $max]);
        }

        switch ($request->input('sort_by')) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'best_seller':
                $query->where('is_best_seller', 1);
                break;
            case 'price_asc':
                $query->orderByRaw('CAST(sale_price AS DECIMAL(10,2)) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('CAST(sale_price AS DECIMAL(10,2)) DESC');
                break;
            default:
                $query->orderBy('id', 'desc');
        }

        if ($request->input('type')) {
            switch ($request->input('type')) {
                case 'trending':
                    $query->where('trending', 1);
                    break;
                case 'new-arrival':
                    $query->where('new_arrival', 1);
                    break;
                case 'best-seller':
                    $query->where('is_bestdeal', 1);
                    break;
            }
        }
        // Replace placeholders with actual values (safely quoted)
        $sql = $query->toSql();
        $bindings = $query->getBindings();
        foreach ($bindings as $binding) {
            $value = is_numeric($binding) ? $binding : "'" . addslashes($binding) . "'";
            $sql = preg_replace('/\?/', $value, $sql, 1);
        }
        $products = $query->paginate(12);
        $html = view('front_end.inc.product_list', compact('products'))->render();
        $pagination = $products->appends($request->except('page'))->links()->render();

        return response()->json([
            'html' => $html,
            'pagination' => $pagination,
            'total' => $products->total(),
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'products' => $products
        ]);
    }


  


    /**
     * Show products by FreshFlower
     */
 



    public function submitReview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'product_id' => 'required_if:type,1',
        ], [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'rating.required' => 'The rating field is required.',
            'rating.integer' => 'The rating must be an integer.',
            'rating.min' => 'The rating must be at least 1.',
            'rating.max' => 'The rating may not be greater than 5.',
            'review.required' => 'The review title is required.',
            'review.string' => 'The review title must be a string.',
            'review.max' => 'The review title may not be greater than 255 characters.',
            'message.required' => 'The message field is required.',
            'message.string' => 'The message must be a string.',
            'message.max' => 'The message may not be greater than 1000 characters.',
            'type.required' => 'The review type is required.',
            'type.integer' => 'The review type must be an integer.',
            'type.in' => 'The review type must be one of the following values: 1, 2, or 3.',
            'product_id.required_if' => 'The product ID is required when the review type is product.',
            'vendor_id.required_if' => 'The vendor ID is required when the review type is vendor.',
            'service_id.required_if' => 'The service ID is required when the review type is service.',
            'product_variant_id.required_if' => 'The product variant ID is required when the review type is product.',
            'product_variant_id.integer' => 'The product variant ID must be an integer.',
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 200);
        }
        $review = new Rating();
        $review->name = $request->name;
        $review->type = $request->type;
        $review->email = $request->email;
        $review->rating = $request->rating;
        $review->title = $request->review;
        $review->type = 1;
        $review->comment = $request->message;
        if (Auth::check()) {
            $review->user_id = Auth::id();
        } else {
            $review->user_id = 0;
        }
        $review->product_id = $request->product_id;
        $review->save();
        // Return success response
        return response()->json([
            'status' => 1,
            'message' => 'Your review has been submitted successfully!'
        ], 200);
    }






    public function occasions(Request $request, $slug = null)
    {
        $occasion = OcasionModel::where('slug', $slug)->firstOrFail();
        $sidebarItems = FreshFlowerModel::where('active',1)->where('deleted',0)->get();

        return $this->renderShopPage($request, 'occasion', $occasion,$occasion->id, $occasion->name, $sidebarItems);
    }

    // Freshflower page
    public function freshflower(Request $request, $slug = null)
    {
        $flower = FreshFlowerModel::where('slug', $slug)->firstOrFail();
        $sidebarItems = OcasionModel::where('active',1)->where('deleted',0)->get();

        return $this->renderShopPage($request, 'freshflower',$flower, $flower->id, $flower->name, $sidebarItems);
    }

    // Common function to render shop page
    private function renderShopPage(Request $request, $type, $data, $itemId, $itemName, $sidebarItems)
    {
        $query = ProductModel::where('product_status',1)->where('deleted',0);
        $page_heading = "Flowermart || " . $itemName ?? '';

        // Filter by Occasion / FreshFlower
        if($type == 'occasion'){
            $query->whereJsonContains('ocasion_ids', $itemId);
        } else {
            $query->whereJsonContains('freshflower_ids', $itemId);
        }

        // $minPrice = $query->min('sale_price') ?? 0;
        // $maxPrice = $query->max('sale_price') ?? 0;
         $priceStats = (clone $query)
            ->selectRaw('
                MIN(CAST(sale_price AS DECIMAL(10,2))) as min_price,
                MAX(CAST(sale_price AS DECIMAL(10,2))) as max_price
            ')
            ->first();

        $minPrice = $priceStats->min_price ?? 0;
        $maxPrice = $priceStats->max_price ?? 800;
         $categories = Categories::where('active', 1)
            ->whereHas('products', function ($query) {
                $query->where('product_status', 1)->where('deleted', 0);
            }, '>=', 1)
            ->get();
        $catId = "";

        return view('front_end.shop', [
            'type' => $type,
            'itemId' => $itemId,
            'itemName' => $itemName,
            'sidebarItems' => $sidebarItems,
            'categories'   => $categories,
            'catId'        => $catId,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'data'     => $data,
            'page_heading'=>$page_heading
        ]);
    }

    // AJAX filter products
    public function filterProducts(Request $request)
    {
        $query = ProductModel::where('product_status',1)->where('deleted',0);

        // Filter by type
        if($request->type && $request->item_id){
            if($request->type == 'occasion') $query->whereJsonContains('ocasion_ids', $request->item_id);
            if($request->type == 'freshflower') $query->whereJsonContains('freshflower_ids', $request->item_id);
        }



        // Filter by categories
        // if($request->categories){
        //     $query->whereHas('product_category', function($q) use ($request){
        //         $q->whereIn('category_id', $request->categories);
        //     });
        // }
        if($request->categories){
            $query->whereHas('product_category', function($q) use ($request){
                $q->whereIn('category_id', $request->categories);
            });
        }


        // Filter by rating
        if ($request->has('ratings') && !empty($request->ratings)) {
            $minRating = min($request->ratings);
            $query->whereRaw('(
                SELECT AVG(rating) FROM ratings WHERE ratings.product_id = product.id
            ) >= ?', [$minRating]);
        }

        // Filter by price
         $priceQuery = clone $query;

        // Calculate min and max prices for current filtered results
        $minPrice = $priceQuery->min(\DB::raw('CAST(sale_price AS DECIMAL(10,2))')) ?? 0;
        $maxPrice = $priceQuery->max(\DB::raw('CAST(sale_price AS DECIMAL(10,2))')) ?? 8000;

        // Apply price range filter
        if ($request->has('min') && $request->has('max')) {
            $min = (float) $request->min ?? 0;
            $max = (float) $request->max ?? 1000000;

            if ($max == 0) $max = 1000000;

            $query->whereRaw('CAST(sale_price AS DECIMAL(10,2)) >= ? AND CAST(sale_price AS DECIMAL(10,2)) <= ?', [$min, $max]);
        }

        // Sorting
        switch($request->sort_by){
            case 'latest': $query->orderBy('created_at','desc'); break;
            case 'best_seller': $query->orderBy('sold_count','desc'); break;
            case 'price_asc': $query->orderBy('sale_price','asc'); break;
            case 'price_desc': $query->orderBy('sale_price','desc'); break;
            default: $query->orderBy('id','desc'); break;
        }

        $products = $query->paginate(12);

        $html = view('front_end.inc.product_list', compact('products'))->render();
        $pagination = $products->links('pagination::bootstrap-4')->render();

        return response()->json([
            'html' => $html,
            'pagination' => $pagination,
            'total' => $products->total(),
            'min_price' => $query->min('sale_price') ?? 0,
            'max_price' => $query->max('sale_price') ?? 0
        ]);
    }
}
