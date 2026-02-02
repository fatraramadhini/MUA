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
            background: #ffffff;
            color: #6f00ed;
            font-weight: bold;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.8);
        }
    </style>
@endpush

<div class="row">

    <h4 class="text-center text-white mb-3 mt-3">Tanggal Tersedia</h4>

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


@push('scripts')
    <script>
        const monthTitle = document.getElementById("monthTitle");
        const calendarBody = document.getElementById("calendarBody");

        let date = new Date();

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

                tanggalPelaksanaan.forEach(item => {
                    const tanggal = new Date(item.tanggal_pelaksanaan);
                    if (
                        d === tanggal.getDate() &&
                        month === tanggal.getMonth() &&
                        year === tanggal.getFullYear()
                    ) {
                        cls += " today";
                    }
                });
                // if (
                //     d === today.getDate() &&
                //     month === today.getMonth() &&
                //     year === today.getFullYear()
                // ) {
                //     cls += " today";
                // }

                calendarBody.innerHTML += `<div class="${cls}">${d}</div>`;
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
    </script>
@endpush
