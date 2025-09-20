<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Planner</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 30px;
        }

        .tabs {
            display: flex;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 15px 25px;
            font-size: 1.1em;
            font-weight: bold;
            color: #666;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.3s, border-bottom-color 0.3s;
        }

        .tab-btn.active {
            color: #d32f2f;
            border-bottom: 3px solid #d32f2f;
        }

        .tab-content {
            display: none;
            padding-top: 20px;
        }

        .tab-content.active {
            display: block;
        }

        /* Package Section */
        .package-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .package-card {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .package-card.selected {
            border-color: #1a237e;
            box-shadow: 0 0 10px rgba(26, 35, 126, 0.2);
            transform: translateY(-5px);
        }

        .package-card h3 {
            color: #1a237e;
            margin-top: 0;
            font-size: 1.5em;
        }

        .package-card p {
            font-size: 0.9em;
            color: #666;
        }

        .package-card .price {
            font-size: 1.8em;
            font-weight: bold;
            color: #d32f2f;
            margin-top: 10px;
        }

        .package-details {
            margin-top: 20px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }

        .food-list {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            justify-content: center;
        }

        .food-list li {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }

        .food-list img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* Theme Section */
        .theme-options {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .theme-card {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .theme-card.selected {
            border-color: #d32f2f;
            box-shadow: 0 0 10px rgba(211, 47, 47, 0.4);
            transform: translateY(-5px);
        }

        .color-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            justify-content: center;
        }

        .color-box {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid #ccc;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .color-box.selected {
            border-color: #d32f2f;
            box-shadow: 0 0 5px rgba(211, 47, 47, 0.4);
            transform: scale(1.1);
        }

        /* Checkout Section */
        .checkout-summary {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .checkout-summary h2 {
            border-bottom: 2px solid #d32f2f;
            padding-bottom: 10px;
            color: #1a237e;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .summary-item .label {
            font-weight: bold;
            color: #555;
        }

        .summary-item .value {
            color: #1a237e;
            text-align: right;
        }

        .total-price {
            font-size: 2em;
            font-weight: bold;
            color: #d32f2f;
            text-align: right;
            margin-top: 20px;
        }

        .checkout-btn {
            width: 100%;
            padding: 15px 30px;
            background-color: #1a237e;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .checkout-btn:hover {
            background-color: #151c6b;
        }

        .form-control {
            display: block;
            /* Makes input take full width by default */
            width: 20%;
            /* Full width of parent container */
            padding: 0.375rem 0.75rem;
            /* Padding inside input */
            font-size: 1rem;
            /* Text size */
            font-weight: 400;
            /* Normal font weight */
            line-height: 1.5;
            /* Line height */
            color: #212529;
            /* Text color */
            background-color: #fff;
            /* White background */
            background-clip: padding-box;
            /* Ensure background doesn’t overlap borders */
            border: 1px solid #ced4da;
            /* Default border */
            border-radius: 0.25rem;
            /* Rounded corners */
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="tabs">
            <button class="tab-btn active" data-tab="package">Select Package</button>
            <button class="tab-btn" data-tab="theme">Select Theme</button>
            <button class="tab-btn" data-tab="checkout">Checkout</button>
        </div>

        <div id="package" class="tab-content active">
            <h2>Select Your Party Package</h2>
            <div class="package-options" id="packageselect">

            </div>
            <div id="packageDetails" class="package-details" style="display:none;">
                <h3>Package Details</h3>
                <p><strong>Package:</strong> <span id="selectedPackageName"></span></p>
                <p><strong>Price:</strong> <span id="selectedPackagePrice"></span></p>
                <p><strong>Included Foods:</strong></p>
                <ul id="includedFoodList" class="food-list"></ul>
            </div>
        </div>

        <div id="theme" class="tab-content">
            <h2>Select Your Theme & Colors</h2>
            <h3>Pre-set Themes</h3>
            <div class="theme-options">
                <div class="theme-card" data-theme="Spiderman" data-colors="red,blue,white">
                    <h3>Spiderman</h3>
                    <div style="display: flex; justify-content: center; gap: 5px; margin-top: 10px;">
                        <div style="width: 20px; height: 20px; background-color: red; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: blue; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: white; border-radius: 50%;"></div>
                    </div>
                </div>
                <div class="theme-card" data-theme="Princess" data-colors="pink,gold,white">
                    <h3>Princess</h3>
                    <div style="display: flex; justify-content: center; gap: 5px; margin-top: 10px;">
                        <div style="width: 20px; height: 20px; background-color: pink; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: gold; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: white; border-radius: 50%;"></div>
                    </div>
                </div>
                <div class="theme-card" data-theme="Hulk" data-colors="green,gray,brown">
                    <h3>Hulk</h3>
                    <div style="display: flex; justify-content: center; gap: 5px; margin-top: 10px;">
                        <div style="width: 20px; height: 20px; background-color: green; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: gray; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: brown; border-radius: 50%;"></div>
                    </div>
                </div>
                <div class="theme-card" data-theme="Superman" data-colors="blue,red,white">
                    <h3>Superman</h3>
                    <div style="display: flex; justify-content: center; gap: 5px; margin-top: 10px;">
                        <div style="width: 20px; height: 20px; background-color: blue; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: red; border-radius: 50%;"></div>
                        <div style="width: 20px; height: 20px; background-color: white; border-radius: 50%;"></div>
                    </div>
                </div>
            </div>
            <br>
            <h3>Customize Your Own Colors</h3>
            <div>
                <input type="text" id="customcolorname" class="form-control" placeholder="Theme name">
            </div>
            <div class="color-selector">
                <div class="color-box" data-color="red" style="background-color: red;"></div>
                <div class="color-box" data-color="blue" style="background-color: blue;"></div>
                <div class="color-box" data-color="white" style="background-color: white;"></div>
                <div class="color-box" data-color="green" style="background-color: green;"></div>
                <div class="color-box" data-color="pink" style="background-color: pink;"></div>
                <div class="color-box" data-color="yellow" style="background-color: yellow;"></div>
                <div class="color-box" data-color="orange" style="background-color: orange;"></div>
                <div class="color-box" data-color="black" style="background-color: black;"></div>
            </div>
        </div>

        <div id="checkout" class="tab-content">
            <h2>Order Details</h2>
            <div class="checkout-summary">
                <div class="summary-item">
                    <span class="label">Package:</span>
                    <span id="checkoutPackage">Not Selected</span>
                </div>
                <div class="summary-item">
                    <span class="label">Package Price:</span>
                    <span id="checkoutPrice">Not Selected</span>
                </div>
                <div class="summary-item">
                    <span class="label">Theme:</span>
                    <span id="checkoutTheme">Not Selected</span>
                </div>
                <div class="summary-item">
                    <span class="label">Colors:</span>
                    <span id="checkoutColors">Not Selected</span>
                </div>
                <div class="summary-item">
                    <span class="label">Included Foods:</span>
                    <span id="checkoutFoods">Not Selected</span>
                </div>
                <div class="summary-item">
                    <span class="label">Downpayment:</span>
                    <span id="downp">Not Selected</span>
                </div>
                <div class="summary-item total-price">
                    <span>Total:</span>
                    <span id="checkoutTotal">$0.00</span>
                </div>
            </div>
            <button class="checkout-btn" id="checkoutbtn">Proceed to Payment</button>
        </div>
    </div>

    <script src="<?= assets('code/loading.js') ?>"></script>
    <script src="<?= assets('code/secure.js') ?>"></script>
    <?= import_twal() ?>
    <?= import_tyrux() ?>

    <script>
        addEventListener("DOMContentLoaded", async() => {

             async function checkFirst(){
                return new Promise((resolve, reject) => {
                    const id = SECURE.decrypt(localStorage.getItem('uu'));
                    tyrax.get({
                        url: "order/check",
                        request: {
                            id: id
                        },
                        response:(send)=>{
                            resolve(send);
                        },
                        error: (err)=>{
                            reject(err);
                        }
                    });
                })
            }

            $response = await checkFirst();
            if($response.code == 203 || $response.code == 204){
                localStorage.removeItem("uu");
                twal.err($response.message).then(()=>location.reload());
            }

            const id = SECURE.decrypt(localStorage.getItem('uu'));
            tyrax.get({
                url: "order/check",
                request: {
                    id: id
                },
                response: (send) => {
                    if (send.code == 200) {

                    } else {
                        location.href = "?page=user/dashboard"
                    }
                }
            });
            async function getFoods(package) {
                return new Promise((resolve, reject) => {
                    tyrax.get({
                        url: "food/getbypackage",
                        request: {
                            package: package
                        },
                        response: (send) => {
                            if (send.code == 200) {
                                resolve(send.data);
                            } else {
                                reject(send.message);
                            }
                        }
                    })
                });
            }

            tyrax.get({
                url: "package/get",
                wait: () => LOADING.load(true),
                done: () => LOADING.load(false),
                response: async (send) => {
                    if (send.code == 200) {
                        let pdata = {};
                        const data = send.data;
                        data.forEach(async (column) => {
                            const food = await getFoods(column.id);
                            pdata["t" + column.id] = {
                                name: column.name,
                                price: column.price,
                                foods: food,
                                downpayment: column.downpayment,
                                pid: column.id
                            };
                            DOM.add_html("#packageselect", `
                            <div class="package-card" i="${SECURE.encrypt(column.id)}" data-package="t${column.id}">
                                <h3>${column.name}</h3>
                                <p>${column.description}</p>
                                <p class="price">₱${column.price}</p>
                                <div><small>Downpayment: ₱${column.downpayment || 0}</small></div>
                            </div>
                            `);
                            loadCards();

                        });
                        packageData = pdata;
                    }
                }
            });


            let packageData = {

            };

            const tabs = document.querySelectorAll('.tab-btn');
            const contents = document.querySelectorAll('.tab-content');
            const packageCards = document.querySelectorAll('.package-card');
            const themeCards = document.querySelectorAll('.theme-card');
            const colorBoxes = document.querySelectorAll('.color-box');

            let selectedPackage = null;
            let selectedTheme = null;
            let selectedColors = [];

            let check = [];
            // Tab functionality with validation
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.tab;

                    // 🔒 Check requirements before moving tabs
                    if (target === "theme" && !selectedPackage) {
                        twal.warn({
                            text: "Please select a package first before moving to Theme."
                        });
                        return;
                    }


                    if (target === "checkout") {
                        if (!selectedPackage) {
                            twal.warn({
                                text: "Please select a package first."
                            });
                            return;
                        }

                        if (!selectedTheme) {
                            twal.warn({
                                text: "Please select a theme first."
                            });
                            return;
                        }

                        // ✅ If custom theme selected, validate input
                        if (selectedTheme === "custom") {

                            const customInput = document.getElementById("customcolorname"); // make sure you have this input field
                            const customValue = customInput?.value.trim();
                            checkoutTheme.innerHTML = customValue;

                            if (!customValue) {
                                twal.warn({
                                    text: "Please name your custom theme before proceeding."
                                });
                                return;
                            }

                            // save input value as the actual theme name
                            selectedTheme = "custom";
                        }
                    }

                    updateCheckout();
                    // ✅ Switch tab if requirements are met
                    tabs.forEach(t => t.classList.remove('active'));
                    contents.forEach(c => c.classList.remove('active'));
                    tab.classList.add('active');
                    document.getElementById(target).classList.add('active');
                });
            });


            // Package selection
            function loadCards() {
                document.querySelectorAll(".package-card").forEach(card => {
                    const packageCards = document.querySelectorAll(".package-card");
                    card.addEventListener('click', () => {
                        packageCards.forEach(c => c.classList.remove('selected'));
                        card.classList.add('selected');

                        const packageId = card.dataset.package;
                        check['package'] = SECURE.decrypt(card.getAttribute("i"));
                        selectedPackage = packageData[packageId];

                        updatePackageDisplay();
                        updateCheckout();
                    });
                });
            }

            function updatePackageDisplay() {
                if (selectedPackage) {
                    document.getElementById('packageDetails').style.display = 'block';
                    document.getElementById('selectedPackageName').textContent = selectedPackage.name;
                    document.getElementById('selectedPackagePrice').textContent = `₱${selectedPackage.price}`;
                    const foodList = document.getElementById('includedFoodList');
                    foodList.innerHTML = '';
                    selectedPackage.foods.forEach(food => {
                        const li = document.createElement('li');
                        li.innerHTML = `
                        <div>
                        <div><img src="${food.image}" alt="${food.name}" height="200" width="200"></div>
                        <span><h3>${food.name}</h3></span>
                        <div>
                        <p>${food.description}</p>
                        </div>
                        </div>
                    `;
                        foodList.appendChild(li);
                    });
                }
            }

            // Theme selection
            themeCards.forEach(card => {
                card.addEventListener('click', () => {
                    themeCards.forEach(c => c.classList.remove('selected'));
                    colorBoxes.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    selectedTheme = card.dataset.theme;
                    selectedColors = card.dataset.colors.split(',');
                    updateCheckout();
                });
            });

            // Custom color selection
            colorBoxes.forEach(box => {
                box.addEventListener('click', () => {
                    themeCards.forEach(c => c.classList.remove('selected'));
                    box.classList.toggle('selected');

                    selectedTheme = "custom"; // 🔥 mark as custom
                    selectedColors = Array.from(document.querySelectorAll('.color-box.selected'))
                        .map(el => el.dataset.color);

                    updateCheckout();
                });
            });

            // Update checkout section
            function updateCheckout() {
                const checkoutPackage = document.getElementById('checkoutPackage');
                const checkoutPrice = document.getElementById('checkoutPrice');
                const checkoutTheme = document.getElementById('checkoutTheme');
                const checkoutColors = document.getElementById('checkoutColors');
                const checkoutFoods = document.getElementById('checkoutFoods');
                const checkoutTotal = document.getElementById('checkoutTotal');

                let customValue = document.querySelector("#customcolorname").value;
                if (selectedTheme == "custom" && customValue) {
                    check["theme"] = customValue;
                    checkoutTheme.innerHTML = customValue;
                } else {
                    checkoutTheme.textContent = selectedTheme || "Not Selected";
                    check["theme"] = selectedTheme || "Not Selected";
                }

                checkoutTheme.textContent = check["theme"];


                if (selectedPackage) {
                    checkoutPackage.textContent = selectedPackage.name;
                    checkoutPrice.textContent = `₱${selectedPackage.price}`;
                    checkoutFoods.textContent = selectedPackage.foods.map(food => food.name).join(', ');
                    checkoutTotal.textContent = `₱${selectedPackage.price}`;
                    downp.innerHTML = `₱${selectedPackage.downpayment}`;
                    //console.log(selectedPackage);
                } else {
                    checkoutPackage.textContent = 'Not Selected';
                    checkoutPrice.textContent = 'Not Selected';
                    checkoutFoods.textContent = 'Not Selected';
                    checkoutTotal.textContent = '₱0.00';
                }



                if (selectedColors.length > 0) {
                    check['colors'] = selectedColors.join(', ');
                    checkoutColors.textContent = selectedColors.join(', ');
                } else {
                    check['colors'] = "any";
                    checkoutColors.textContent = 'Not Selected';
                }
            }

            checkoutbtn.addEventListener("click", () => {

                twal.ask({
                    text: "Are you sure to proceed checkout?",
                    effect: "flip"
                }).then((click) => {
                    if (click.confirm) {
                        const id = SECURE.decrypt(localStorage.getItem("uu"));
                        if (!id) {
                            location.href = "/";
                        }
                        check['id'] = id;

                        tyrax.post({
                            url: "checkout/pre",
                            request: {
                                package: check.package,
                                id: check.id,
                                theme: check.theme,
                                colors: check.colors
                            },
                            response: (send) => {
                                if (send.code == 404) {
                                    twal.err({
                                        text: send.message
                                    });
                                } else if (send.code == 200) {
                                    twal.ok({
                                        text: "Your order has been processed"
                                    }).then(() => location.href = "?page=user/dashboard");
                                }
                            }
                        })
                    }
                });
            })
        });
    </script>

</body>

</html>