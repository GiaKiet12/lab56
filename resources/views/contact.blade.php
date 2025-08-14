@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Liên hệ</h1>

    <div class="row">
        <!-- Thông tin liên hệ -->
        <div class="col-md-6 mb-4">
            <h4>Thông tin của chúng tôi</h4>
            <p><strong>Địa chỉ:</strong>số nhà 10 ngõ 146 Phương Canh , phường Phương Canh, Quận Nam Tù Liêm , Thành Phố Hà Nội</p>
            <p><strong>Điện thoại:</strong> 0354622631</p>
            <p><strong>Email:</strong>kiettgph45357@fpt.edu.vn</p>
            <p><strong>Giờ làm việc:</strong> Thứ 2 - Thứ 7: 8:00 - 17:30</p>
        </div>

        <!-- Form liên hệ -->
        <div class="col-md-6">
            <h4>Gửi tin nhắn cho chúng tôi</h4>
            <form>
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="name" placeholder="Nhập họ và tên của bạn">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Nhập email của bạn">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Nội dung</label>
                    <textarea class="form-control" id="message" rows="4" placeholder="Nhập nội dung tin nhắn"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gửi</button>
            </form>
        </div>
    </div>
</div>
@endsection
