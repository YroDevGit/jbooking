<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" rel="stylesheet">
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
                        <a class="nav-link" href="<?=page('admin/package')?>">
                            <i class="fa-solid fa-cart-shopping"></i> Package
                        </a>
                    </li>
                    <li class="nav-item" style="display: none;">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-users"></i> Customers
                        </a>
                    </li>
                    <li class="nav-item" style="display: none;">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-gear"></i> Settings
                        </a>
                    </li>

                    <li class="nav-item" >
                        <a class="nav-link" href="/">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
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
                        <input type="number" name="amount" class="form-control" id="amountReceived" required>
                    </div>
                    <div id="paymentMessage" class="mt-2 text-danger"></div>

                    <div class="modal-footer-custom">
                        <button type="button" class="btn btn-secondary" id="paymentCancelBtn">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-primary" style="display: none;" id="paymentSubmitBtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <?= import_currency() ?>
    <?= import_tyrux() ?>
    <?= import_twal() ?>

    <script>
        $(document).ready(async function() {
            var data = null;
            let topay = 0;

            function getShedule($id) {
                return new Promise((resolve, reject) => {
                    tyrax.get({
                        url: "schedule/getbyid",
                        request: {
                            id: $id
                        },
                        response: (send) => {
                            if (send.code == 200) {
                                resolve(send.schedule);
                            } else {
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
                        response: async (send) => {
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
            var table = $('#myTable').DataTable({
                data: data,
                columns: [{
                        data: 'ordernumber',
                        title: 'Order Number'
                    },
                    {
                        data: 'customer',
                        title: 'Customer ID'
                    },
                    {
                        data: 'price',
                        title: 'Price',
                        render: function(data, type, row) {
                            return CURRENCY.peso(data);
                        }
                    },
                    {
                        data: 'dp',
                        title: 'Downpayment',
                        render: function(data, type, row) {
                            return CURRENCY.peso(data);
                        }
                    },
                    {
                        data: 'paid',
                        title: 'Status',
                        render: function(data, type, row) {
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
                                    class: 'paid'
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
                    },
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
                    <button style='display:none' class="action-btn action-done" data-action="Done" data-index="${meta.row}" title="Mark as Done"><i class="fa-solid fa-check"></i></button>
                    <button class="action-btn action-pay" data-action="Paid" data-index="${meta.row}" title="Mark as Paid"><i class="fa-solid fa-credit-card"></i></button>
                    <button style='display:none' class="action-btn action-cancel" data-action="Cancelled" data-index="${meta.row}" title="Cancel Order"><i class="fa-solid fa-xmark"></i></button>
                `;
                        },
                        orderable: false
                    }
                ],
                responsive: true
            });


            $('#myTable').on('click', '.action-btn', function() {
                var action = $(this).data('action');
                var rowIndex = $(this).data('index');
                var rowData = table.row(rowIndex).data();

                if (action === 'Paid') {
                    showPaymentModal(rowData, rowIndex);
                } else {
                    alert(`Order ${rowData.orderNumber} has been marked as "${action}".`);

                    var newDateEnd = (action === 'Done') ? new Date().toISOString().slice(0, 10) : rowData.dateEnd;
                    rowData.status = action;
                    rowData.dateEnd = newDateEnd;
                    table.row(rowIndex).data(rowData).draw();
                }
            });

            var paymentModal = $('#paymentModal');
            var amountToPayInput = $('#amountToPay');
            var amountReceivedInput = $('#amountReceived');
            var paymentMessage = $('#paymentMessage');
            var paymentSubmitBtn = $('#paymentSubmitBtn');
            var paymentCancelBtn = $('#paymentCancelBtn');

            async function checkOrder($id) {
                return await tyrax.async({
                    url: "order/getbyid",
                    request: {
                        id: $id
                    }
                });
            }

            let checkoutbasket = [];
            
            async function showPaymentModal(rowData, rowIndex) {
                //console.log(rowData);
                checkoutbasket["orderid"] = rowData['id'];
                topay = rowData['topay'];
                if (rowData.paid == 0) {
                    twal.err("Customer must need to pay downpayment first");
                    return;
                }
                if (rowData.paid == 2) {
                    twal.err("Customer already cancelled the order");
                    return;
                }
                if (rowData.paid == 10) {
                    twal.err("Customer already paid this order");
                    return;
                }
                if (rowData.paid != 1) {
                    twal.err("Order error");
                    return;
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

                    rowData.status = 'Paid';
                    rowData.dateEnd = new Date().toISOString().slice(0, 10);

                    table.row(rowIndex).data(rowData).draw();

                    paymentModal.removeClass('show');
                });

                paymentCancelBtn.off('click').on('click', function() {
                    paymentModal.removeClass('show');
                });
            }

            document.querySelector("#paymentForm").addEventListener("submit", function() {
                event.preventDefault();
                $data = DOM.form_data("#paymentForm");
                $data['order'] = checkoutbasket["orderid"];
                tyrax.post({
                    url: "transaction/pay",
                    request: $data,
                    response: (send)=>{
                        if(send.code == 200){
                            $amount = send.amount;
                            $topay = send.topay;
                            $change = send.change;
                            twal.ok("Order paid").then(()=>{
                                twal.info({
                                    title: "Details",
                                    html: true,
                                    text: `<div>Total: ${CURRENCY.peso($topay)}</div><div>Paid: ${CURRENCY.peso($amount)}</div><div><b>Change: ${CURRENCY.peso($change.toFixed(2))}</b></div>`,
                                }).then(()=>location.reload());
                            });
                        }else{
                            twal.err(send.message);
                        }
                    }
                })
            })
        });
    </script>
</body>

</html>