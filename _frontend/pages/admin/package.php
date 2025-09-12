<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Party Packages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .add-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .package-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .package-card h3 {
            color: #34495e;
            margin: 10px 0;
        }

        .package-card p {
            color: #555;
            font-size: 14px;
            flex-grow: 1;
        }

        .package-card .price {
            font-size: 24px;
            color: #e74c3c;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .card-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .edit-btn,
        .delete-btn,
        .select-foods-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .edit-btn {
            background-color: #2ecc71;
            color: white;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }

        .select-foods-btn {
            background-color: #f39c12;
            color: white;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 10px;
            position: relative;
        }

        .close-btn {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Form input styling fix */
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* A dedicated style for the form's save button */
        .form-submit-btn {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        /* New styles for Package Details modal */
        .package-details-view h4 {
            margin: 5px 0;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .food-item-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }

        .food-item-card img {
            width: 80px;
            height: 80px;
            margin-bottom: 5px;
        }

        /* New styles for Food Selection modal */
        .food-list {
            list-style-type: none;
            padding: 0;
            max-height: 300px;
            overflow-y: auto;
        }

        .food-list li {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .food-list li:last-child {
            border-bottom: none;
        }

        .food-list img {
            width: 50px;
            height: 50px;
            margin-right: 15px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Manage Party Packages</h1>
        <button id="add-package-btn" class="add-btn">Add New Package</button>
        <div class="packages-grid" id="packages-grid">
        </div>
    </div>

    <div id="add-package-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" data-modal="add-package-modal">&times;</span>
            <h2>Add New Package</h2>
            <form id="add-package-form">
                <div class="form-group">
                    <label for="add-package-name">Package Name</label>
                    <input type="text" id="add-package-name">
                </div>
                <div class="form-group">
                    <label for="add-package-description">Description</label>
                    <textarea id="add-package-description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label for="add-package-price">Price</label>
                    <input type="number" id="add-package-price">
                </div>
                <button type="submit" class="form-submit-btn">Save Package</button>
            </form>
        </div>
    </div>

    <div id="edit-package-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" data-modal="edit-package-modal">&times;</span>
            <h2>Edit Package</h2>
            <form id="edit-package-form">
                <input type="hidden" id="edit-package-id">
                <div class="form-group">
                    <label for="edit-package-name">Package Name</label>
                    <input type="text" id="edit-package-name" required>
                </div>
                <div class="form-group">
                    <label for="edit-package-description">Description</label>
                    <textarea id="edit-package-description" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit-package-price">Price</label>
                    <input type="number" id="edit-package-price" required>
                </div>
                <button type="submit" class="form-submit-btn">Update Package</button>
            </form>
        </div>
    </div>


    <div id="details-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" data-modal="details-modal">&times;</span>
            <h2>Package Details</h2>
            <div id="package-details-view">
                <h4>Package: <span id="details-package-name"></span></h4>
                <h4>Price: <span id="details-package-price"></span></h4>
                <h4>Included Foods:</h4>
                <div class="food-grid" id="details-food-grid"></div>
            </div>
        </div>
    </div>

    <div id="food-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" data-modal="food-modal">&times;</span>
            <h2>Select Foods for <span id="food-selection-package-name"></span></h2>
            <ul class="food-list" id="food-list"></ul>
            <button id="save-foods-btn" class="form-submit-btn">Save Foods</button>
        </div>
    </div>

    <?= import_twal() ?>
    <?= import_tyrux() ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let availableFoods = [{
                    id: 101,
                    name: "Web-Slinging Sandwiches",
                    image: "https://via.placeholder.com/100x100?text=Web+Sandwiches"
                },
                {
                    id: 102,
                    name: "Goblin's Green Punch",
                    image: "https://via.placeholder.com/100x100?text=Green+Punch"
                },
                {
                    id: 103,
                    name: "Superhero Pizza Bites",
                    image: "https://via.placeholder.com/100x100?text=Pizza+Bites"
                },
                {
                    id: 104,
                    name: "Friendly Fries",
                    image: "https://via.placeholder.com/100x100?text=Friendly+Fries"
                },
                {
                    id: 105,
                    name: "City Hero Cupcakes",
                    image: "https://via.placeholder.com/100x100?text=Cupcakes"
                },
                {
                    id: 106,
                    name: "Daily Bugle Donuts",
                    image: "https://via.placeholder.com/100x100?text=Daily+Bugle+Donuts"
                }
            ];

            let packages = [
            ];

            const packagesGrid = document.getElementById('packages-grid');

            // Modal elements
            const addPackageModal = document.getElementById('add-package-modal');
            const editPackageModal = document.getElementById('edit-package-modal');
            const detailsModal = document.getElementById('details-modal');
            const foodModal = document.getElementById('food-modal');

            // Add Package Form elements
            const addPackageForm = document.getElementById('add-package-form');
            const addPackageNameInput = document.getElementById('add-package-name');
            const addPackageDescriptionInput = document.getElementById('add-package-description');
            const addPackagePriceInput = document.getElementById('add-package-price');

            // Edit Package Form elements
            const editPackageForm = document.getElementById('edit-package-form');
            const editPackageIdInput = document.getElementById('edit-package-id');
            const editPackageNameInput = document.getElementById('edit-package-name');
            const editPackageDescriptionInput = document.getElementById('edit-package-description');
            const editPackagePriceInput = document.getElementById('edit-package-price');

            // Details View elements
            const detailsPackageName = document.getElementById('details-package-name');
            const detailsPackagePrice = document.getElementById('details-package-price');
            const detailsFoodGrid = document.getElementById('details-food-grid');

            // Food Selection elements
            const foodSelectionPackageName = document.getElementById('food-selection-package-name');
            const foodList = document.getElementById('food-list');
            const saveFoodsBtn = document.getElementById('save-foods-btn');

            // Function to render all packages
            function renderPackages() {
                packagesGrid.innerHTML = '';
                tyrax.get({
                    url: "package/get",
                    response: (send) => {
                        if (send.code == 200) {
                            const data = send.data;
                            packages = data;
                            data.forEach(column => {
                                const packageCard = document.createElement('div');
                                packageCard.className = 'package-card';
                                packageCard.dataset.id = column.id;
                                packageCard.innerHTML = `
                                    <h3>${column.name}</h3>
                                    <p>${column.description}</p>
                                    <div class="price">₱${column.price}</div>
                                    <div class="card-actions">
                                        <button class="select-foods-btn" data-id="${column.id}">Select Foods</button>
                                        <button class="edit-btn" data-id="${column.id}">Edit</button>
                                        <button class="delete-btn" data-id="${column.id}">Delete</button>
                                    </div>
                                `;
                                packagesGrid.appendChild(packageCard);
                            });
                        }
                    }
                })
            }

            // Function to close any open modal
            function closeModal(modalElement) {
                modalElement.style.display = 'none';
            }

            // Function to handle opening the Add Modal
            function openAddModal() {
                addPackageForm.reset();
                addPackageModal.style.display = 'block';
            }

            // Function to handle opening the Edit Modal
            function openEditModal(pkg) {
                editPackageIdInput.value = pkg.id;
                editPackageNameInput.value = pkg.name;
                editPackageDescriptionInput.value = pkg.description;
                editPackagePriceInput.value = pkg.price;
                editPackageModal.style.display = 'block';
            }

            // Function to handle opening the Details Modal
            function openDetailsModal(pkg) {
                detailsPackageName.textContent = pkg.name;
                detailsPackagePrice.textContent = pkg.price;
                detailsFoodGrid.innerHTML = '';

                const includedFoods = pkg.foods.map(foodId => availableFoods.find(food => food.id === foodId));

                if (includedFoods.length > 0) {
                    includedFoods.forEach(food => {
                        const foodItemCard = document.createElement('div');
                        foodItemCard.className = 'food-item-card';
                        foodItemCard.innerHTML = `
                            <img src="${food.image}" alt="${food.name}">
                            <span>${food.name}</span>
                        `;
                        detailsFoodGrid.appendChild(foodItemCard);
                    });
                } else {
                    detailsFoodGrid.textContent = 'No food items included in this package.';
                }
                detailsModal.style.display = 'block';
            }

            async function getPackageFood(id, food) {
                return new Promise((resolve, reject) => {
                    tyrax.post({
                        url: "food/check",
                        request: {
                            id: id,
                            food: food
                        },
                        response: (send) => {
                            if (send.code == 200) {
                                resolve(true);
                            } else {
                                resolve(false);
                            }
                        },
                        error: (err) => {
                            reject(err);
                        }
                    })
                });
            }
            // Function to handle opening the Food Selection Modal
            function openFoodSelectionModal(pkg) {
                console.log(pkg);
                foodSelectionPackageName.textContent = pkg.name;
                foodList.innerHTML = '';

                tyrax.get({
                    url: "food/get",
                    response:  (send) => {
                        if (send.code == 200) {
                            const data = send.data;
                            data.forEach(async(column) => {
                                const li = document.createElement('li');
                                const isChecked = await getPackageFood(pkg.id, column.id);
                                li.innerHTML = `
                                    <input type="checkbox" id="food-${column.id}" value="${column.id}" ${isChecked ? 'checked' : ''}>
                                    <img src="${column.img}" alt="${column.name}">
                                    <label for="food-${column.id}">${column.name}</label>
                                `;
                                foodList.appendChild(li);
                            });
                        }
                    }
                });


                saveFoodsBtn.dataset.id = pkg.id;
                foodModal.style.display = 'block';
            }

            // Event listener for opening the Add Package modal
            document.getElementById('add-package-btn').addEventListener('click', () => {
                openAddModal();
            });

            // Event listeners for closing all modals
            document.querySelectorAll('.close-btn').forEach(btn => {
                btn.addEventListener('click', (event) => {
                    const modalId = event.target.dataset.modal;
                    closeModal(document.getElementById(modalId));
                });
            });

            // Close modal when clicking outside
            window.addEventListener('click', (event) => {
                if (event.target.classList.contains('modal')) {
                    event.target.style.display = 'none';
                }
            });

            // Event listeners for package card actions
            packagesGrid.addEventListener('click', (event) => {
                const target = event.target;
                const packageCard = target.closest('.package-card');

                if (!packageCard) return;

                const packageId = parseInt(packageCard.dataset.id);
                const pkg = packages.find(p => p.id === packageId);

                if (target.classList.contains('edit-btn')) {
                    openEditModal(pkg);
                } else if (target.classList.contains('delete-btn')) {
                    if (confirm('Are you sure you want to delete this package?')) {
                        packages = packages.filter(p => p.id !== packageId);
                        renderPackages();
                    }
                } else if (target.classList.contains('select-foods-btn')) {
                    openFoodSelectionModal(pkg);
                } else {
                    // This handles clicks on the card itself (not the buttons)
                    openDetailsModal(pkg);
                }
            });

            // Event listener for Add form submission
            addPackageForm.addEventListener('submit', (event) => {
                event.preventDefault();

                const newPackage = {
                    name: addPackageNameInput.value,
                    description: addPackageDescriptionInput.value,
                    price: parseInt(addPackagePriceInput.value),
                };

                tyrax.post({
                    url: "package/add",
                    data: newPackage,
                    response: (send) => {
                        if (send.code == 200) {
                            twal.ok({
                                text: "Package added"
                            }).then(() => location.reload());
                        } else {
                            twal.err({
                                text: send.message
                            });
                        }
                    }
                })


            });

            // Event listener for Edit form submission
            editPackageForm.addEventListener('submit', (event) => {
                event.preventDefault();

                const id = parseInt(editPackageIdInput.value);
                const name = editPackageNameInput.value;
                const description = editPackageDescriptionInput.value;
                const price = parseInt(editPackagePriceInput.value);

                tyrax.post({
                    url: `package/update?id=${id}`,
                    request: {
                        name: name,
                        description: description,
                        price: price
                    },
                    response: (send)=>{
                        if(send.code == 404){
                            twal.err({
                                text: send.message
                            });
                        }else if(send.code == 200){
                            twal.ok({
                                text: "Updated Successfully"
                            }).then(()=>location.reload());
                        }
                    }
                })

                //renderPackages();
                //closeModal(editPackageModal);
            });


            // Event listener to save selected foods
            saveFoodsBtn.addEventListener('click', () => {
                const packageId = parseInt(saveFoodsBtn.dataset.id);
                const pkg = packages.find(p => p.id === packageId);
                const checkedFoods = Array.from(foodList.querySelectorAll('input:checked')).map(input => parseInt(input.value));
                pkg.foods = checkedFoods;
                    const idd = checkedFoods;
                    tyrax.post({
                        url: "package/setfood",
                        data: {id: packageId, food: idd},
                        response: (send)=>{
                            if(send.code == 200){
                                twal.ok({text: send.message}).then(()=>location.reload());
                            }else{
                                twal.err({text: send.message});
                            }
                        }
                    })
                return;
                renderPackages();
                closeModal(foodModal);
            });

            // Initial render of packages
            renderPackages();
        });
    </script>
</body>

</html>