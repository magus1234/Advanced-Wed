<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Session;

use App\Models\Product; 

class CartController extends Controller
{
    public function viewCart() {
    // 1. ดึงข้อมูลสินค้าในตะกร้ามาก่อน (ตย. ดึงจาก Session)
        $cart_items = session()->get('cart', []); 

    // 2. ส่งตัวแปรชื่อ cart_items ไปที่หน้า view (ห้ามลืม compact หรือ with)
        return view('cart.index', compact('cart_items')); 
    }

    // public function viewCart() {
    //     $cart_items = Session::get('cart_items');
    //     return view('cart/index',compact('cart_items'));
    // }

    public function addToCart($id) {
        $product = Product::find($id);

        $cart_items = Session::get('cart_items');
        if(is_null($cart_items)) {
        $cart_items = array();
        }

        $qty = 0;
        if(array_key_exists($product->id, $cart_items)) {
        $qty = $cart_items[$product->id]['qty'];
        }

        $cart_items[$product['id']] = array( 'id' => $product->id,
            'code' => $product->code,
            'name' => $product->name,
            'price' => $product->price,
            'image_url' => $product->image_url,
            'qty' => $qty + 1,
        );
        Session::put('cart_items', $cart_items);

        return redirect('cart/view');
    }

    public function deleteCart($id) {
        $cart_items = Session::get('cart_items');
        unset($cart_items[$id]);
        Session::put('cart_items', $cart_items);
        return redirect('cart/view');
    }

    public function updateCart($id, $qty) {
        $cart_items = Session::get('cart_items');
        $cart_items[$id]['qty'] = $qty;
        Session::put('cart_items', $cart_items);
        return redirect('cart/view');
    }

    public function checkout() {
        $cart_items = Session::get('cart_items');
        return view('cart/checkout', compact('cart_items'));
    }

    public function complete(Request $request) { // อย่าลืม use Request ด้านบนด้วยนะครับ
        $cart_items = Session::get('cart_items', []);
        
        // รับข้อมูลลูกค้าจากหน้า Checkout พ่วงมาทาง URL query
        $cust_name = $request->query('cust_name', '');
        $cust_email = $request->query('cust_email', '');
        
        $po_no = 'PO'.date("Ymd");
        $po_date = date("Y-m-d H:i:s");
        
        // คำนวณยอดเงินรวมสุทธิ
        $total_amount = 0;
        foreach($cart_items as $c) {
            $total_amount += $c['price'] * $c['qty'];
        }
        
        // 1. เปลี่ยนจากการ return view มาเป็นการ render เก็บโค้ด HTML ลงตัวแปรแทน
        $html_output = view('cart/complete', compact('cart_items', 'cust_name', 'cust_email', 'po_no', 'po_date', 'total_amount'))->render();
        
        // 2. เรียกใช้งานคลาส mPDF เพื่อเขียนไฟล์ PDF
        $mpdf = new \Mpdf\Mpdf([
            'default_font' => 'garuda' // ใส่ฟอนต์ Garuda เพื่อให้สามารถรองรับภาษาไทยได้สวยงามไม่เป็นสี่เหลี่ยมครับ
        ]);
        
        $mpdf->debug = true;
        $mpdf->WriteHTML($html_output);
        
        // 3. ส่งข้อมูลออกไปแสดงบนเบราเซอร์ในรูปแบบ PDF สดๆ ทันที
        return response($mpdf->Output('output.pdf', 'I'))
                ->header('Content-Type', 'application/pdf');
    }

    public function finish_order() {
        Session::forget('cart_items'); // สั่งล้างข้อมูลสินค้าทั้งหมดออกจากตะกร้า
        return redirect('/home'); // หรือ redirect('/') พากลับไปที่หน้าร้านค้าหลัก
    }

}
