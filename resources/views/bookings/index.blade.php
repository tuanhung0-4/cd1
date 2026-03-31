@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Hệ Thống Đặt Lịch Hẹn</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">Tạo Lịch Hẹn Mới</div>
        <div class="card-body">
            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label>Tên Khách Hàng</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Ngày Hẹn</label>
                        <input type="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Giờ Hẹn</label>
                        <input type="time" name="time" class="form-control" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark w-100">Đặt Lịch</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách Hàng</th>
                        <th>Ngày Hẹn</th>
                        <th>Giờ Hẹn</th>
                        <th>Trạng Thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td class="fw-bold">{{ $booking->customer_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</td>
                            <td><span class="badge bg-primary">{{ \Carbon\Carbon::parse($booking->time)->format('H:i') }}</span></td>
                            <td>
                                @if(\Carbon\Carbon::parse($booking->date.' '.$booking->time)->isPast())
                                    <span class="text-muted"><i>Đã qua</i></span>
                                @else
                                    <span class="text-success">Sắp tới</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection