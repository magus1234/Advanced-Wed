<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // หรือ App\Product ขึ้นอยู่กับเวอร์ชัน Laravel ของคุณ
use App\Models\Category;
// use Config, Validator;
use Illuminate\Support\Facades\Config, Validator; // เพิ่มบรรทัดนี้ เพราะไฟล์เดิมเรียก Config::: แต่ไม่ได้ import ทำให้เกิด Fatal error: Class "Config" not found ทุกครั้งที่เข้าเว็บ


class ProductController extends Controller
{
    // หน้าแรกตอนเปิดเข้ามาปกติ
    public function index() {
        $products = Product::all(); 
        return view('product/index',compact('products'));
    }

    // ฟังก์ชันค้นหาข้อมูล (คัดลอกส่วนนี้ไปทับฟังก์ชัน search ตัวเดิมได้เลยครับ)
    public function search(Request $request) {
        $query = $request->q;
        if($query) {
            $products = Product::where('code', 'like', '%'.$query.'%')
            ->orWhere('name', 'like', '%'.$query.'%')
            ->get();
        }else {
            $products = Product::all();
        }
        return view('product/index', compact('products'));
    }

    public function edit($id = null) {
        $categories = Category::pluck('name', 'id')->prepend('เลือกรายการ', '');

        if($id) {
            // edit view
            $product = Product::where('id', $id)->first(); return view('product/edit')
            ->with('product', $product)
            ->with('categories', $categories);
        } else {
            // add view
        return view('product/add')->with('categories', $categories);
        }
    }

    public function update(Request $request) {
        $rules = array(
            'code' => 'required', 'name' => 'required',
            'category_id' => 'required|numeric', 'price' => 'numeric',
            'stock_qty' => 'numeric',
            
        );

        $messages = array(
        'required' => 'กรุณากรอกข้อมูล :attribute ให้ครบถ้วน', 'numeric' => 'กรุณากรอกข้อมูล
        :attribute ให้เป็นตัวเลข',
        );

        $id = $request->id;
        $temp = array(
            'code' => $request->code,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,         // เพิ่มบรรทัดนี้เพื่อเช็กราคาขายต่อหน่วย
            'stock_qty' => $request->stock_qty, // เพิ่มบรรทัดนี้เพื่อเช็กค่าคงเหลือ
        );

//ตรงนี้เป็นการนําค่าจากฟอร์ม มาใส่ตัวแปร array temp เพราะ class Validator ต้องการ array
        $validator = Validator::make($temp, $rules, $messages);
        if ($validator->fails()) {
            return redirect('product/edit/'.$id)
            ->withErrors($validator)
            ->withInput();
        }

        $product = Product::find($id);
        $product->code = $request->code;
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->stock_qty = $request->stock_qty;
        
        $product->save();

        if($request->hasFile('image')){
            $f = $request->file('image');
            $upload_to = 'upload/images'; //แปลว่า คุณต้องไปสร้างโฟลเดอร์ชื่อนี้ไว้ในโปรเจคคุณด้วยนะ

            // get path
            $relative_path = $upload_to.'/'.$f->getClientOriginalName();
            $absolute_path = public_path().'/'.$upload_to;
            // upload file
            $f->move($absolute_path, $f->getClientOriginalName());

            $product->image_url = $relative_path;
            $product->save();
        }

        return redirect('product')->with('ok', true)->with('msg', 'บันทึกขอมูลเรียบร้อยแลว้');
    }

    public function insert(Request $request) { 
    
        $product = new Product();
        
        // 2. วิธีรับค่าจากฟอร์มใช้ $request->input('ชื่อฟิลด์') หรือ $request->ชื่อฟิลด์ ได้เลยครับ
        $product->code        = $request->input('code'); 
        $product->name        = $request->input('name');
        $product->category_id = $request->input('category_id');
        $product->price       = $request->input('price');
        $product->stock_qty   = $request->input('stock_qty');
        
        // 3. สั่งเซฟข้อมูลลงฐานข้อมูล
        $product->save(); 

        // if($request->hasFile('image')) 
        // {
        //     $f = $request->file('image');
           
        // }

        // return redirect('product')
        //     ->with('ok', true)
        //     ->with('msg', 'เพิ่มข้อมูลเรียบร้อยแล้ว ');

         if($request->hasFile('image')){
            $f = $request->file('image');
            $upload_to = 'upload/images';

            // get path
            $relative_path = $upload_to.'/'.$f->getClientOriginalName();
            $absolute_path = public_path().'/'.$upload_to;
            // upload file
            $f->move($absolute_path, $f->getClientOriginalName());

            $product->image_url = $relative_path;
            $product->save();
        }

        return redirect('product')->with('ok', true)->with('msg', 'บันทึกขอมูลเรียบร้อยแลว้');
    }

    public function remove($id) {
        Product::find($id)->delete();
        return redirect('product')->with('ok', true)->with('msg', 'ลบข้อมูลสําเร็จ');
    }
}