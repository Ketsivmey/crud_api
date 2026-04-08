<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function response($status, $message, $data) {
        return response()->json([[
            'status'  => $status,
            'message' => $message,
            'data'    => $data
        ]]);
    }

    public function getProduct() {
        $product = Product::query()->orderBy('id','DESC')->get();
        return $this->response(200, 'Get Product Success', $product);
    }

    public function addProduct(Request $request) {
        $validate = Validator::make($request->all(), [
            'name'          => 'required',
            'qty'           => 'required|numeric',
            'regulary_price' => 'required|numeric',
            'sale_price'    => 'required|numeric',
            'category'      => 'required',
            'size'          => 'required',
            'color'         => 'required',
            'description'   => 'required'
        ]);

        if ($validate->fails()) {
            return $this->response(422, "Unprocessable Entity", null);
        }

        $input = $validate->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'ETEC_' . time() . '_' . $file->getClientOriginalName();
            $file->move('upload', $filename);
            $input['image'] = url('upload/'.$filename);
        }

        $insert = Product::create($input);

        if ($insert) {
            return $this->response(201, "Insert Product Success", $input);
        }

        return $this->response(500, "Insert Failed", null);
    }
    public function editProduct(Request $request,$id){
                $validate = Validator::make($request->all(), [
            'name'          => 'required',
            'qty'           => 'required|numeric',
            'regulary_price' => 'required|numeric',
            'sale_price'    => 'required|numeric',
            'category'      => 'required',
            'size'          => 'required',
            'color'         => 'required',
            'description'   => 'required'
        ]);

        if ($validate->fails()) {
            return $this->response(422, "Unprocessable Entity", null);
        }

        $input = $validate->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'ETEC_' . time() . '_' . $file->getClientOriginalName();
            $file->move('upload', $filename);
            $input['image'] = url('upload/'.$filename);
        }
        $update=Product::query()->where('id',$id)->update($input);
        if($update){
            return $this->response(200, "Update Product Success", $input);
        }else{
             return $this->response(404, "Search not found for product id='.$id.'!", $id);
        }
    }
    public function deleteProduct($id){
        $delete=Product::query()->where('id',$id)->delete();
        if($delete){
          return $this->response(200, "delete Product Success for Product id='.$id.'", $id);
        }else{
            return $this->response(404, "Search not found for product id='.$id.'!", $id);
        }
    }
    public function searchProdcut($name){
        $result=Product::query()->whereRaw('LOWER(name) LIKE ?', ['%'.strtolower($name).'%'])->get();
        if($result){
            return $this->response(200, "Search Product Success", $result);
        }else{
            return $this->response(404, "Search not found", $name);
        }
    }
    public function searchCategory($cate){
        $result=Product::query()->whereRaw('LOWER(category)=? ',[strtolower($cate)])->get();
         if($result){
            return $this->response(200, "Search Product Success", $result);
        }else{
            return $this->response(404, "Search not found", $cate);
        }

}
  public function getDetail($id){
    $product=Product::query()->where('id',$id)->get();
     return $this->response(200, "Get Detail Success", $product);
  }
   public function get_Product($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json(['product' => $product]);
    }
}
