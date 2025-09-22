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