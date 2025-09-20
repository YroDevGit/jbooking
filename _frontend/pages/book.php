<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>High-Quality Landing Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --primary-color: #6c63ff;
            --secondary-color: #f0f4f8;
            --dark-color: #2c3e50;
            --text-color: #495057;
            --border-color: #e9ecef;
            --light-bg: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--secondary-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .navbar {
            background-color: var(--light-bg);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--dark-color);
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-color);
            margin-right: 1.5rem;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .hero-section {
            background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 5rem 0;
            text-align: center;
            border-bottom-left-radius: 2rem;
            border-bottom-right-radius: 2rem;
            margin-bottom: 2rem;
        }

        .hero-section h1 {
            font-weight: 800;
            color: var(--dark-color);
            margin-bottom: 1rem;
            font-size: 2.5rem;
        }

        .hero-section p {
            font-size: 1.1rem;
            color: var(--text-color);
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        .btn-cta {
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.4);
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            background-color: #5a52d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 99, 255, 0.5);
        }

        .booking-container {
            max-width: 900px;
            padding: 0 1rem 2rem;
        }

        .card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .header-title {
            color: var(--dark-color);
            font-weight: 700;
        }
        .err{
            font-size: small;
            color: red;
        }

        /* Calendar Styling */
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .calendar-header h4 {
            font-weight: 600;
            margin: 0;
            color: var(--dark-color);
        }

        .calendar-body {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.5rem;
            text-align: center;
        }

        .day-name,
        .day-box {
            padding: 0.75rem 0.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
        }

        .day-name {
            color: #888;
        }

        .day-box {
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            border: 1px solid transparent;
            font-weight: 600;
        }

        .day-box:not(.disabled):hover {
            background-color: var(--secondary-color);
            border-color: var(--border-color);
        }

        .day-box.selected {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
        }

        .day-box.disabled {
            color: #ccc;
            cursor: not-allowed;
            background-color: transparent;
        }

        .calendar-nav button {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-color);
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }

        .calendar-nav button:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Booking Form Styling */
        #booking-form-section {
            display: none;
            padding: 1.5rem;
            background-color: var(--light-bg);
            border-top: 1px solid var(--border-color);
        }

        .form-label {
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-control,
        .form-select {
            border-radius: 0.5rem;
            border-color: var(--border-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #5a52d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 99, 255, 0.3);
        }

        .day-box {
            position: relative;
        }

        .day-dot {
            position: absolute;
            bottom: 12px;
            /* Adjust as needed for vertical positioning */
            left: 50%;
            transform: translateX(-50%);
            width: 15px;
            /* Size of the dot */
            height: 4px;
            /* Size of the dot */
            background-color: red;
            /* Color of the dot */
            border-radius: 50%;
            /* Makes it a circle */
        }


        /* Responsive Design */
        @media (min-width: 768px) {
            .card-body.d-flex {
                flex-direction: row;
            }

            .calendar-container {
                padding-right: 1.5rem;
            }

            #booking-form-section {
                border-top: none;
                border-left: 1px solid var(--border-color);
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container-fluid booking-container">
            <a class="navbar-brand" href="#">BOOKING</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#booking">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">More</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=page('login')?>">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container booking-container">
            <h1>EVENT BOOKING SYSTEM</h1>
            <p>Book your next meeting or event with our simple, intuitive, and high-quality calendar system. Pick a date, fill out your details, and you're all set!</p>
            <a href="#booking" class="btn btn-cta">Book Now!</a>
        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="container booking-container mt-4">
        <div class="card">
            <div class="card-body p-4 d-flex flex-column flex-md-row">
                <!-- Calendar Section -->
                <div class="calendar-container w-100 me-md-4 mb-4 mb-md-0">
                    <h2 class="header-title mb-4">Book Your Appointment</h2>
                    <div class="calendar-header d-flex justify-content-between align-items-center">
                        <button class="btn btn-light" id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                        <div class="d-flex align-items-center">
                            <h4 id="monthYear" class="me-2 mb-0"></h4>
                            <select id="yearSelect" class="form-select form-select-sm"></select>
                        </div>
                        <button class="btn btn-light" id="nextMonth"><i class="fas fa-chevron-right"></i></button>
                    </div>
                    <div class="calendar-grid mt-3">
                        <div class="calendar-body day-names">
                            <div class="day-name">Sun</div>
                            <div class="day-name">Mon</div>
                            <div class="day-name">Tue</div>
                            <div class="day-name">Wed</div>
                            <div class="day-name">Thu</div>
                            <div class="day-name">Fri</div>
                            <div class="day-name">Sat</div>
                        </div>
                        <div class="calendar-body days-container mt-2" id="calendarDays">
                            <!-- Calendar days will be generated here by JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Booking Form Section -->
                <div id="booking-form-section" class="w-100">
                    <form id="bookform">
                        <h4 class="mb-3 header-title">Booking Details</h4>
                        <div class="mb-3">
                            <label for="selectedDate" class="form-label">Selected Date</label>
                            <input type="text" class="form-control" id="selectedDate" readonly>
                            <input type="hidden" id="selectedDate1" name="selectedDate1">
                        </div>
                        <div class="mb-3">
                            <label for="bookingTime" class="form-label">Select Time Slot <span id=""></span></label>
                            <select class="form-select" id="bookingTime">
                                <?php $ampm = ""; ?>
                                <?php for ($i = 1; $i <= 24; $i = $i + 1): ?>
                                    <?php
                                    if ($i > 12) {
                                        $ii = $i - 12;
                                        $ampm = "PM";
                                    } else {
                                        $ampm = "AM";
                                        $ii = $i;
                                    }

                                    $real = "";
                                    if ($i >= 10) {
                                        $real = $i;
                                    } else {
                                        $real = "0" . $i;
                                    }
                                    ?>
                                    <?php if ($ii >= 10): ?>
                                        <option value="<?= $real ?>:00:00"><?= $ii ?>:00 <?= $ampm ?></option>
                                    <?php else: ?>
                                        <option value="<?= $real ?>:00:00">0<?= $ii ?>:00 <?= $ampm ?></option>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <span id="newenddate" style="color:green;"></span>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Event <span class="err" id="e_event"></span></label>
                            <select name="event" class="form-control" id="event"></select>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name <span class="err" id="e_fullname"></span></label>
                            <input type="text" class="form-control" name="fullname" id="fullname" >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address <span class="err" id="e_email"></span></label>
                            <input type="text" class="form-control" name="email" id="email" >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact <span class="err" id="e_contact"></span></label>
                            <input type="text" class="form-control" name="contact" id="contact" >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address <span class="err" id="e_address"></span></label>
                            <input type="text" class="form-control" name="address" id="address" >
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Book Now</button>
                        <button type="submit" style="display: none;" class="btn btn-primary w-100 mt-3" id="bookNowBtn" data-bs-toggle="modal" data-bs-target="#successModal">Book Now</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pt-0">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h4 class="modal-title mt-3 mb-2 fw-bold" id="successModalLabel">Booking Confirmed!</h4>
                    <p>Thank you for your booking! We have received your details.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="<?= assets('code/loading.js') ?>"></script>
    <?= import_twal() ?>
    <?= import_swal() ?>
    <?= import_tyrux() ?>
    <script src="<?= assets('code/secure.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        addEventListener('DOMContentLoaded', () => {

            selectedDate1.addEventListener("change", function() {
                changeDate();
            });
            bookingTime.addEventListener("change", function() {
                changeDate();
            })

            function changeDate() {
                const seldate = selectedDate1.value;
                const booktime = bookingTime.value;

                tyrax.post({
                    url: "process/checkdate",
                    data: {
                        date: seldate,
                        time: booktime
                    },
                    response: (response) => {
                        if (response.code == 200) {
                            const text = response.text;
                            newenddate.innerHTML = "END: " + text;
                        }
                    }
                });
            }

            tyrax.post({
                url: "events/get",
                response: (response) => {
                    if (response.code == 200) {
                        const data = response.data;
                        data.forEach(column => {
                            const encryptedid = SECURE.encrypt(column.id);
                            DOM.add_html("#event", `<option value="${encryptedid}">${column.event}</option>`)
                        });
                    }
                }
            });

            async function checkDate(date) {
                return new Promise((resolve, reject) => {
                    tyrax.post({
                        url: "schedule/all",
                        data: {
                            date: date
                        },
                        response: (response) => {
                            resolve(response.code);
                        },
                        error: (err) => {
                            reject(err.code);
                        }
                    })
                });
            }

            async function isAvailable(date) {
                LOADING.load(true);

                return new Promise((resolve, reject) => {
                    tyrax.post({
                        url: "schedule/check",
                        data: {
                            date
                        },
                        response: (response) => {
                            resolve(response.code === 200);
                        },
                        error: (err) => {
                            reject(err);
                        },
                        finally: () => {
                            LOADING.load(false);
                        }
                    });
                });
            }
            const calendarDays = document.getElementById('calendarDays');
            const monthYearEl = document.getElementById('monthYear');
            const yearSelect = document.getElementById('yearSelect');
            const prevMonthBtn = document.getElementById('prevMonth');
            const nextMonthBtn = document.getElementById('nextMonth');
            const bookingFormSection = document.getElementById('booking-form-section');
            const selectedDateInput = document.getElementById('selectedDate');
            const bookNowBtn = document.getElementById('bookNowBtn');
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));

            let currentDate = new Date();
            let selectedDate = null;

            const populateYearSelect = () => {
                const currentYear = new Date().getFullYear();
                yearSelect.innerHTML = '';
                for (let i = currentYear; i <= currentYear + 5; i++) {
                    const option = document.createElement('option');
                    option.value = i;
                    option.textContent = i;
                    if (i === currentDate.getFullYear()) {
                        option.selected = true;
                    }
                    yearSelect.appendChild(option);
                }
            };

            const renderCalendar = async () => {
                LOADING.load(true);
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);
                const today = new Date();

                monthYearEl.textContent = `${firstDay.toLocaleString('default', { month: 'long' })}`;
                yearSelect.value = year;
                calendarDays.innerHTML = '';

                // Add empty boxes for the first week
                let dayOfWeek = firstDay.getDay();
                for (let i = 0; i < dayOfWeek; i++) {
                    const emptyBox = document.createElement('div');
                    emptyBox.classList.add('day-box', 'disabled');
                    calendarDays.appendChild(emptyBox);
                }

                let monthReal = month + 1;
                let mmm = String(monthReal >= 10 ? monthReal : "0" + "" + monthReal);
                // Add the days of the month
                for (let day = 1; day <= lastDay.getDate(); day++) {
                    const dayBox = document.createElement('div');
                    const fldate = year + "-" + String(mmm) + "-" + String(day);
                    dayBox.classList.add('day-box');
                    day = day >= 10 ? day : "0" + "" + day;
                    dayBox.setAttribute("dt", fldate);
                    dayBox.textContent = day;

                    const dayDate = new Date(year, month, day);

                    // Disable past dates
                    if (dayDate <= new Date(today.getFullYear(), today.getMonth(), today.getDate())) {
                        dayBox.classList.add('disabled');
                    } else {
                        dbox = dayBox.getAttribute("dt");
                        const isAvail = await checkDate(dbox);
                        //console.log(isAvail);
                        if (isAvail != 200) {
                            const dot = document.createElement("span");
                            dot.classList.add("day-dot");
                            dayBox.appendChild(dot);
                        }
                        //console.log(dbox);
                        dayBox.addEventListener('click', async () => {
                            const seldate = dayBox.getAttribute("dt");
                            const available = await isAvailable(seldate);
                            if (!available) {
                                twal.err({
                                    title: "Error",
                                    text: "Date not available"
                                }).then(() => {
                                    bookingFormSection.style.display = 'none';
                                });

                                return;
                            }
                            if (selectedDate) {
                                const prevSelected = document.querySelector('.day-box.selected');
                                if (prevSelected) {
                                    prevSelected.classList.remove('selected');
                                }
                            }
                            dayBox.classList.add('selected');
                            selectedDate = dayDate;
                            document.querySelector("#selectedDate1").value = fldate;
                            selectedDateInput.value = dayDate.toDateString();
                            bookingFormSection.style.display = 'block';
                            changeDate();
                        });
                    }
                    calendarDays.appendChild(dayBox);
                }
                LOADING.load(false);
            };

            prevMonthBtn.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            nextMonthBtn.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            yearSelect.addEventListener('change', () => {
                currentDate.setFullYear(yearSelect.value);
                renderCalendar();
            });

            bookNowBtn.addEventListener('click', (e) => {
                // Check form validity before showing the modal
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const time = document.getElementById('bookingTime').value;

                if (selectedDate && name && email && time) {
                    // In a real application, you would send this data to a server.
                    const bookingDetails = {
                        date: selectedDate.toDateString(),
                        time: time,
                        name: name,
                        email: email
                    };
                    console.log('Booking submitted:', bookingDetails);

                    // Show the success modal
                    successModal.show();

                    // Reset the form and calendar state
                    bookingFormSection.style.display = 'none';
                    const currentSelected = document.querySelector('.day-box.selected');
                    if (currentSelected) {
                        currentSelected.classList.remove('selected');
                    }
                    selectedDate = null;
                    selectedDateInput.value = '';
                    document.getElementById('name').value = '';
                    document.getElementById('email').value = '';
                    document.getElementById('bookingTime').value = '10:00 AM';
                } else {
                    // Use the modal to show an error message.
                    const errorModal = new bootstrap.Modal(document.getElementById('successModal'));
                    const modalBody = document.querySelector('#successModal .modal-body');
                    modalBody.innerHTML = `<i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                                      <h4 class="modal-title mt-3 mb-2 fw-bold">Missing Information</h4>
                                      <p>Please fill out all the fields and select a date.</p>`;
                    errorModal.show();
                }
            });

            // Listen for the modal to be hidden to reset its content
            document.getElementById('successModal').addEventListener('hidden.bs.modal', function() {
                const modalBody = document.querySelector('#successModal .modal-body');
                modalBody.innerHTML = `<i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                                  <h4 class="modal-title mt-3 mb-2 fw-bold" id="successModalLabel">Booking Confirmed!</h4>
                                  <p>Thank you for your booking! We have received your details.</p>`;
            });

            populateYearSelect();
            renderCalendar();
        });
    </script>

    <script>
        bookform.addEventListener("submit", () => {
            DOM.set_html(".err", "");
            LOADING.load(true);
            event.preventDefault();
            const data = DOM.form_data("#bookform");
            const val = document.querySelector("#event").value;
            data['event'] = SECURE.decrypt(val);
            data['date'] = document.querySelector("#selectedDate1").value;

            tyrax.post({
                url: "schedule/add",
                data: data,
                response: (resp) => {
                    if (resp.code == 200) {
                        twal.ok({
                            title: "Success",
                            text: "Booking submitted, check your email."
                        }).then(()=>{
                            location.reload();
                        });
                    } else if (resp.code == 409) {
                        const errors = resp.errors;
                        twal.err({
                            title: "Error",
                            text: resp.message
                        });
                        for(er in errors){
                            DOM.set_html(`#e_${er}`, "*"+errors[er]);
                        }
                    } else {
                        twal.err({
                            title: "Error",
                            text: `${resp.message}`,
                            html: true
                        });
                    }
                },
                finally: ()=>{
                    LOADING.load(false);
                }
            })
        });
    </script>
</body>

</html>