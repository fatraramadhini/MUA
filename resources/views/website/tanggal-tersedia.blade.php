@extends('website.layout')


@section('content')
    @push('css')
        <style>
            body {
                background: linear-gradient(135deg, #0567fa, #0756ff);
                min-height: 100vh;
            }

            .calendar-wrapper {
                width: 380px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: #fff;
                border-radius: 25px;
            }

            .btn-nav {
                background: rgba(255, 255, 255, 0.25);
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
                /* background: #ffffff; */
                color: #6f00ed;
                font-weight: bold;
                box-shadow: 0 0 15px rgba(255, 255, 255, 0.8);
            }
        </style>
    @endpush

    <div class="row">

        <h4 class="text-center text-white mb-3 mt-3">Tanggal Tersedia</h4>

        <div class="container d-flex justify-content-center mb-4">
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

    <div id="modal-container">

        <!-- Modal -->
        <div class="modal fade" id="modal-layanan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modal-label">Layanan</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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


    @push('scripts')
        <script>
            const monthTitle = document.getElementById("monthTitle");
            const calendarBody = document.getElementById("calendarBody");

            let date = new Date();


            const warna = [
                '#1ABC9C', '#16A085', '#2ECC71', '#27AE60', '#3498DB',
                '#2980B9', '#9B59B6', '#8E44AD', '#34495E', '#2C3E50',
                '#F1C40F', '#F39C12', '#E67E22', '#D35400', '#E74C3C',
                '#C0392B', '#ECF0F1', '#BDC3C7', '#95A5A6', '#7F8C8D',
                '#FF6F61', '#6B5B95', '#88B04B', '#F7CAC9', '#92A8D1',
                '#955251', '#B565A7', '#009B77', '#DD4124', '#45B8AC',
                '#EFC050', '#5B5EA6', '#9C9A40', '#DFCFBE', '#55B4B0',
                '#E15D44', '#7FCDCD', '#BC243C', '#C3447A', '#98B4D4',
                '#FF9F1C', '#2EC4B6', '#E71D36', '#011627', '#FFBF69',
                '#A29BFE', '#6C5CE7', '#00B894', '#FAB1A0', '#636E72'
            ];

            function renderCalendar() {

                let tanggalPelaksanaan = @json($order);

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

                    // const today = new Date();
                    var indexDate = `${d}`;
                    var styleDate = ``;

                    var dataOrder = [];
                    tanggalPelaksanaan.forEach(item => {

                        const tanggal = new Date(item.tanggal_pelaksanaan);
                        if (d === tanggal.getDate() && month === tanggal.getMonth() && year === tanggal.getFullYear()) {

                            cls += " today";
                            styleDate = `style="background-color: ${warna[randomInt(0, warna.length - 1)]};"`;
                            dataOrder.push(item);
                        }

                    });

                    calendarBody.innerHTML +=
                        `<div data-items='${JSON.stringify(dataOrder)}' onclick="openModal(this)" class="${cls}" ${styleDate}> ${indexDate}</div>`
                    dataOrder.length = 0;
                }
            }

            function randomInt(min, max) {
                return Math.floor(Math.random() * (max - min + 1)) + min;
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
