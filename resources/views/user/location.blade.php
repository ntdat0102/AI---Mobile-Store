@extends('user.layouts.master')

@section('content')
    <div class="warranty-table-container">
        <marquee behavior="scroll" direction="left" class="marquee-header">
            Các trung tâm bảo hành của MOBILESTORE
        </marquee>

        <table class="warranty-table">
            <thead>
                <tr>
                    <th class="col1">STT</th>
                    <th class="col2">Địa chỉ</th>
                    <th class="col3">Điện thoại</th>
                    <th class="col4">Thời gian làm việc</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $trungtam = [
                        ["10F2, Hồ Trung Thành, P7 – Tp. Cà Mau, Tỉnh Cà Mau", "(0780)-2212 158", "8h00 - 17h00"],
                        ["14A2 Trần Nguyên Hãn, P.Mỹ Long, Long Xuyên, An Giang", "076.3841649", "8h00 - 17h00"],
                        ["114 Tô Hiệu, Quận Lê Chân, Tp. Hải Phòng", "(031)-384 7689", "8h00 - 17h00"],
                        ["32 Lương Khánh Thiện, Tp. Hải phòng", "0924713257", "8h00 - 17h00"],
                        ["123 Nam Kỳ Khởi Nghĩa, Tp. Vũng Tàu, Tỉnh BRVT", "(064)-3531 248", "8h00 - 17h00"],
                        ["157 Ngô Gia Tự, Phường Ngô Quyền, TP Bắc Giang", "(0240)-3820 349", "8h00 - 17h00"],
                        ["32 Lương Khánh Thiện, Tp. Hải phòng", "(0781)-3827 676", "8h00 - 17h00"],
                        ["139 Nguyễn Văn Cừ, Tp. Bắc Ninh, Tỉnh Bắc Ninh", "(0241)-3812767", "8h00 - 17h00"],
                        ["39 Nguyễn Đình Chiểu, P 1, Tx. Bến Tre, Tỉnh Bến Tre", "(075)-3814 701", "8h00 - 17h00"],
                        ["10A, Lý Thường Kiệt, Tp. Quy Nhơn, Tỉnh Bình Định", "(056)-3821 788", "8h00 - 17h00"],
                        ["42 Phố 11 Vân Giang, P. Vân Giang, Tp. Ninh Bình", "(030)-389 3408", "8h00 - 17h00"],
                        ["283 Cách Mạng Tháng Tám, TX.Thủ Dầu Một, Tỉnh Bình Dương", "0650.3831528", "8h00 - 17h00"],
                        ["47 Khu 2, P. Phước Bình, Tx. Phước Long, Bình Phước", "(0651)-3774 789", "8h00 - 17h00"],
                        ["20 Nguyễn Hội P.Phú Trinh Tp.Phan Thiết, Tỉnh Bình Thuận", "062.382853", "8h00 - 17h00"],
                        ["76 Nguyễn Đình Chiểu, P 2, Tp. Cao Lãnh, Đồng Tháp", "(067)-3874 686", "8h00 - 17h00"]
                    ];
                @endphp

                @foreach ($trungtam as $index => $item)
                    <tr>
                        <td class="col1">{{ $index + 1 }}</td>
                        <td class="col2">
                            <a href="https://maps.google.com/maps?q={{ urlencode($item[0]) }}" target="_blank">
                                📍 {{ $item[0] }}
                            </a>
                        </td>
                        <td class="col3">{{ $item[1] }}</td>
                        <td class="col4">{{ $item[2] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('css')
    <style>
        .warranty-table-container {
            width: 95%;
            max-width: 1200px;
            margin: 40px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background: #fff;
            border-radius: 10px;
            overflow-x: auto;
        }

        .marquee-header {
            height: 60px;
            line-height: 60px;
            font-size: 24px;
            font-weight: bold;
            color: white;
            background: #0C9;
            border-radius: 10px 10px 0 0;
            padding-left: 10px;
        }

        .warranty-table {
            border-collapse: collapse;
            width: 100%;
            font-size: 15px;
        }

        .warranty-table th, .warranty-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #ddd;
        }

        .warranty-table th {
            background-color: #f2f2f2;
            text-align: left;
        }

        .warranty-table tr:nth-of-type(even) {
            background-color: #fafafa;
        }

        .warranty-table td a {
            color: #007bff;
            text-decoration: none;
            transition: all 0.2s;
        }

        .warranty-table td a:hover {
            color: red;
            margin-left: 5px;
            text-decoration: underline;
        }

        .col1 {
            width: 5%;
            text-align: center;
        }

        .col2 {
            width: 50%;
        }

        .col3 {
            width: 20%;
        }

        .col4 {
            width: 25%;
        }
    </style>
@endpush
