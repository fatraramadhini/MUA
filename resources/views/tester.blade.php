<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>

    <style>
        body {
            background: linear-gradient(135deg, #6f00ed, #bb00c4);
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
</head>

<body>


    <div class="container my-5 d-flex justify-content-center">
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


    <script>
        const monthTitle = document.getElementById("monthTitle");
        const calendarBody = document.getElementById("calendarBody");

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

                const today = new Date();
                if (
                    d === today.getDate() &&
                    month === today.getMonth() &&
                    year === today.getFullYear()
                ) {
                    cls += " today";
                }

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

</body>

</html>









{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>


    <style>
        .calendar .day {
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .calendar .day:hover {
            background: #f0f0f0;
        }

        .calendar .today {
            background: #0d6efd;
            color: white;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>

</head>

<body>


    <div class="container my-5">
        <div class="calendar card shadow p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <button class="btn btn-outline-primary btn-sm" id="prevMonth">‹</button>

                <h4 id="monthTitle" class="m-0 fw-bold"></h4>

                <button class="btn btn-outline-primary btn-sm" id="nextMonth">›</button>
            </div>

            <div class="row text-center fw-bold border-bottom pb-2">
                <div class="col">Min</div>
                <div class="col">Sen</div>
                <div class="col">Sel</div>
                <div class="col">Rab</div>
                <div class="col">Kam</div>
                <div class="col">Jum</div>
                <div class="col">Sab</div>
            </div>

            <div id="calendarBody" class="row text-center mt-2"></div>
        </div>
    </div>



    <script>
        const monthTitle = document.getElementById("monthTitle");
        const calendarBody = document.getElementById("calendarBody");

        let date = new Date();

        function renderCalendar() {
            const year = date.getFullYear();
            const month = date.getMonth();

            monthTitle.textContent = date.toLocaleString('id-ID', {
                month: 'long',
                year: 'numeric'
            });

            const firstDay = new Date(year, month, 1).getDay();
            const lastDate = new Date(year, month + 1, 0).getDate();

            calendarBody.innerHTML = "";

            for (let i = 0; i < firstDay; i++) {
                calendarBody.innerHTML += `<div class="col py-2"></div>`;
            }

            for (let day = 1; day <= lastDate; day++) {
                let todayClass = "";

                const today = new Date();
                if (
                    day === today.getDate() &&
                    month === today.getMonth() &&
                    year === today.getFullYear()
                ) {
                    todayClass = "today";
                }

                calendarBody.innerHTML += `
            <div class="col day ${todayClass}">
                ${day}
            </div>
        `;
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


</body>

</html> --}}
