@extends('admin-views.layout')

@section('content')
    @push('css')
        <style>
            .calendar-wrapper {
                width: 380px;
                border-radius: 20px;
                background: rgba(67, 0, 255, 0.15);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: #0010f3;
                border-radius: 25px;
            }

            .btn-nav {
                background: rgba(0, 17, 255, 0.25);
                border: none;
                padding: 8px 14px;
                border-radius: 10px;
                font-size: 20px;
                color: white;
                transition: 0.3s ease;
                cursor: pointer;
            }

            .btn-nav:hover {
                background: rgba(255, 255, 255, 0.45);
            }

            .calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 8px;
            }

            .day-name {
                font-weight: bold;
                opacity: 0.8;
                text-align: center;
            }

            .calendar-day {
                padding: 12px 0;
                text-align: center;
                border-radius: 12px;
                transition: 0.25s;
                font-size: 16px;
                cursor: pointer;
            }

            .calendar-day:hover {
                background: rgba(255, 255, 255, 0.25);
                transform: translateY(-4px);
            }

            .today {
                background: #ff0000;
                color: #6f00ed;
                font-weight: bold;
                box-shadow: 0 0 15px rgba(255, 255, 255, 0.8);
            }
        </style>
    @endpush


    <div class="row" id="tanggal-tersedia">

        <div class="col-lg-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center mb-3 mt-3">Tanggal Tersedia</h4>
                </div>
                <div class="card-body">
                    <div class="container d-flex justify-content-center">
                        <div class="calendar-wrapper p-4 shadow-lg">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <button class="btn-nav" id="prevMonth">‹</button>

                                <h3 id="monthTitle" class="text-center fw-bold m-0"></h3>

                                <button class="btn-nav" id="nextMonth">›</button>
                            </div>

                            <div class="calendar-grid">
                                <div class="day-name">Min</div>
                                <div class="day-name">Sen</div>
                                <div class="day-name">Sel</div>
                                <div class="day-name">Rab</div>
                                <div class="day-name">Kam</div>
                                <div class="day-name">Jum</div>
                                <div class="day-name">Sab</div>
                            </div>

                            <div id="calendarBody" class="calendar-grid mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Data Orderan</h3>
                </div>

                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kode Pesanan</th>
                                <th>Produk</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Tanggal Pelaksanaan</th>
                                <th>Alamat</th>
                                <th>Nomor Telpon</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @php
                                $nomor = 1;
                            @endphp
                            @foreach ($allOrder as $item)
                                <tr>
                                    <td>{{ $nomor++ }}</td>
                                    <td>{{ $item->user->username }}</td>
                                    <td>{{ $item->kode_pesanan }}</td>
                                    <td>{{ $item->produk->nama }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y H:i') }}
                                    </td>
                                    {{-- <td>{{ $item->tanggal_pelaksanaan->translatedFormat('d F Y H:i') }}</td> --}}
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->locale('id')->translatedFormat('l, d F Y H:i') }}
                                    </td>
                                    <td>{{ $item->lokasi_pelaksanaan }}</td>
                                    <td>{{ $item->nomor_telpon }}</td>
                                    <td>{{ $item->message }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-container">

        <!-- Modal -->
        <div class="modal fade" id="modal-layanan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title fs-5" id="modal-label">Layanan</h4>
                        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama Layanan</th>
                                    <th>Tanggal Pelaksanaan</th>
                                    <th>Lokasi Pelaksanaan</th>
                                </tr>

                            </thead>

                            <tbody id="tabel-body">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Bar chart</h4>
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    @push('chartscript')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.min.js"
            integrity="sha512-n/G+dROKbKL3GVngGWmWfwK0yPctjZQM752diVYnXZtD/48agpUKLIn0xDQL9ydZ91x6BiOmTIFwWjjFi2kEFg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script>
            const ctx = document.getElementById('barChart');
            var labelBulan = @json($labels);
            var dataJumlah = @json($data);

            new Chart(ctx, {
                type: 'bar', // jenis chart
                data: {
                    labels: labelBulan,
                    datasets: [{
                        label: 'Order',
                        data: dataJumlah,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>

        <script>
            const monthTitle = document.getElementById("monthTitle");
            const calendarBody = document.getElementById("calendarBody");
            let tanggalPelaksanaan = @json($order);

            let date = new Date();

            function renderCalendar() {

                const year = date.getFullYear();

                const month = date.getMonth();

                monthTitle.textContent = date.toLocaleString("id-ID", {
                    month: "long",
                    year: "numeric",
                });

                const firstDay = new Date(year, month, 1).getDay();
                const lastDate = new Date(year, month + 1, 0).getDate();

                calendarBody.innerHTML = "";

                for (let i = 0; i < firstDay; i++) {
                    calendarBody.innerHTML += `<div class="calendar-day empty"></div>`;
                }

                for (let d = 1; d <= lastDate; d++) {
                    let cls = "calendar-day";

                    // var tanggalDate = `${d}`;
                    var indexDate = `${d}`;
                    var dataOrder = [];
                    tanggalPelaksanaan.forEach(item => {
                        const tanggal = new Date(item.tanggal_pelaksanaan);
                        if (d === tanggal.getDate() && month === tanggal.getMonth() && year === tanggal.getFullYear()) {
                            cls += " today";
                            dataOrder.push(item);
                        }



                    });
                    calendarBody.innerHTML +=
                        `<div data-items='${JSON.stringify(dataOrder)}' onclick="openModal(this)" class="${cls}"> ${indexDate}</div>`
                    dataOrder.length = 0;

                    // calendarBody.innerHTML += `<div class="${cls}">${tanggalDate}</div>`;

                    // dataOrder.length = 0;
                }
            }

            document.getElementById("prevMonth").onclick = () => {
                date.setMonth(date.getMonth() - 1);
                renderCalendar();
            };

            document.getElementById("nextMonth").onclick = () => {
                date.setMonth(date.getMonth() + 1);
                renderCalendar();
            };

            renderCalendar();


            function openModal(event) {

                const items = JSON.parse(event.dataset.items);
                htmlTable = ``;
                htmlLabelModal = ``;
                items.forEach(element => {

                    htmlLabelModal = "Layanan Pada Tanggal " + new Date(element.tanggal_pelaksanaan).toLocaleDateString(
                        'id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                        });

                    htmlTable += `
                    <tr>
                        <td>${element.produk.nama}</td>
                        <td>${new Date(element.tanggal_pelaksanaan).toLocaleDateString('id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            })}
                        </td>
                        <td>${element.lokasi_pelaksanaan}</td>
                    </tr>
                    `;
                });

                $("#tabel-body").html(htmlTable);
                $("#modal-label").html(htmlLabelModal);
                $("#modal-layanan").modal('show');

            }
        </script>
    @endpush
@endsection
