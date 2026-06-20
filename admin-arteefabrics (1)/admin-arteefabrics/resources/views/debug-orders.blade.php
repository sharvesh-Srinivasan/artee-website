<!DOCTYPE html>
<html>
<head>
    <title>Debug Orders DataTable</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h1>Debug Orders DataTable</h1>
        <div id="debug-info"></div>
        <table id="orders-table" class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>City</th>
                    <th>Products</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            console.log('Document ready');
            
            var table = $('#orders-table').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: 'http://localhost:8000/orders/data',
                    type: 'GET',
                    dataSrc: function(json) {
                        console.log('AJAX response:', json);
                        $('#debug-info').html('<pre>' + JSON.stringify(json, null, 2) + '</pre>');
                        return json.data;
                    }
                },
                columns: [
                    { data: 'id' },
                    { data: 'order_id' },
                    { data: 'customer_name' },
                    { data: 'city' },
                    { data: 'product_names' },
                    { data: 'total_amount_formatted' },
                    { data: 'status_badge' },
                    { data: 'created_at' }
                ],
                order: [[0, 'desc']]
            });
            
            console.log('DataTable initialized');
        });
    </script>
</body>
</html> 