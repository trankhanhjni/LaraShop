@extends('user.home')
<!-- goi bien @yield('extra-content') ben view home  -->
@section('extra-content') 

        <section class="col-lg-8">
            <div class="d-none d-lg-flex justify-content-between align-items-center pt-lg-3 pb-4 pb-lg-5 mb-lg-3">
                <h6 class="fs-base text-light mb-0">Danh sách địa chỉ đã đăng ký của bạn:</h6>
                <a class="btn btn-primary btn-sm" href="#">
                    <i class="ci-sign-out me-2"></i>Đăng xuất
                </a>
            </div>
            <div class="table-responsive fs-md">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Địa chỉ</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="py-3 align-middle">
                                396 Lillian Blvd, Holbrook, NY 11741, USA
                                <span class="align-middle badge bg-info ms-2">Mặc định</span>
                            </td>
                            <td class="py-3 align-middle">
                                <a class="nav-link-style me-2" href="#" data-bs-toggle="tooltip" title="Cập nhật">
                                    <i class="ci-edit"></i>
                                </a>
                                <a class="nav-link-style text-danger" href="#" data-bs-toggle="tooltip" title="Xóa">
                                    <i class="ci-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 align-middle">
                                769, Industrial, West Chicago, IL 60185, USA
                            </td>
                            <td class="py-3 align-middle">
                                <a class="nav-link-style me-2" href="#" data-bs-toggle="tooltip" title="Cập nhật">
                                    <i class="ci-edit"></i>
                                </a>
                                <a class="nav-link-style text-danger" href="#" data-bs-toggle="tooltip" title="Xóa">
                                    <i class="ci-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 align-middle">
                                514 S. Magnolia St. Orlando, FL 32806, USA
                            </td>
                            <td class="py-3 align-middle">
                                <a class="nav-link-style me-2" href="#" data-bs-toggle="tooltip" title="Cập nhật">
                                    <i class="ci-edit"></i>
                                </a>
                                <a class="nav-link-style text-danger" href="#" data-bs-toggle="tooltip" title="Xóa">
                                    <i class="ci-trash"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="text-sm-end pt-4">
                <a class="btn btn-primary" href="#add-address" data-bs-toggle="modal"><i class="ci-add"></i> Thêm địa
                    chỉ mới</a>
            </div>

            <form class="needs-validation modal fade" method="post" id="add-address" tabindex="-1" novalidate>
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Thêm địa chỉ mới</h5>
                            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row gx-4 gy-3">
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-fn">First name</label>
                                    <input class="form-control" type="text" id="address-fn" required />
                                    <div class="invalid-feedback">Please fill in you first name!</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-ln">Last name</label>
                                    <input class="form-control" type="text" id="address-ln" required />
                                    <div class="invalid-feedback">Please fill in you last name!</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-company">Company</label>
                                    <input class="form-control" type="text" id="address-company" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-country">Country</label>
                                    <select class="form-select" id="address-country" required>
                                        <option value>Select country</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="France">France</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Spain">Spain</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="USA">USA</option>
                                    </select>
                                    <div class="invalid-feedback">Please select your country!</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-city">City</label>
                                    <input class="form-control" type="text" id="address-city" required />
                                    <div class="invalid-feedback">Please fill in your city!</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-line1">Line 1</label>
                                    <input class="form-control" type="text" id="address-line1" required />
                                    <div class="invalid-feedback">Please fill in your address!</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-line2">Line 2</label>
                                    <input class="form-control" type="text" id="address-line2" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="address-zip">ZIP code</label>
                                    <input class="form-control" type="text" id="address-zip" required />
                                    <div class="invalid-feedback">Please add your ZIP code!</div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="address-primary" />
                                        <label class="form-check-label" for="address-primary">Đặt làm địa chỉ mặc
                                            định.</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Hủy bỏ</button>
                            <button class="btn btn-primary btn-shadow" type="submit">Xác nhận thêm</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

@endsection