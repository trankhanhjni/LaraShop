@extends('user.home')
<!-- goi bien @yield('extra-content') ben view home  -->
@section('extra-content') 

<section class="col-lg-8">
    <div class="d-none d-lg-flex justify-content-between align-items-center pt-lg-3 pb-4 pb-lg-5 mb-lg-3">
        <h6 class="fs-base text-light mb-0">Cập nhật chi tiết hồ sơ của bạn:</h6>
        <a class="btn btn-primary btn-sm" href="{{ route('logout') }}"
            onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i class="ci-sign-out me-2"></i>Đăng xuất
        </a>
    </div>
    @if(session('warning'))
        <div class="alert alert-danger fs-base" role="alert">
            <i class="ci-close-circle me-2"></i>{{ session('warning') }}
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success fs-base" role="alert">
            <i class="ci-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    <form action="{{ route('user.hosocanhan') }}" method="post" class="needs-validation" novalidate>
        @csrf
        <div class="bg-secondary rounded-3 p-4 mb-4">
            <div class="d-flex align-items-center">
                <img class="rounded" src="{{ asset('public/img/avatar.jpg') }}" width="90" />
                <div class="ps-3">
                    <button class="btn btn-light btn-shadow btn-sm mb-2" type="button">
                        <i class="ci-loading me-2"></i>Đổi ảnh đại diện
                    </button>
                    <div class="p mb-0 fs-ms text-muted">Tải lên hình ảnh JPG, GIF hoặc PNG. Yêu cầu kích thước
                        300x300.</div>
                </div>
            </div>
        </div>
        <div class="row gx-4 gy-3">
            <div class="col-sm-6">
                <label class="form-label" for="name">Họ và tên</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ $nguoidung->name }}" required />
                @error('name')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="email">Địa chỉ email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ $nguoidung->email }}" required />
                @error('email')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="password">Mật khẩu mới</label>
                <div class="password-toggle">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" placeholder="Bỏ trống nếu muốn giữ nguyên mật khẩu cũ." />
                    <label class="password-toggle-btn" aria-label="Show/hide password">
                        <input class="password-toggle-check" type="checkbox" />
                        <span class="password-toggle-indicator"></span>
                    </label>
                </div>
                @error('password')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="password-confirm">Xác nhận mật mới</label>
                <div class="password-toggle">
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                        id="password-confirm" name="password_confirmation"
                        placeholder="Bỏ trống nếu muốn giữ nguyên mật khẩu cũ." />
                    <label class="password-toggle-btn" aria-label="Show/hide password">
                        <input class="password-toggle-check" type="checkbox" />
                        <span class="password-toggle-indicator"></span>
                    </label>
                </div>
                @error('password_confirmation')
                    <div class="invalid-feedback"><strong>{{ $message }}</strong></div>
                @enderror
            </div>
            <div class="col-12">
                <hr class="mt-2 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="subscribe" checked />
                        <label class="form-check-label" for="subscribe">Đăng ký nhận thông báo từ cửa
                            hàng.</label>
                    </div>
                    <button class="btn btn-primary mt-3 mt-sm-0" type="submit"><i class="ci-check-circle me-2"></i>Cập
                        nhật hồ sơ</button>
                </div>
            </div>
        </div>
    </form>
</section>
@endsection