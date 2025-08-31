@extends('user.home')
<!-- goi bien @yield('extra-content') ben view home  -->
@section('extra-content') 

<section class="col-lg-8">
    <div class="d-flex justify-content-between align-items-center pt-lg-2 pb-4 pb-lg-5 mb-lg-3">
        <div class="d-flex align-items-center">
            <label class="d-none d-lg-block fs-sm text-light text-nowrap opacity-75 me-2" for="order-sort">Sắp
                xếp theo:</label>
            <label class="d-lg-none fs-sm text-nowrap opacity-75 me-2" for="order-sort">Sắp xếp theo:</label>
            <select class="form-select" id="order-sort">
                <option>Tất cả</option>
                <option>Đã giao</option>
                <option>Đang vận chuyển</option>
                <option>Đã chuyển hoàn</option>
                <option>Đã hủy</option>
            </select>
        </div>
        <a class="btn btn-primary btn-sm d-none d-lg-inline-block" href="#">
            <i class="ci-sign-out me-2"></i>Đăng xuất
        </a>
    </div>
    <div class="table-responsive fs-md mb-4">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt hàng</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($donhang as $value)
                    <tr>
                        <td class="py-3"><a class="nav-link-style fw-medium fs-sm" href="#ChiTietDonHang"
                                data-bs-toggle="modal">{{ $value->id }}</a></td>
                        <td class="py-3">{{ $value->created_at }}</td>
                        
                        @if ($value->tinhtrang_id==1)
                            @php $tinhtrangstring='Đang giao'; @endphp
                        @else
                            @php $tinhtrangstring='Đơn hàng bị hủy'; @endphp
                        @endif
                        <td class="py-3"><span class="badge bg-info m-0">{{ $tinhtrangstring }}</span></td>

                        @php    $tongtien = 0; @endphp <!-- Khởi tạo biến tổng tiền -->
                        @foreach ($donhangchitiet->where('donhang_id', $value->id) as $ct)
                            @php
                                $thanhtien = $ct->dongiaban * $ct->soluongban; // Tính thành tiền
                                $tongtien += $thanhtien; // Cộng dồn vào tổng tiền
                            @endphp
                        @endforeach
                    <td class="py-3 text-end">{{ number_format($tongtien) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <nav class="d-flex justify-content-between pt-2" aria-label="Page navigation">
        <ul class="pagination">
            <li class="page-item"><a class="page-link" href="#"><i class="ci-arrow-left me-2"></i>Prev</a></li>
        </ul>
        <ul class="pagination">
            <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
        </ul>
        <ul class="pagination">
            <li class="page-item"><a class="page-link" href="#" aria-label="Next">Next<i
                        class="ci-arrow-right ms-2"></i></a></li>
        </ul>
    </nav>
</section>

<div class="modal fade" id="ChiTietDonHang">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết đơn hàng - 34VB5540K83</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-0">
                <div class="d-sm-flex justify-content-between mb-3 pb-3 pb-sm-2 border-bottom">
                    <div class="d-sm-flex text-center text-sm-start">
                        <a class="d-inline-block flex-shrink-0 mx-auto" href="#" style="width:10rem;">
                            <img src="img/01.jpg" alt="Product">
                        </a>
                        <div class="ps-sm-4 pt-2">
                            <h3 class="product-title fs-base mb-2"><a href="shop-single-v1.html">Women Colorblock
                                    Sneakers</a></h3>
                            <div class="fs-lg text-accent pt-2">$154<small>đ</small></div>
                        </div>
                    </div>
                    <div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
                        <div class="text-muted mb-2">Số lượng</div>
                        <span>1</span>
                    </div>
                    <div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
                        <div class="text-muted mb-2">Thành tiền</div>
                        <span>$154</span><small>đ</small>
                    </div>
                </div>
                <div class="d-sm-flex justify-content-between mb-3 pb-3 pb-sm-2">
                    <div class="d-sm-flex text-center text-sm-start">
                        <a class="d-inline-block flex-shrink-0 mx-auto" href="#" style="width:10rem;">
                            <img src="img/01.jpg" alt="Product">
                        </a>
                        <div class="ps-sm-4 pt-2">
                            <h3 class="product-title fs-base mb-2"><a href="shop-single-v1.html">Women Colorblock
                                    Sneakers</a></h3>
                            <div class="fs-lg text-accent pt-2">$154<small>đ</small></div>
                        </div>
                    </div>
                    <div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
                        <div class="text-muted mb-2">Số lượng</div>
                        <span>1</span>
                    </div>
                    <div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
                        <div class="text-muted mb-2">Thành tiền</div>
                        <span>$154</span><small>đ</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer flex-wrap bg-secondary fs-md">
                <div class="py-1 text-end">
                    <span class="text-muted">Tổng tiền sản phẩm:</span>
                    <span class="fs-lg">$297<small>đ</small></span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection