@extends("layouts.master") 
@section('title') BikeShop | รายการสินค้า @stop

@section('content')
<div class="container">
    <h1>รายการสินค้า </h1>
    
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="panel-title"><strong>รายการ</strong></div>
        </div>
        
        <div class="panel-body">
            <!-- ปรับเป็นวิธี GET เพื่อให้ Pagination ทำงานร่วมกับการค้นหาได้สมบูรณ์ -->
            <form action="{{ URL::to('product/search') }}" method="post" class="form-inline">
                {{ csrf_field() }}
                @csrf <input type="text" name="q" id="q" class="form-control" value="{{ Request::get('q') }}" placeholder="พิมพ์รหัสหรือชื่อเพื่อค้นหา"> 
                <button type="submit" class="btn btn-primary">ค้นหา</button>
                <a href="{{ URL::to('product/edit') }}" class="btn btn-success pull-right">เพิ่มสินค้า</a>
                {{-- @if(Request::get('q'))  
                    <a href="{{ URL::to('product') }}" class="btn btn-default">ล้างค่า</a>
                @endif --}}
            </form>
            
            <table class="table table-bordered bs-table">
                <thead>
                    <tr>
                        <th>รูปสินค้า</th>
                        <th>รหัส</th>
                        <th>ชื่อสินค้า</th>
                        <th>ประเภท</th>
                        <th>คงเหลือ</th>
                        <th>ราคาต่อหน่วย</th>
                        <th>การทำงาน</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td><img src="{{ asset($p->image_url) }}" width="50px"></td>
                        <td>{{ $p->code }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->category->name }}</td>
                        <td class="bs-price">{{ number_format($p->stock_qty, 0) }}</td>
                        <td class="bs-price">{{ number_format($p->price, 2) }}</td>
                        <td class="bs-center">
                            <a href="{{ URL::to('product/edit/'.$p->id) }}" class="btn btn-info"><i class="fa fa-edit"></i> แก้ไข</a>
                            <a href="#" class="btn btn-danger btn-delete" id-delete="{{ $p->id }}"><i class="fa fa-trash"></i> ลบ</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">รวม</th>
                        <th class="bs-price">{{ number_format($products->sum('stock_qty'), 0) }}</th>
                        <th class="bs-price">{{ number_format($products->sum('price'), 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
            
        </div>
        
        <div class="panel-footer">
            
        </div>
        
    </div>
    
</div>

<script>
$('.btn-delete').on('click', function(e) {
    e.preventDefault();

    var productId = $(this).attr('id-delete');
    var deleteUrl = "{{ URL::to('product/remove') }}/" + productId;

    Swal.fire({
        title: 'คุณต้องการลบข้อมูลหรือไม่?',
        text: "หากลบแล้ว ข้อมูลสินค้านี้จะหายไปจากระบบ!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'ใช่, ลบเลย!',
        cancelButtonText: 'ยกเลิก'

    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = deleteUrl;
        }
    });
});
</script>

@endsection