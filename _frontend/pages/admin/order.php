<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap 5 CSS from CDN for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS from CDN -->
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, Blink-systemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #333;
        }

        .sidebar {
            background-color: #2c3e50;
            color: #ecf0f1;
            min-height: 100vh;
            padding: 2rem 1rem;
            position: sticky;
            top: 0;
            left: 0;
        }

        .sidebar .nav-link {
            color: #bdc3c7;
            transition: background-color 0.2s, color 0.2s;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .sidebar .nav-link:hover {
            background-color: #34495e;
            color: #fff;
        }

        .sidebar .nav-link.active {
            background-color: #3498db;
            color: #fff;
        }

        .sidebar .nav-link i {
            margin-right: 1rem;
        }

        .dashboard-container {
            padding: 2rem;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .dashboard-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }

        h1 {
            font-weight: 600;
            color: #2c3e50;
        }

        #myTable_wrapper {
            margin-top: 20px;
        }

        .status-badge {
            padding: .35em .65em;
            font-size: .75em;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25rem;
        }

        .status-pending {
            background-color: #ffc107;
            color: #212529;
        }

        .status-done {
            background-color: #28a745;
        }

        .status-confirmed {
            background-color: #5cb85c;
        }

        .status-paid {
            background-color: #007bff;
        }

        .status-cancelled {
            background-color: #dc3545;
        }

        .action-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            margin: 0 5px;
            font-size: 1.1rem;
            transition: color 0.2s ease-in-out;
        }

        .action-done {
            color: #28a745;
        }

        .action-done:hover {
            color: #1e7e34;
        }

        .action-pay {
            color: #007bff;
        }

        .action-pay:hover {
            color: #0056b3;
        }

        .action-cancel {
            color: #dc3545;
        }

        .action-cancel:hover {
            color: #b21f2d;
        }

        .modal-custom {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-custom.show {
            display: flex;
        }

        .modal-content-custom {
            position: relative;
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .5);
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .modal-header-custom {
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 1rem;
        }

        .modal-body-custom {
            padding-bottom: 1rem;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-lg-2 d-none d-lg-block sidebar">
                <h4 class="text-white text-center mb-5">Admin Panel</h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-cart-shopping"></i> Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-users"></i> Customers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-gear"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content Area -->
            <main class="col-lg-10 p-0">
                <div class="dashboard-container">
                    <header class="dashboard-header">
                        <h1 class="display-5">Order Management</h1>
                        <p class="lead text-muted">A comprehensive overview of recent orders.</p>
                    </header>

                    <main>
                        <table id="myTable" class="table table-hover w-100">
                            <thead>
                                <tr>
                                    <th>Order Number</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Date End</th>
                                    <th>Amount to Pay</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </main>
                </div>
            </main>
        </div>
    </div>

    <!-- NEW PAYMENT MODAL -->
    <div id="paymentModal" class="modal-custom">
        <div class="modal-content-custom">
            <div class="modal-header-custom">
                <h5 class="modal-title">Enter Payment Details</h5>
            </div>
            <div class="modal-body-custom">
                <form id="paymentForm">
                    <div class="mb-3">
                        <label for="amountToPay" class="form-label">Amount to Pay</label>
                        <input type="text" class="form-control" id="amountToPay" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="amountReceived" class="form-label">Amount Received</label>
                        <input type="number" class="form-control" id="amountReceived" required>
                    </div>
                    <div id="paymentMessage" class="mt-2 text-danger"></div>
                </form>
            </div>
            <div class="modal-footer-custom">
                <button type="button" class="btn btn-secondary" id="paymentCancelBtn">Cancel</button>
                <button type="submit" form="paymentForm" class="btn btn-primary" id="paymentSubmitBtn">Submit</button>
            </div>
        </div>
    </div>

    <!-- jQuery and DataTables JavaScript from CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <?=import_currency()?>
    <?= import_tyrux() ?>
    <?= import_twal() ?>

    <script>
        $(document).ready(async function() {
            // Sample data with the new 'amount' field
            var data = null;
            /** 
            var data = [
                { "orderNumber": "ORD-1001", "customer": "John Doe", "date": "2025-09-10", "status": "Pending", "dateEnd": "N/A", "amount": 150.00 },
                { "orderNumber": "ORD-1002", "customer": "Jane Smith", "date": "2025-09-09", "status": "Done", "dateEnd": "2025-09-12", "amount": 250.75 },
                { "orderNumber": "ORD-1003", "customer": "Peter Jones", "date": "2025-09-08", "status": "Paid", "dateEnd": "2025-09-11", "amount": 75.50 },
                { "orderNumber": "ORD-1004", "customer": "Mary Lee", "date": "2025-09-07", "status": "Cancelled", "dateEnd": "N/A", "amount": 300.00 },
                { "orderNumber": "ORD-1005", "customer": "Robert Kim", "date": "2025-09-06", "status": "Pending", "dateEnd": "N/A", "amount": 120.25 },
                { "orderNumber": "ORD-1006", "customer": "Michael Brown", "date": "2025-09-05", "status": "Done", "dateEnd": "2025-09-08", "amount": 99.99 },
                { "orderNumber": "ORD-1007", "customer": "Lisa Davis", "date": "2025-09-04", "status": "Paid", "dateEnd": "2025-09-06", "amount": 425.10 }
            ];**/

            function getShedule($id){
                return new Promise((resolve, reject)=>{
                    tyrax.get({
                        url: "schedule/getbyid",
                        request: {id: $id},
                        response: (send)=>{
                            if(send.code == 200){
                                resolve(send.schedule);
                            }else{
                                reject([]);
                            }
                        }
                    })
                })
            }

            function getAllOrders() {
                return new Promise((resolve, reject) => {
                    tyrax.post({
                        url: "order/all",
                        response: async(send) => {
                            if (send.code == 200) {
                                $data = send.data;
                                resolve($data);
                            } else {
                                reject([]);
                            }
                        }
                    })
                });
            }

            data = await getAllOrders();
            console.log(data);
            // Initialize DataTables
            var table = $('#myTable').DataTable({
                data: data,
                columns: [{
                        data: 'ordernumber',
                        title: 'Order Number'
                    },
                    {
                        data: 'customer',
                        title: 'Customer ID'
                    }, // replace with name if you have a join
                    {
                        data: 'price',
                        title: 'Price',
                        render: function(data, type, row){
                            return CURRENCY.peso(data);
                        }
                    },
                    {
                        data: 'dp',
                        title: 'Downpayment',
                        render: function(data, type, row){
                            return CURRENCY.peso(data);
                        }
                    },
                    {
                        data: 'status',
                        title: 'Status',
                        render: function(data, type, row) {
                            // Example: numeric -> label
                            let statusMap = {
                                0: {
                                    label: 'Pending',
                                    class: 'pending'
                                },
                                1: {
                                    label: 'Paid DP',
                                    class: 'confirmed'
                                },
                                2: {
                                    label: 'Cancelled',
                                    class: 'cancelled'
                                },
                                10: {
                                    label: 'PAID',
                                    class: 'confirmed'
                                }
                            };
                            let status = statusMap[data] || {
                                label: 'Unknown',
                                class: 'unknown'
                            };
                            return `<span class="status-badge status-${status.class}">${status.label}</span>`;
                        }
                    },
                    {
                        data: 'dateset',
                        title: 'Date Scedhule'
                    }, // or remove if not needed
                    {
                        data: 'topay',
                        title: 'Amount to Pay',
                        render: function(data, type, row) {
                            return CURRENCY.peso(data);
                        }
                    },
                    {
                        data: null,
                        title: 'Action',
                        render: function(data, type, row, meta) {
                            return `
                    <button class="action-btn action-done" data-action="Done" data-index="${meta.row}" title="Mark as Done"><i class="fa-solid fa-check"></i></button>
                    <button class="action-btn action-pay" data-action="Paid" data-index="${meta.row}" title="Mark as Paid"><i class="fa-solid fa-credit-card"></i></button>
                    <button class="action-btn action-cancel" data-action="Cancelled" data-index="${meta.row}" title="Cancel Order"><i class="fa-solid fa-xmark"></i></button>
                `;
                        },
                        orderable: false
                    }
                ],
                responsive: true
            });


            // Handle action button clicks using a delegated event listener
            $('#myTable').on('click', '.action-btn', function() {
                var action = $(this).data('action');
                var rowIndex = $(this).data('index');
                var rowData = table.row(rowIndex).data();

                if (action === 'Paid') {
                    showPaymentModal(rowData, rowIndex);
                } else {
                    // Use a simple alert for 'Done' and 'Cancelled' actions
                    alert(`Order ${rowData.orderNumber} has been marked as "${action}".`);

                    var newDateEnd = (action === 'Done') ? new Date().toISOString().slice(0, 10) : rowData.dateEnd;
                    rowData.status = action;
                    rowData.dateEnd = newDateEnd;
                    table.row(rowIndex).data(rowData).draw();
                }
            });

            // Payment Modal Logic
            var paymentModal = $('#paymentModal');
            var amountToPayInput = $('#amountToPay');
            var amountReceivedInput = $('#amountReceived');
            var paymentMessage = $('#paymentMessage');
            var paymentSubmitBtn = $('#paymentSubmitBtn');
            var paymentCancelBtn = $('#paymentCancelBtn');

            async function checkOrder($id){
                return await tyrax.async({
                    url: "order/getbyid",
                    request: {id: $id}
                });
            }

            async function showPaymentModal(rowData, rowIndex) {
                if(rowData.status == 0){
                    twal.err("Customer must need to pay downpayment first");return;
                }
                if(rowData.status == 2){
                    twal.err("Customer already cancelled the order");return;
                }
                if(rowData.status ==10){
                    twal.err("Customer already paid this order");return;
                }
                if(rowData.status != 1){
                    twal.err("Order error");return;
                }
                amountToPayInput.val(parseFloat(rowData.topay).toFixed(2));
                amountReceivedInput.val('');
                paymentMessage.text('');
                paymentModal.addClass('show');

                paymentSubmitBtn.off('click').on('click', function(e) {
                    e.preventDefault(); 

                    var amountToPay = parseFloat(amountToPayInput.val());
                    var amountReceived = parseFloat(amountReceivedInput.val());

                    if (isNaN(amountReceived) || amountReceived <= 0) {
                        paymentMessage.text('Please enter a valid amount.');
                        return;
                    }

                    // You can add more complex validation here if needed, like checking if amountReceived matches amountToPay
                    // For now, we'll just set the status to "Paid" if a valid number is entered.

                    // Update the row data
                    rowData.status = 'Paid';
                    rowData.dateEnd = new Date().toISOString().slice(0, 10);

                    // Redraw the table
                    table.row(rowIndex).data(rowData).draw();

                    // Hide the modal
                    paymentModal.removeClass('show');
                });

                paymentCancelBtn.off('click').on('click', function() {
                    paymentModal.removeClass('show');
                });
            }
        });
    </script>
</body>

</html>