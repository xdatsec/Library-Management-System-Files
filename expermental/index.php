<!DOCTYPE html>
<html>
<head>
    <title>Datatable AJAX Demo</title>
    <link rel="stylesheet" type="text/css" href="assets/css/jquery.dataTables.min.css">
    <script type="text/javascript" src="assets/js/jquery-1.12.4.js"></script>
    <script type="text/javascript" src="assets/js/jquery.dataTables.min.js"></script>
    <style type="text/css">
        .click{
            margin-bottom: 20px;
            color: green;
            padding: 10px;
            border-radius: 3;
            border-radius: 5px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <button class="click">Refresh Table</button>
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Office</th>
                <th>Extn.</th>
                <th>Start date</th>
                <th>Salary</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Office</th>
                <th>Extn.</th>
                <th>Start date</th>
                <th>Salary</th>
            </tr>
        </tfoot>
    </table>
<script type="text/javascript">
    $(document).ready(function() {
        var table = $('#example').DataTable( {
            "ajax": '/Ajax-Datatable-Demo/arrays.txt'
        } );

        $('.click').on('click',function(){
        table.ajax.reload();
        });
    } );


</script>
</body>
</html>
