<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
public function index()
{
$products = Product::all();
return view('admin.product.index', compact('products'));
}
public function create()
{
$categories = Category::orderBy('name')->get();
return view('admin.product.create', compact('categories'));
}
public function store(Request $request)
{
$data = $request->validate([
'category_id' => 'required|exists:categories,id',
'title' => 'required',
'description' => 'required',
'image' => 'required|image:allow_svg',
]);
$new_img_name = Storage::putfile('product', $request->file('image'));
$data['image'] = $new_img_name;
Product::create($data);
return redirect()->route('admin.product.index');
}
public function show(Product $product)
{
return view('admin.product.show', compact('product'));
}
public function edit(Product $product)
{
$categories = Category::orderBy('name')->get();
return view('admin.product.edit', compact('product', 'categories'));
}
public function update(Request $request, Product $product)
{
if ($request->hasFile('image'))
{
$request->validate(['image' => 'required|image:allow_svg']);
Storage::delete($product->image);
$new_img_name = Storage::putfile('product', $request->file('image'));
$product->update(['image' => $new_img_name]);
}
$data = $request->validate([
'category_id' => 'required|exists:categories,id',
'title' => 'required',
'description' => 'required',
]);
$product->update($data);
return redirect()->route('admin.product.index');
}
public function destroy(Product $product)
{
Storage::delete($product->image);
$product->delete();
return redirect()->route('admin.product.index');
}
}