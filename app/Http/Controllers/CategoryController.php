<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // หรือ App\Product ขึ้นอยู่กับเวอร์ชัน Laravel ของคุณ
use App\Models\Category;
// use Config, Validator;
use Illuminate\Support\Facades\Config, Validator; // เพิ่มบรรทัดนี้ เพราะไฟล์เดิมเรียก Config::: แต่ไม่ได้ import ทำให้เกิด Fatal error: Class "Config" not found ทุกครั้งที่เข้าเว็บ


class CategoryController extends Controller{
    // หน้าแรกตอนเปิดเข้ามาปกติ
    public function index() {
        $categories = Category::all(); 
        return view('category.index',compact('categories'));
    }

    public function search(Request $request) {
        $query = $request->q;
        if($query) {
            $categories = Category::where('id', 'like', '%'.$query.'%')
            ->orWhere('name', 'like', '%'.$query.'%')
            ->get();
        }else {
            $categories = Category::all();
        }
        return view('category/index', compact('categories'));
    }

    public function remove($id) {
        Category::find($id)->delete();
        return redirect('category')->with('ok', true)->with('msg', 'ลบข้อมูลสําเร็จ');
    }

    
}
