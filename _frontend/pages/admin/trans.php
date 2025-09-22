<!DOCTYPE html>
<html lang="en">

<?= include_page("admin/head") ?>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?= include_page("admin/sidebar") ?>

            <!-- Main Content Area -->
            <main class="col-lg-10 p-0">
                <div class="dashboard-container">
                    <header class="dashboard-header">
                        <h1 class="display-5">Transaction History</h1>
                        <p class="lead text-muted">A comprehensive overview of recent transaction.</p>
                    </header>

                    <div>
                        <table id="trantable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Order ID</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <?= import_currency() ?>
    <?= import_tyrux() ?>
    <?= import_twal() ?>


</body>

</html>

<?= import_datatable() ?>
<?= import_tyrux() ?>
<?= import_twal() ?>
<?= import_currency() ?>
<?=import_paths()?>

<script>
    addEventListener("DOMContentLoaded", () => {

        $table = new DataTable("#trantable");

        tyrax.get({
            url: "transaction/get",
            response: (send) => {
                $data = send.data;
                $data.forEach(column => {
                    $table.row.add([
                        column.id,
                        column.order,
                        column.type,
                        CURRENCY.peso(column.amount),
                        column.date
                    ]).draw();
                });
            }
        })



    });
</script>