<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Food Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Body and Container Styles */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        /* Navigation Menu Bar */
        .nav-menu {
            background-color: #1a237e;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .nav-menu .logo {
            font-weight: bold;
            font-size: 1.5em;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-size: 1.1em;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #d32f2f;
        }

        /* Main Content Header */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }

        .content-header h1 {
            color: #1a237e;
            margin: 0;
        }

        .add-food-btn {
            background-color: #d32f2f;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }

        .add-food-btn:hover {
            background-color: #c62828;
        }

        /* Food Card Display */
        .food-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .food-card {
            background-color: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            text-align: center;
            position: relative;
        }

        .food-card:hover {
            transform: translateY(-5px);
        }

        .food-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-details {
            padding: 15px;
        }

        .card-details h3 {
            margin: 0 0 5px;
            color: #1a237e;
        }

        .card-details p {
            margin: 0;
            font-size: 0.9em;
            color: #666;
            min-height: 40px;
            /* Ensures consistent card height */
        }

        .card-actions {
            margin-top: 10px;
        }

        .card-actions button {
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 0.9em;
            margin: 0 5px;
            transition: background-color 0.3s;
        }

        .card-actions .edit-btn {
            background-color: #1a237e;
            color: #fff;
        }

        .card-actions .edit-btn:hover {
            background-color: #151c6b;
        }

        .card-actions .delete-btn {
            background-color: #d32f2f;
            color: #fff;
        }

        .card-actions .delete-btn:hover {
            background-color: #c62828;
        }

        /* Modals for Adding and Editing Food */
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2em;
            font-weight: bold;
            color: #888;
            cursor: pointer;
        }

        .modal-content h2 {
            margin-top: 0;
            color: #1a237e;
            border-bottom: 2px solid #d32f2f;
            padding-bottom: 5px;
        }

        .modal-content form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .modal-content form input,
        .modal-content form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .modal-content form textarea {
            resize: vertical;
        }

        .modal-content .submit-btn {
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            background-color: #1a237e;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            cursor: pointer;
        }

        .modal-content .submit-btn:hover {
            background-color: #151c6b;
        }
    </style>
</head>

<body>

    <div class="nav-menu">
        <div class="logo">Admin Dashboard</div>
        <div class="nav-links">
            <a href="#">Dashboard</a>
            <a href="#">Orders</a>
            <a href="#">Customers</a>
            <a href="#">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="content-header">
            <h1>Food Management</h1>
            <button class="add-food-btn" id="addFoodBtn">Add New Food</button>
        </div>

        <div class="food-cards-container" id="foodCardsContainer">
        </div>
    </div>

    <div id="addFoodModal" class="modal">
        <div class="modal-content">
            <span class="close-btn add-close">&times;</span>
            <h2>Add New Food Item</h2>
            <form id="addFoodForm">
                <label for="foodName">Food Name</label>
                <input type="text" id="foodName" name="foodName">

                <label for="foodDescription">Description</label>
                <textarea id="foodDescription" name="foodDescription" rows="3"></textarea>

                <label for="foodImageFile">Upload Image</label>
                <input type="file" id="foodImageFile" name="foodImageFile" accept="image/*">

                <button type="submit" class="submit-btn">Add Food</button>
            </form>
        </div>
    </div>

    <div id="editFoodModal" class="modal">
        <div class="modal-content">
            <span class="close-btn edit-close">&times;</span>
            <h2>Edit Food Item</h2>
            <form id="editFoodForm">
                <input type="hidden" id="editFoodIndex">

                <label for="editFoodName">Food Name</label>
                <input type="text" id="editFoodName" name="editFoodName" required>

                <label for="editFoodDescription">Description</label>
                <textarea id="editFoodDescription" name="editFoodDescription" rows="3" required></textarea>

                <label for="editFoodImageFile">Change Image</label>
                <input type="file" id="editFoodImageFile" name="editFoodImageFile" accept="image/*">
                <div style="margin-top: 10px;"><img id="currentImagePreview" src="" style="max-width: 100%; height: auto; display: block; border-radius: 5px;"></div>

                <button type="submit" class="submit-btn">Save Changes</button>
            </form>
        </div>
    </div>

    <script src="<?= assets('code/loading.js') ?>"></script>
    <script src="<?= assets('code/secure.js') ?>"></script>
    <?= import_twal() ?>
    <?= import_tyrux() ?>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {

            async function getFoods() {
                return new Promise((resolve, reject) => {
                    tyrax.post({
                        url: "food/get",
                        response: (send) => {
                            if (send.code == 200) {
                                resolve(send.data);
                            } else {
                                reject([]);
                            }
                        }
                    })
                });
            }
            const foodCardsContainer = document.getElementById('foodCardsContainer');
            const addFoodBtn = document.getElementById('addFoodBtn');
            const addModal = document.getElementById('addFoodModal');
            const editModal = document.getElementById('editFoodModal');
            const addCloseBtn = document.querySelector('.add-close');
            const editCloseBtn = document.querySelector('.edit-close');
            const addFoodForm = document.getElementById('addFoodForm');
            const editFoodForm = document.getElementById('editFoodForm');

            // Sample initial food data
            let foodItems = await getFoods();
            //console.log(foodItems);
            let nextId = foodItems.length + 1;

            // Function to render all food cards
            function renderFoodCards() {
                foodCardsContainer.innerHTML = '';
                foodItems.forEach((item, index) => {
                    const card = document.createElement('div');
                    card.classList.add('food-card');
                    card.innerHTML = `
                        <img src="${item.img}" alt="${item.name}">
                        <div class="card-details">
                            <h3>${item.name}</h3>
                            <p>${item.description}</p>
                            <div class="card-actions">
                                <button class="edit-btn" data-index="${index}">Edit</button>
                                <button class="delete-btn" num="${SECURE.encrypt(item.id)}" data-index="${index}">Delete</button>
                            </div>
                        </div>
                    `;
                    foodCardsContainer.appendChild(card);
                });
            }

            // Open the add modal
            addFoodBtn.addEventListener('click', () => {
                addModal.style.display = 'flex';
            });

            // Close add modal
            addCloseBtn.addEventListener('click', () => {
                addModal.style.display = 'none';
                addFoodForm.reset();
            });

            // Close edit modal
            editCloseBtn.addEventListener('click', () => {
                editModal.style.display = 'none';
                editFoodForm.reset();
            });

            window.addEventListener('click', (event) => {
                if (event.target === addModal) {
                    addModal.style.display = 'none';
                    addFoodForm.reset();
                }
                if (event.target === editModal) {
                    editModal.style.display = 'none';
                    editFoodForm.reset();
                }
            });

            // Handle add form submission
            addFoodForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const formdata = new FormData(addFoodForm);
                tyrax.post({
                    url: "food/add",
                    request: formdata,
                    wait: LOADING.load(true),
                    done: LOADING.load(false),
                    response: (send) => {
                        if (send.code == 200) {
                            twal.ok({
                                title: "Success",
                                text: "Food added"
                            }).then(() => location.reload());
                        } else if (send.code == 10) {
                            twal.err({
                                title: "Error",
                                text: send.message
                            });
                        }
                    }
                })


            });

            // Handle card actions (Edit and Delete)
            foodCardsContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('delete-btn')) {
                    twal.ask({
                        text: "This action can be undone",
                    }).then((ask) => {
                        if (ask.confirm) {
                            let index = e.target.getAttribute("num");
                            index = SECURE.decrypt(index);
                            tyrax.post({
                                url: "food/delete",
                                request: {
                                    id: index
                                },
                                wait: LOADING.load(true),
                                ready: LOADING.load(false),
                                response: (send) => {
                                    if (send.code == 200) {
                                        twal.ok({
                                            title: "SUCCESS",
                                            text: "Food archived"
                                        }).then(() => location.reload());
                                    } else {
                                        twal.err({
                                            title: "Error",
                                            text: send.message
                                        });
                                    }
                                }
                            })
                            renderFoodCards();
                        }
                    });

                }

                if (e.target.classList.contains('edit-btn')) {
                    const index = e.target.dataset.index;
                    const foodToEdit = foodItems[index];

                    document.getElementById('editFoodIndex').value = index;
                    document.getElementById('editFoodName').value = foodToEdit.name;
                    document.getElementById('editFoodDescription').value = foodToEdit.description;
                    document.getElementById('currentImagePreview').src = foodToEdit.image;

                    editModal.style.display = 'flex';
                }
            });

            // Handle edit form submission
            editFoodForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const index = document.getElementById('editFoodIndex').value;
                const updatedFood = foodItems[index];

                updatedFood.name = document.getElementById('editFoodName').value;
                updatedFood.description = document.getElementById('editFoodDescription').value;

                const imageFileInput = document.getElementById('editFoodImageFile');
                if (imageFileInput.files.length > 0) {
                    updatedFood.image = URL.createObjectURL(imageFileInput.files[0]);
                }

                renderFoodCards();
                editModal.style.display = 'none';
                editFoodForm.reset();
            });

            // Initial render of the cards
            renderFoodCards();
        });
    </script>
</body>

</html>