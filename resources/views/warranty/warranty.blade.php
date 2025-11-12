@extends('layouts.app')

@section('title', 'Bảo Hành Sản Phẩm')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warranty.css') }}">
@endpush

@section('content')
<div class="warranty-page container py-4">

    {{-- Header --}}
    <div class="d-flex align-items-start gap-3 mb-3">
        <div class="icon-shield d-flex align-items-center justify-content-center">
            <i class="fas fa-shield-alt fa-lg text-white"></i>
        </div>
        <div>
            <h3 class="fw-bold mb-1">Bảo Hành Sản Phẩm</h3>
            <p class="text-muted mb-0">Kiểm tra tình trạng bảo hành và yêu cầu bảo hành</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="mb-4">
        <ul class="nav warranty-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-check" data-bs-toggle="tab" data-bs-target="#check" type="button" role="tab">
                    <i class="fas fa-search me-2"></i> Kiểm Tra Bảo Hành
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-request" data-bs-toggle="tab" data-bs-target="#request" type="button" role="tab">
                    <i class="fas fa-file-alt me-2"></i> Yêu Cầu Bảo Hành
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        {{-- Tab Kiểm tra --}}
        <div class="tab-pane fade show active" id="check" role="tabpanel">
            <div class="card search-card mb-4">
                <div class="card-body p-4">
                    <label class="fw-semibold mb-2">Nhập Số Serial Sản Phẩm</label>
                    <form id="serialForm" class="d-flex align-items-center gap-3" onsubmit="return false;">
                        <input id="serialInput" type="text" class="form-control serial-input" placeholder="Ví dụ: SN-12345-ABCD" />
                        <button id="checkBtn" class="btn check-btn">
                            <i class="fas fa-search me-2"></i>Kiểm Tra
                        </button>
                    </form>
                    <small class="text-muted mt-2 d-block">Tìm số serial ở mặt sau hoặc mặt dưới sản phẩm</small>
                </div>
            </div>

            {{-- Claims list --}}
            <h5 class="fw-bold mb-3">My Warranty Claims</h5>

            <div class="claims-list">
                @foreach($claims as $claim)
                <div class="card claim-card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <strong>{{ $claim['product'] }}</strong>
                                @if($claim['status'] === 'approved')
                                    <span class="badge status-badge approved">approved</span>
                                @elseif($claim['status'] === 'in-progress')
                                    <span class="badge status-badge in-progress">in-progress</span>
                                @else
                                    <span class="badge status-badge pending">{{ $claim['status'] }}</span>
                                @endif
                            </div>
                            <div class="text-muted small mb-2">Claim ID: {{ $claim['claim_id'] }}</div>
                            <p class="mb-1 text-muted">{{ $claim['description'] }}</p>
                            <a href="#" class="text-primary small">Estimated resolution: {{ $claim['estimated'] }}</a>
                        </div>

                        <div class="text-muted small text-end">{{ $claim['date'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tab Yêu cầu --}}
        <div class="tab-pane fade" id="request" role="tabpanel">
            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-3">Submit a Warranty Claim</h6>

                <form action="#" method="POST" id="requestForm" onsubmit="return false;">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Product Serial Number</label>
                        <input name="serial" type="text" class="form-control" placeholder="SN-12345-ABCD">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Describe the Issue</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Please describe the problem you're experiencing with your product..."></textarea>
                    </div>

                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-circle-exclamation me-2"></i>
                        <div>Please ensure your product serial number is correct. Claims are typically processed within 3-5 business days.</div>
                    </div>

                    <button type="submit" class="btn btn-submit w-100">Submit Claim</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // simple UI JS:
    document.getElementById('checkBtn').addEventListener('click', function(){
        const s = document.getElementById('serialInput').value.trim();
        if(!s) {
            alert('Vui lòng nhập số serial để kiểm tra.');
            return;
        }
        // TODO: gọi API AJAX kiểm tra serial -> backend
        // Hiện demo: chuyển sang tab yêu cầu và fill serial
        const textarea = document.querySelector('#request textarea[name="description"]');
        // chỉ show 1 alert demo:
        alert('Demo: sẽ kiểm tra serial: ' + s + '\n(Thay bằng AJAX call tới server để trả kết quả thực tế).');
    });

    // submit demo
    document.getElementById('requestForm').addEventListener('submit', function(e){
        e.preventDefault();
        alert('Demo: Yêu cầu đã gửi (thực tế hãy gửi form bằng POST tới route warranty.store).');
    });
</script>
@endpush
