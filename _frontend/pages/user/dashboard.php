<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spiderman Birthday Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebar h2 {
            color: #1a237e;
            /* Dark blue */
            margin-top: 0;
        }

        .balance-info {
            background-color: #e3f2fd;
            /* Light blue */
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .balance-info h3 {
            margin: 0 0 5px;
            font-size: 1.2em;
            color: #1a237e;
        }

        .balance-info p {
            margin: 0;
            font-size: 2em;
            font-weight: bold;
            color: #d32f2f;
            /* Red */
        }

        .account-actions a {
            display: block;
            margin-top: 10px;
            text-decoration: none;
            color: #1a237e;
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            padding: 40px;
        }

        .dashboard-header {
            background-color: #ffffff;
            padding: 20px 40px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-header h1 {
            margin: 0;
            color: #1a237e;
        }

        .event-theme {
            text-align: right;
        }

        .color-palette .color-swatch {
            display: inline-block;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            margin-left: 5px;
            border: 1px solid #ccc;
        }

        .color-swatch.red {
            background-color: #d32f2f;
        }

        .color-swatch.blue {
            background-color: #1a237e;
        }

        .color-swatch.white {
            background-color: #ffffff;
        }
        .color-swatch.brown {
            background-color: brown;
        }

        .color-swatch.gray {
            background-color: gray;
        }

        .color-swatch.green {
            background-color: green;
        }
        .color-swatch.black {
            background-color: black;
        }
        .color-swatch.yellow {
            background-color: yellow;
        }

        section {
            background-color: #ffffff;
            padding: 20px 40px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #1a237e;
            border-bottom: 2px solid #d32f2f;
            padding-bottom: 5px;
        }

        /* Food Grid */
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .food-item {
            background-color: #f9f9f9;
            border-radius: 8px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .food-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .food-item h3 {
            margin: 10px 0 5px;
            color: #333;
        }

        .food-item p {
            margin: 0 10px 10px;
            font-size: 0.9em;
            color: #666;
        }

        /* Pricing */
        .pricing-details p {
            display: flex;
            justify-content: space-between;
            font-size: 1.1em;
        }

        .pricing-details hr {
            border: 0;
            border-top: 1px solid #ccc;
            margin: 10px 0;
        }

        .total-price {
            font-size: 1.5em;
            font-weight: bold;
            color: #d32f2f;
        }

        .payment-status .status-pending {
            color: #ff9800;
            /* Orange */
            font-weight: bold;
        }

        .payment-status .status-paid {
            color: #0fb309ff;
            /* Orange */
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            text-align: center;
            text-decoration: none;
            vertical-align: middle;
            cursor: pointer;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            border-radius: 0.375rem;
            transition: color 0.15s ease-in-out,
                background-color 0.15s ease-in-out,
                border-color 0.15s ease-in-out,
                box-shadow 0.15s ease-in-out;
        }

        .btn-primary {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-primary:hover {
            color: #fff;
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .btn-primary:focus,
        .btn-primary.focus {
            color: #fff;
            background-color: #0b5ed7;
            border-color: #0a58ca;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.5);
        }

        .btn-primary:active,
        .btn-primary.active {
            color: #fff;
            background-color: #0a58ca;
            border-color: #0a53be;
        }

        .btn-primary:disabled,
        .btn-primary.disabled {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
            opacity: 0.65;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2>My Account</h2>
           
            <div class="account-actions">
                <a id="cancelorder">Cancel Order</a>
            </div>
            <div class="account-actions">
                <a id="changepass">Change Password</a>
            </div>
            <div class="account-actions">
                <a href="#" id="logout">Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <h1>Birthday Party</h1>
                <div class="event-theme">
                    <p>Theme: <span id="ttheme"></span></p>
                    <div class="color-palette" id="tcolors">

                    </div>
                </div>
            </header>

            <section class="order-summary">
                <h2>Your Order</h2>
                <div class="package-details">
                    <h3 id="tpackage">Web-Slinger's Ultimate Party Package</h3>
                    <ul>
                        <p id="tdesc">desc</p>
                    </ul>
                </div>
            </section>

            <section class="food-selection">
                <h2>Selected Feast</h2>
                <div class="food-grid" id="foodGrid">
                </div>
            </section>

            <section class="pricing">
                <h2>Order Summary</h2>
                <div class="pricing-details">
                    <p>Package Price: <span id="tprice"></span></p>
                    <p>Downpayment: <span id="tdp">$150.00</span></p>
                    <hr>
                    <p class="total-price"><span id="tprice1">To be paid (DP):</span> <span id="tdp1">$650.00</span></p>
                    <p class="payment-status">Payment Status: <span id="tstat"></span></p>
                    <p class="payment-status">. <span id=""><button class="btn btn-primary" id="tpaynow">Pay DP</button></span></p>
                    <p class="payment-status">. <span id=""><button class="btn btn-primary" display="none" id="tpayall">Paid All</button></span></p>
                </div>
            </section>
        </main>
    </div>

    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Payment Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="paymentForm">
                    <div class="modal-body">

                        <!-- Mobile Number -->
                        <div class="mb-3 d-flex">
                            <span class="input-group-text">+63</span>
                            <input type="text" class="form-control" id="mobileNumber" placeholder="9123456789" required>
                        </div>

                        <!-- Amount -->
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount to pay</label>
                            <input type="text" readonly class="form-control" id="amount" placeholder="Enter amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Fee</label>
                            <input type="text" readonly class="form-control" id="fee" value="₱2" placeholder="Enter amount" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="passmodal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="passwordModalLabel">Change password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="changepassword">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="amount" class="form-label">New Password</label>
                            <input type="text"  class="form-control" id="pass1" name="pass1" placeholder="">
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Re-Enter Password</label>
                            <input type="text"  class="form-control" id="pass2" name="pass2" placeholder="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">OTP form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="otpForm">
                    <div class="modal-body">
                        <div style="padding: 10px 0px;">
                            <div><span style="color:orange;" id="otpinfo"></span></div>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Sender name</label>
                            <input type="text" readonly class="form-control" id="receiver" placeholder="Reciever name">
                        </div>

                        <!-- Amount -->
                        <div class="mb-3">
                            <label for="amount" class="form-label">Enter OTP</label>
                            <input type="text" class="form-control" id="otp" placeholder="Enter otp" >
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>
<script src="<?= assets('code/secure.js') ?>"></script>
<script src="<?= assets("code/loading.js") ?>"></script>
<?= import_twal() ?>
<?= import_tyrux() ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        let dp = 0;
        let paymentbasket = [];
        let prbasket = [];
        const myModalEl = document.getElementById('paymentModal');
        const myModal = new bootstrap.Modal(myModalEl);

        const otpM = document.getElementById('otpModal');
        const otpModal = new bootstrap.Modal(otpM);

        const otpP = document.getElementById('passmodal');
        const passModal = new bootstrap.Modal(otpP);

        changepass.addEventListener("click", ()=>{
            passModal.show();
        });

        changepassword.addEventListener("submit", ()=>{
            event.preventDefault();
            $id = SECURE.decrypt(localStorage.getItem('uu'));
            const data = DOM.form_data("#changepassword");
            data['id'] = $id;
            tyrax.post({
                url: "password/change",
                request: data,
                response: (send)=>{
                    if(send.code == 200){
                        twal.ok("Password Changed").then(()=>location.reload());
                    }else{
                        twal.err(send.message);
                    }
                }
            })
        });


        const id = SECURE.decrypt(localStorage.getItem('uu'));
        tyrax.get({
            url: "order/check",
            request: {
                id: id
            },
            response: (send) => {
                if (send.code == 200) {
                    location.href = "?page=user/select"
                } else if (send.code == 404) {
                    twal.err({
                        text: send.message
                    });
                }else if(send.code == 203 || send.code == 204){
                    twal.err(send.message).then(()=>{
                        localStorage.removeItem("uu");
                        location.href = "/";
                    });
                }else if (send.code == 400) {
                    $theme = send.order.theme;
                    $order = send.order.id;
                    prbasket['ordernum'] = $order;
                    $colors = send.colors;
                    $packagename = send.package.name;
                    $packageid = send.package.id;
                    $packagedesc = send.package.description;
                    $packageprice = send.package.price;
                    $packagedp = send.package.downpayment;
                    prbasket['amount']  = $packageprice;
                    prbasket['dp'] = $packagedp;
                    prbasket['rem'] = parseFloat($packageprice) - parseFloat($packagedp);
                    dp = $packagedp;

                    ttheme.innerHTML = $theme;
                    tpackage.innerHTML = $packagename;
                    tdesc.innerHTML = $packagedesc;
                    tprice.innerHTML = "₱" + $packageprice;
                    tdp.innerHTML = "₱" + $packagedp;
                    tdp1.innerHTML = "₱" + $packagedp;

                    for (col in $colors) {
                        //console.log(col);
                        DOM.add_html("#tcolors", `<span class="color-swatch ${$colors[col]}"></span>`);
                    }
                    getFoods($packageid);
                    getStatus($packageid);

                }
            }

        });

        function getFoods(packageid) {
            tyrax.get({
                url: "food/getbypackage",
                request: {
                    package: packageid
                },
                wait: () => LOADING.load(true),
                done: () => LOADING.load(false),
                response: (send) => {
                    if (send.code == 400) {
                        twal.err({
                            text: send.message
                        });
                    } else if (send.code == 200) {
                        $foods = send.data;
                        const foodGrid = document.getElementById('foodGrid');

                        $foods.forEach(column => {
                            const foodItemDiv = document.createElement('div');
                            foodItemDiv.classList.add('food-item');

                            foodItemDiv.innerHTML = `
                                <img src="${column.image}" alt="${column.name}">
                                <h3>${column.name}</h3>
                                <p>${column.description}</p>
                            `;

                            foodGrid.appendChild(foodItemDiv);
                        });
                    }
                }
            })
        }

        function getStatus(package) {
            const customer = SECURE.decrypt(localStorage.getItem("uu"));
            tyrax.post({
                url: "order/status",
                request: {
                    customer: customer,
                    package: package
                },
                response: (send) => {
                    if (send.code != 200) {
                        twal.err({
                            text: send.message
                        });
                    } else {
                        $status = send.status;
                        if ($status != 1) {
                            twal.err({
                                text: "Your Order has been expired"
                            }); //balikan
                            return;
                        }

                        document.querySelector("#tpayall").style.display = 'none';
                        $order = send.order;
                        $paid = $order.paid;
                        if ($paid == 1) {
                            tstat.className = "payment-status status-paid";
                            tstat.innerHTML = "Paid DP";
                            DOM.set_html("#tprice1", "Remaining payment");
                            tdp1.innerHTML = "₱"+prbasket['rem']; 
                            document.querySelector("#tpaynow").remove();
                        }else if($paid ==2){
                            tstat.className = "payment-status status-paid";
                            tstat.innerHTML = "Paid";
                        } else {
                            tstat.className = "payment-status status-pending";
                            tstat.innerHTML = "Pending";
                            tdp1.innerHTML = "₱"+prbasket['dp']; 
                        }

                    }
                }
            })
        }

        tpaynow.addEventListener("click", function() {
            myModal.show();
            amount.value = "₱" + dp;
        });

        paymentForm.addEventListener("submit", function() {
            event.preventDefault();
            const mobile = mobileNumber.value;
            tyrax.post({
                url: "curl/checkpay",
                request: {
                    phone: mobile,
                    amount: dp,
                    fee: 2
                },
                wait: () => LOADING.load(true),
                done: () => LOADING.load(false),
                response: (send) => {
                    if (send.code == 404) {
                        twal.err({
                            text: send.message
                        });
                    } else if (send.code == 200) {
                        const data = send.data;
                        if (data.code != 200) {
                            twal.err({
                                text: data.message
                            });
                        } else {
                            paymentbasket = data;
                            receiver.value = data.name;
                            //console.log(paymentbasket);
                            otpinfo.innerHTML = `OTP was sent to your email ${data.email}`;
                            myModal.hide();
                            otpModal.show();
                        }
                    }
                }
            })
        });

        otpForm.addEventListener("submit", function(){
            event.preventDefault();
            let phone = paymentbasket.number;
            let amount = paymentbasket.amount;
            let otpCode = otp.value;
            let customer = SECURE.decrypt(localStorage.getItem("uu"));

            tyrax.post({
                url: "curl/postpay",
                request:{phone: phone, amount: amount, otp: otpCode, customer:customer, order: prbasket['ordernum']},
                wait: ()=> LOADING.load(true),
                done: ()=>LOADING.load(false),
                response: (send)=>{
                    if(send.code != 200){
                        twal.err({
                            text: twal.message
                        });
                    }else{
                        let data = send.data;
                        if(data.code != 200){
                            twal.err({
                                text: data.message
                            });
                        }else{
                            twal.ok({
                                text: "Payment Success"
                            }).then(()=>location.reload());
                        }
                    }
                }
            })
        });

        logout.addEventListener("click", function(){
            twal.ask({
                text: "Are you sure to logout?"
            }).then((click)=>{
                if(click.confirm){
                    localStorage.removeItem("uu");
                    location.href = "/";
                }
            })
        });

        cancelorder.addEventListener("click", function(){
            twal.ask("Are you sure to cancel your order?").then((click)=>{
                if(click.confirm){
                    tyrax.get({
                        url: "order/cancel",
                        request: {order: prbasket['ordernum']},
                        response: (send)=>{
                            if(send.code == 200){
                                twal.ok("Order cancelled").then(()=>location.reload());
                            }else{
                                twal.err(send.message);
                            }
                        }
                    })
                }
            });
        });

    });
</script>