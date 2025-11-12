@extends('layouts.app')

@section('title', 'Bảo Hành Sản Phẩm')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold text-primary mb-3">🛡️ Bảo Hành Sản Phẩm</h3>
    <p class="text-muted">Kiểm tra tình trạng bảo hành và yêu cầu bảo hành sản phẩm</p>

    <ul class="nav nav-tabs mb-4 border-0" id="warrantyTabs">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#checkWarranty">Kiểm Tra Bảo Hành</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#requestWarranty">Yêu Cầu Bảo Hành</a>
        </li>
    </ul>

    <div class="tab-content">
        {{-- Tab Kiểm tra --}}
        <div class="tab-pane fade show active" id="checkWarranty">
            <div class="card p-4 shadow-sm">
                <label class="fw-semibold mb-2">Nhập SỐ Serial Sản Phẩm</label>
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Ví dụ: SN-12345-ABCD">
                    <button class="btn btn-primary">Kiểm Tra</button>
                </div>
                <small class="text-muted">Tìm số serial ở mặt sau hoặc mặt dưới sản phẩm</small>
            </div>

            <h5 class="mt-5 fw-bold">My Warranty Claims</h5>

            @foreach ($claims as $claim)
                <div class="card mt-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $claim->product }}</strong>
                                <span class="badge bg-{{ $claim->status === 'approved' ? 'success' : ($claim->status === 'in-progress' ? 'info text-dark' : 'secondary') }}">
                                    {{ $claim->status }}
                                </span>
                                <div class="text-muted small mt-1">Serial: {{ $claim->serial }}</div>
                            </div>
                            <small class="text-muted">{{ $claim->submitted_date }}</small>
                        </div>
                        <p class="mt-2 mb-1 text-muted">{{ $claim->description }}</p>
                        <small class="text-primary">Estimated resolution: {{ $claim->estimated_resolution }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tab Gửi yêu cầu --}}
        <div class="tab-pane fade" id="requestWarranty">
            <div class="card p-4 shadow-sm">
                <h6 class="fw-bold mb-3">Gửi Yêu Cầu Bảo Hành Mới</h6>
                <form action="{{ route('warranty.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Số Serial</label>
                        <input type="text" name="serial" class="form-control" placeholder="Nhập số serial...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả lỗi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Mô tả chi tiết lỗi sản phẩm..."></textarea>
                    </div>
                    <button class="btn btn-primary">Gửi Yêu Cầu</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
