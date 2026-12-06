@extends('layouts.master')
@section('content')
<div class="container" ng-app="app" ng-controller="ctrl">
    <h3 ng-if="!products.length">ไม่พบข้อมูลสินค้า </h3>

    <div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="#" class="list-group-item" ng-class="{'active': category == null}" ng-click="getProductList(null)">ทั้งหมด</a>
            <a href="#" class="list-group-item" ng-repeat="c in categories" ng-click="getProductList(c)" ng-class="{'active': category.id == c.id}">@{c.name}</a>
        </div>

    </div>

    <div class="pull-right" style="margin-top:10px">
        <input type="text" class="form-control" ng-model="query" ng-keyup="searchProduct($event)" style="width:190px" placeholder="พิมพ์ชื่อสินค้า เพื่อค้นหา">
    </div>

    <div class="col-md-9">
        <h3 ng-if="!products.length">ไม่พบข้อมูลสินค้า </h3>
    <div class="row">
    <div class="col-md-3" ng-repeat="p in products"> 
    <!-- product card --> 
    <div class="panel panel-default bs-product-card">
    <div class="panel-body">

        <img ng-src="@{p.image_url}" class="img-responsive">

        <h4><a href="#">@{ p.name }</a></h4>

        <div class="form-group">
            <div>คงเหลือ: @{p.stock_qty}</div>
            <div>ราคา <strong>@{p.price}</strong> บาท</div>
        </div>

    @guest
        <a href=# class="btn btn-success btn-block">
        <i class="fa fa-shopping-cart"></i> หยิบใส่ตะกร้า</a>
    @else
        <a href="#" class="btn btn-success btn-block" ng-click="addToCart(p)">
        <i class="fa fa-shopping-cart"></i> หยิบใส่ตะกร้า</a>
    @endguest    

    </div>
    </div>

    <!-- end product card -->
    </div>
    </div>
    </div>

    </div>

</div>

<script type="text/javascript">

    var app = angular.module('app', []).config(function ($interpolateProvider) {
        $interpolateProvider.startSymbol('@{').endSymbol('}');
    });

    app.controller('ctrl', function ($scope, productService,categoryService) {
        $scope.products = [];
        $scope.categories = [];
        $scope.category = {};
        
        $scope.searchProduct = function (e) {
            productService.searchProduct($scope.query).then(function (res) {
            if(!res.data.ok) return;
                $scope.products = res.data.products;
            });
        };

        // 1. ฟังก์ชันดึงข้อมูลสินค้า
        $scope.getProductList = function (category) {
            $scope.category = category;
            category_id = category != null ? category.id : '';
            productService.getProductList(category_id).then(function (res) {
                if (!res.data.ok) return;
                $scope.products = res.data.products;
            });
        };

        // 2. ฟังก์ชันดึงข้อมูลหมวดหมู่สินค้า
        $scope.getCategoryList = function () {
            categoryService.getCategoryList().then(function (res) {
                if(!res.data.ok) return;
                $scope.categories = res.data.categories;
            });
        };

        // สั่งให้ทั้งสองฟังก์ชันทำงานพร้อมกันเมื่อเปิดหน้าเว็บ
        $scope.getProductList(null); 
        $scope.getCategoryList();

        $scope.addToCart = function (p) {
            window.location.href = '/cart/add/' + p.id;
        };
    });

    // แก้ไขโครงสร้างการเปิด-ปิดปีกกาของ Service ให้ถูกต้อง
    app.service('productService', function($http) {

        this.searchProduct = function (query) {
            return $http({url: '/api/product/search', method: 'post',data: {'query' : query},});
        }
        
        this.getProductList = function (category_id) {
            return $http.get('/api/product/' + category_id);
        }; // ปิดฟังก์ชันที่ 1 ให้เรียบร้อยก่อน
        
    });

    app.service('categoryService', function($http) {

        this.getCategoryList = function () {
            return $http.get('/api/category');
        }; // ปิดฟังก์ชันที่ 2
        
    });

</script>
@endsection
