<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

use function PHPUnit\Framework\returnSelf;

class SupplierController extends Controller
{
     public function index(){
        return Supplier::with('products')->get();
    }

    public function show($id){
        $supplier=Supplier::find($id);

        if($supplier){
            return Response()->json($supplier)->load('products');
        }else{
            return Response()->json(['message'=>'Supplier does not exist'],404);
        }
    }

    public function store(Request $request){
        $data=$request->validate([
            'name'=>['required','string','max:30'],
            'email'=>['required','string'],
            'phone'=>['required','string'],
            'takes-back-returns'=>['required','boolean'],
            'adress'=>['required','string'],
            'logo'=>['required','string'],
        ]);

        $supllier=Supplier::create($data);
        return response()->json($supllier,201);
    }

    public function update(Request $request,$id){
        $supplier=Supplier::find($id);
        if(!$supplier){
            return response(['message'=>'Suppplier does not exist'],404);
        }else{
            $data=$request->validate([
                'name'=>['required','string','max:30'],
                'email'=>['required','string'],
                'phone'=>['required','string'],
                'takes-back-returns'=>['required','boolean'],
                'adress'=>['required','string'],
                'logo'=>['required','string'],
            ]);

            $supplier->update($data);
            return response()->json($data);
        }
    }

    public function destroy($id){
        $supplier = Supplier::find($id);

        if($supplier){
            $supplier->delete();
            return response(['message'=>'Success deleted']);
        }else{
            return Response()->json(['message'=>'Supllier does not exist']);
        }

    }
}