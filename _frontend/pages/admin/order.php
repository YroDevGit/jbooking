<!DOCTYPE html>
<html lang="en">

<?= include_page("admin/head") ?>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?=include_page("admin/sidebar")?>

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