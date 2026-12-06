@extends("layouts.master") 
@section('title') BikeShop | ประเภทสินค้า @stop

@section('content')
<div class="container">
    <h1>รายการประเภทสินค้า </h1>
    
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="panel-title"><strong>ประเภทสินค้า</strong></div>
        </div> 

        <div class="panel-body">
            <!-- ปรับเป็นวิธี GET เพื่อให้ Pagination ทำงานร่วมกับการค้นหาได้สมบูรณ์ -->
            <form action="{{ URL::to('category/search') }}" method="post" class="form-inline">
                {{ csrf_field() }}
                @csrf <input type="text" name="q" id="q" class="form-control" value="{{ Request::get('q') }}" placeholder="พิมพ์รหัสหรือชื่อเพื่อค้นหา"> 
                <button type="submit" class="btn btn-primary">ค้นหา</button>
                {{-- <a href="" class="btn btn-success pull-right">เพิ่มสินค้า</a> --}}
                {{-- @if(Request::get('q'))  
                    <a href="{{ URL::to('product') }}" class="btn btn-default">ล้างค่า</a>
                @endif --}}
            </form>




        <table class="table table-bordered bs-table"> 
        <thead> 
        <tr> 
        <th>รหัส</th> 
        <th>ชื่อประเภทสินค้า </th>
        <th>การทำงาน</th>  
        
        </tr> 
        </thead> 

        <tbody> 
        @foreach($categories as $category) 
        <tr>      
        <td>{{ $category->id }}</td> 
        <td>{{  $category->name  }}</td> 
        
        <td>
        <a  href="#"  class="btn  btn-info"><i  class="fa  fa-edit"></i>  แก้ไข</a> 
        <a href="#" class="btn btn-danger btn-delete" id-delete="{{ $category->id }}"><i class="fa fa-trash"></i> ลบ</a>
        </td> 
        
        </tr> @endforeach 

        {{-- @if($category->count() == 0)
            <tr>
                <td colspan="3" class="text-center">ไม่พบข้อมูลประเภทสินค้า</td>
            </tr>
        @endif --}}
        </tbody> 
        </table> 
    </div>
</div>
<script>
// ใช้เทคนิค jQuery
$('.btn-delete').on('click', function() { if(confirm("คุณต้องการลบข้อมูลสินค้าหรือไม่?")) {
var url = "{{ URL::to('category/remove') }}"
+ '/' + $(this).attr('id-delete'); window.location.href = url;
}
});
</script>

@endsection