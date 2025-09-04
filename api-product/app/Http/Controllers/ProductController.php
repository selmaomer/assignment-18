<?php

namespace App\Http\Controllers;
 use Illuminate\Support\Str;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
         
  public function index(){
        $products=Product::all();
        return response()->json($products);
            }
       public function show($id){
                $product=Product::findOrFail($id);
                if(!$product){
                    return response()->json([
                        "data"=>null,
                        "errors"=>[
                            "this product not found"
                        ]
                        ]);
                }
                return response()->json(
                   [ "data"=>$product,
                    "message"=>"success"
                ]
                );
        }

     public function destroy($id)
   {
    $product = Product::find($id);
    if(!$product){
                    return response()->json([
                        "data"=>null,
                        "errors"=>[
                            "this product not found"
                        ]
                        ]);
                }
               
              $product->delete();
        return response()->json([], 204); 
  }

    public function store(Request $request){
   $rules=[
        'name' => "required|string|min:2",
        'desc' => "required|string|max:20000",
        'price' => "required|numeric",
        'image'=>"required|image|mimes:png,jpg,jpeg,gif,webp"
    ];
    $validator=Validator::make($request->all(),$rules);
    if($validator->fails()){
        //validion failed,handle errors
        $errors=$validator->errors();
        return response()->json($errors,422);
        //e.g return back with errors;return back()->withErrors($errors);
    }else{
        //validation passed,proceed with data

       $imageName = time() . '-' . Str::random(10) . '.' . $request->file('image')->extension();
        $request->image->move(public_path('uploads'),$imageName);
         $data = $request->all();
         $data['image'] = $imageName;
        $product=Product::create($data);
        return response()->json($product,201);
    }

  }
public function update($id,Request $request){
        
        $product = Product::find($id);

    if (!$product) {
        return response()->json(['error' => 'Product not found'], 404);
    }
   $rules=[
        'name' => "required|string|min:2",
        'desc' => "required|string|max:20000",
        'price' => "required|numeric",
        'image'=>"required|image|mimes:png,jpg,jpeg,gif,webp"
    ];
    
    $validator=Validator::make($request->all(),$rules);
    if($validator->fails()){
     $errors=$validator->errors();
        return response()->json($errors,422);
       
    }
        
    $data=request()->all();
     if($request->image){
       $imageName = time() . '-' . Str::random(10) . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'),$imageName);
          $data['image'] = $imageName;
           } else  {   
       $data['image']=$product->image;
      }
      
 $product->update($data);
 return response()->json($product,201);
    
  }
}