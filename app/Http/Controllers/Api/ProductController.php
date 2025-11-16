<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index(){

        return Product::with('category')->get();
    }

    public function store(Request $request){
        $validatedData=$request->Validate([
            'name'=>['required','string','max:30'],
            'category_id'=>'required',
            'buying_price'=>['required','decimal'],
            'selling_price'=>['required','decimal'],
            'quantity'=>['required','integer'],
            'threshold'=>['required','integer'],
            'expiry_date'=>'date',
            'supplier_id'=>'required',
            'status'=>['required','string'],
        ]);

        $product = Product::create($validatedData);
        return response()->json($product,201);
    }


    public function show($id){
        $product = Product::find($id);

        if($product){
            return Response()->json($product);
        }else{
            return Response()->json(['message'=>'product does not exist'],404);
        }
    }

    
    public function update(Request $request,$id){

        $product = Product::find($id);
        if(!$product){
            return response()->json(['message'=>'product does not exist'],404);
        }else{
            $validatedData =$request->Validate([
                'name'=>['required','string','max:30'],
                'category_id'=>'required',
                'buying_price'=>['required','decimal'],
                'selling_price'=>['required','decimal'],
                'quantity'=>['required','integer'],
                'threshold'=>['required','integer'],
                'expiry_date'=>'date',
                'supplier_id'=>'required',
                'status'=>['required','string'],
            ]);
       
            $product->update($validatedData);

            return response()->json($product);
        }
    }

    public function destroy($id){
        $product = Product::find($id);

        if($product){
            $product->delete();
            return response(['message'=>'Success deleted']);
        }else{
            return Response()->json(['message'=>'product does not exist']);
        }

    }
}
