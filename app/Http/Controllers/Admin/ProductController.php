<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminModel;
use App\Models\Publisher;
use App\Models\Subject;
use App\Models\Writer;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productimage;
use App\Models\Productprice;
use App\Models\Productcolor;
use App\Models\Productsize;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Brand;
use App\Models\Color;
use App\Models\ProductVariable;
use App\Models\Size;
use App\Models\Weight;
use Brian2694\Toastr\Facades\Toastr as FacadesToastr;
use Toastr;
use File;
use Str;
use Image;
use DB;
use App\Models\TheAlonsModel;
use Illuminate\Support\Facades\DB as FacadesDB;

class ProductController extends Controller
{
    public function getSubcategory(Request $request)
    {
        $subcategory = DB::table("subcategories")
            ->where("category_id", $request->category_id)
            ->pluck('subcategoryName', 'id');
        return response()->json($subcategory);
    }
    public function getChildcategory(Request $request)
    {
        $childcategory = DB::table("childcategories")
            ->where("subcategory_id", $request->subcategory_id)
            ->pluck('childcategoryName', 'id');
        return response()->json($childcategory);
    }


    function __construct()
    {
//        $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index', 'show']]);
//        $this->middleware('permission:product-create', ['only' => ['create', 'store']]);
//        $this->middleware('permission:product-edit', ['only' => ['edit', 'update']]);
//        $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }


    public function index(Request $request)
    {
        if ($request->keyword) {
            $data = Product::orderBy('id', 'DESC')->where('name', 'LIKE', '%' . $request->keyword . "%")->with('image', 'category')->paginate(50);
        } else {
            $data = Product::orderBy('id', 'DESC')->with('image', 'category')->paginate(50);
        }
        return view('backEnd.product.index', compact('data'));
    }
    public function create()
    {
        $data['campain'] = TheAlonsModel::get();

        $data['categories'] = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->with('childrenCategories')->get();
        $data['brands'] = Brand::where('status', '1')->select('id', 'name', 'status')->get();
        $data['colors'] = Color::where('status', '1')->get();
        $data['sizes'] = Size::where('status', '1')->get();
        $data['subjects'] = Subject::where('status', '1')->get();
        $data['writers'] = Writer::where('status', '1')->get();
        $data['publishers'] = Publisher::where('status', '1')->get();
        $data['weight'] = Weight::where('status', '1')->get();
        $data['model'] = AdminModel::where('status', '1')->get();
        return view('backEnd.product.create', $data);
    }

   public function store(Request $request)
{
    $this->validate($request, [
        'name' => 'required',
        'category_id' => 'required',
        'description' => 'required',
    ]);

    $last_id = Product::orderBy('id', 'desc')->select('id')->first();
    $last_id = $last_id ? $last_id->id + 1 : 1;

    $input = $request->except([
        'image', 'product_type', 'files', 'weight', 'model',
        'sizes', 'colors', 'purchase_prices', 'old_prices',
        'new_prices', 'stocks', 'images', 'writer_id',
        'publisher_id', 'subject_id'
    ]);

    $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name . '-' . $last_id));
    $input['status'] = $request->status ? 1 : 0;
    $input['topsale'] = $request->topsale ? 1 : 0;
    $input['free_shipping'] = $request->free_shipping ? 1 : 0;
    $input['product_code'] = 'P' . str_pad($last_id, 4, '0', STR_PAD_LEFT);

    $save_data = Product::create($input);

    // save multiple product images
    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $key => $image) {
            $name = time() . '-' . $image->getClientOriginalName();
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $uploadPath = 'uploads/product/';
            $image->move($uploadPath, $name);
            $imageUrl = $uploadPath . $name;

            Productimage::create([
                'product_id' => $save_data->id,
                'image'      => $imageUrl
            ]);
        }
    }

    // save variable products
    if ($request->stocks) {
        $sizes       = $request->sizes;
        $colors      = $request->colors;
        $stocks      = array_filter($request->stocks);
        $purchase    = $request->purchase_prices;
        $old_price   = $request->old_prices;
        $weights     = $request->weight;
        $models      = $request->model;
        $writer_ids  = $request->writer_id;
        $publisher_ids = $request->publisher_id;
        $subject_ids = $request->subject_id;
        $new_price   = $request->new_prices;
        $images      = $request->file('images');

        foreach ($stocks as $key => $stock) {

            // upload variation image
            if (!empty($images) && !empty($images[$key])) {
                $image = $images[$key];
                $name = time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));
                $uploadPath = 'uploads/product/';
                $image->move($uploadPath, $name);
                $imageUrl = $uploadPath . $name;
            } else {
                $imageUrl = null;
            }

            $variable = new ProductVariable();
            $variable->product_id     = $save_data->id;
            $variable->size           = is_array($sizes) ? ($sizes[$key] ?? null) : $sizes;
            $variable->color          = is_array($colors) ? ($colors[$key] ?? null) : $colors;
            $variable->weight         = is_array($weights) ? ($weights[$key] ?? null) : $weights;
            $variable->model          = is_array($models) ? ($models[$key] ?? null) : $models;
            $variable->writer_id      = is_array($writer_ids) ? ($writer_ids[$key] ?? null) : $writer_ids;
            $variable->publisher_id   = is_array($publisher_ids) ? ($publisher_ids[$key] ?? null) : $publisher_ids;
            $variable->subject_id     = is_array($subject_ids) ? ($subject_ids[$key] ?? null) : $subject_ids;
            $variable->purchase_price = is_array($purchase) ? ($purchase[$key] ?? null) : $purchase;
            $variable->old_price      = is_array($old_price) ? ($old_price[$key] ?? null) : $old_price;
            $variable->new_price      = is_array($new_price) ? ($new_price[$key] ?? null) : $new_price;
            $variable->stock          = $stock;
            $variable->image          = $imageUrl;
            $variable->save();
        }
    }

    FacadesToastr::success('Success', 'Data insert successfully');
    return redirect()->route('products.index');
}


    public function edit($id)
    {
        $campain = TheAlonsModel::get();
        $edit_data = Product::with('images')->find($id);
        $categories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->get();
        $categoryId = Product::find($id)->category_id;
        $subcategoryId = Product::find($id)->subcategory_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->select('id', 'subcategoryName', 'status')->get();
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)->select('id', 'childcategoryName', 'status')->get();
        $brands = Brand::where('status', '1')->select('id', 'name', 'status')->get();
        $colors = Color::where('status', '1')->get();
        $sizes = Size::where('status', '1')->get();
        $weight = Weight::where('status', '1')->get();
        $subjects = Subject::where('status', '1')->get();
        $writers = Writer::where('status', '1')->get();
        $publishers = Publisher::where('status', '1')->get();
        $model = AdminModel::where('status', '1')->get();
        $variables = ProductVariable::where('product_id', $id)->get();
        return view('backEnd.product.edit', compact('edit_data','campain','subjects','writers', 'weight','publishers', 'model', 'categories', 'subcategory', 'childcategory', 'brands', 'sizes', 'colors', 'variables'));
    }
    public function price_edit()
    {
        $products = FacadesDB::table('products')->select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->where('status', 1)->get();;
        return view('backEnd.product.price_edit', compact('products'));
    }

   public function update(Request $request)
{

    
    $this->validate($request, [
        'name'        => 'required',
        'category_id' => 'required',
        'description' => 'required',
    ]);

    $update_data = Product::findOrFail($request->id);

    // Extract main input
    $input = $request->except([
        'image','files','sizes','colors','purchase_prices','old_prices','new_prices','stocks',
        'images','up_id','up_sizes','up_colors','up_purchase_prices','up_old_prices','up_new_prices',
        'up_stocks','up_images','weight','model','up_weight','up_model','subject_id','publisher_id','writer_id'
    ]);

    // Add extra fields
    $input['slug']          = strtolower(preg_replace('/[\/\s]+/', '-', $request->name.'-'.$update_data->id));
    $input['status']        = $request->status ? 1 : 0;
    $input['topsale']       = $request->topsale ? 1 : 0;
    $input['free_shipping'] = $request->free_shipping ? 1 : 0;

    $update_data->update($input);

    // Handle main images
    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $image) {
            $name = time().'-'.strtolower(preg_replace('/\s+/', '-', $image->getClientOriginalName()));
            $image->move('uploads/product/', $name);
            $pimage = new Productimage();
            $pimage->product_id = $update_data->id;
            $pimage->image      = 'uploads/product/'.$name;
            $pimage->save();
        }
    }

    // Collect writer/publisher/subject arrays
    $subject_id   = $request->subject_id ?? [];
    $publisher_id = $request->publisher_id ?? [];
    $writer_id    = $request->writer_id ?? [];

    // Update existing product variables
    if ($request->up_id) {
        foreach ($request->up_id as $key => $up_id) {
            $upvariable = ProductVariable::find($up_id);
            if ($upvariable) {
                // Update image if exists
                if (isset($request->up_images[$key])) {
                    $image = $request->up_images[$key];
                    $name  = time().'-'.strtolower(preg_replace('/\s+/', '-', $image->getClientOriginalName()));
                    $image->move('uploads/product/', $name);
                    if($upvariable->image) { \File::delete($upvariable->image); }
                    $imageUrl = 'uploads/product/'.$name;
                } else {
                    $imageUrl = $upvariable->image;
                }

                $upvariable->product_id     = $update_data->id;
                $upvariable->size           = $request->up_sizes[$key] ?? null;
                $upvariable->color          = $request->up_colors[$key] ?? null;
                $upvariable->weight         = $request->up_weight[$key] ?? null;
                $upvariable->model          = $request->up_model[$key] ?? null;
                $upvariable->purchase_price = $request->up_purchase_prices[$key] ?? 0;
                $upvariable->old_price      = $request->up_old_prices[$key] ?? null;
                $upvariable->new_price      = $request->up_new_prices[$key] ?? 0;
                $upvariable->stock          = $request->up_stocks[$key] ?? 0;
                $upvariable->subject_id     = $subject_id[$key] ?? null;
                $upvariable->publisher_id   = $publisher_id[$key] ?? null;
                $upvariable->writer_id      = $writer_id[$key] ?? null;
                $upvariable->image          = $imageUrl;
                $upvariable->save();
            }
        }
    }

    // Add new product variables
    if ($request->stocks) {
        foreach ($request->stocks as $key => $stock) {
            $variable = new ProductVariable();
            $variable->product_id     = $update_data->id;
            $variable->size           = $request->sizes[$key] ?? null;
            $variable->color          = $request->colors[$key] ?? null;
            $variable->weight         = $request->weight[$key] ?? null;
            $variable->model          = $request->model[$key] ?? null;
            $variable->purchase_price = $request->purchase_prices[$key] ?? 0;
            $variable->old_price      = $request->old_prices[$key] ?? null;
            $variable->new_price      = $request->new_prices[$key] ?? 0;
            $variable->stock          = $stock ?? 0;
            $variable->subject_id     = $subject_id[$key] ?? null;
            $variable->publisher_id   = $publisher_id[$key] ?? null;
            $variable->writer_id      = $writer_id[$key] ?? null;

            if (isset($request->images[$key])) {
                $image = $request->images[$key];
                $name  = time().'-'.strtolower(preg_replace('/\s+/', '-', $image->getClientOriginalName()));
                $image->move('uploads/product/', $name);
                $variable->image = 'uploads/product/'.$name;
            } else {
                $variable->image = null;
            }

            $variable->save();
        }
    }

    Toastr::success('Success', 'Data updated successfully');
    return redirect()->route('products.index');
}


  

    public function inactive(Request $request)
    {
        $inactive = Product::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Product::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = Product::find($request->hidden_id);
        foreach ($delete_data->variables as $variable) {
            File::delete($variable->image);
            $variable->delete();
        }
        foreach ($delete_data->images as $pimage) {
            File::delete($pimage->image);
            $pimage->delete();
        }
        $delete_data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
    public function imgdestroy(Request $request)
    {
        $delete_data = Productimage::find($request->id);
        File::delete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
    public function pricedestroy(Request $request)
    {
        $delete_data = ProductVariable::find($request->id);
        File::delete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Success', 'Product price delete successfully');
        return redirect()->back();
    }
    public function update_deals(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['topsale' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Hot deals product status change']);
    }
    public function update_feature(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['feature_product' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Feature product status change']);
    }
    public function update_status(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['status' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Product status change successfully']);
    }
}
