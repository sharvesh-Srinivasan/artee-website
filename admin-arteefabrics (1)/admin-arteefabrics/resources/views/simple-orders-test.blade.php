<!DOCTYPE html>
<html>
<head>
    <title>Simple Orders Test</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>
<body>
    <h1>Simple Orders DataTable Test</h1>
    <div id="debug"></div>
    
    <table id="test-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
    </table>

    <script>
        $(document).ready(function() {
            console.log('Document ready');
            
            $('#test-table').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: 'http://localhost:8000/orders/data',
                    type: 'GET',
                    dataSrc: function(json) {
                        console.log('AJAX Response:', json);
                        $('#debug').html('<pre>' + JSON.stringify(json, null, 2) + '</pre>');
                        return json.data;
                    }
                },
                columns: [
                    { data: 'id' },
                    { data: 'order_id' },
                    { data: 'customer_name' },
                    { data: 'total_amount_formatted' },
                    { data: 'status_badge' }
                ]
            });
        });
    </script>
</body>
</html> 