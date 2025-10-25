<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 My Class Roster</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
    <style>
        body {
            padding: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2 class="my-4">👨‍🏫 Class Roster</h2>

        <div class="d-flex justify-content-between mb-3">
            <button id="showModalBtn" class="btn btn-primary">Add New Student</button>
        </div>

        <table id="example" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Nstp component</th>
                    <th>Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2023001</td>
                    <td>Alice Johnson</td>
                    <td>rotc</td>
                    <td>95</td>
                    <td>Present</td>
                </tr>
                <tr>
                    <td>2023002</td>
                    <td>Bob Williams</td>
                    <td>rotc</td>
                    <td>88</td>
                    <td>Absent</td>
                </tr>
                <tr>
                    <td>2023003</td>
                    <td>Charlie Brown</td>
                    <td>rotc</td>
                    <td>76</td>
                    <td>Present</td>
                </tr>
                <tr>
                    <td>2023004</td>
                    <td>Diana Prince</td>
                    <td>rotc</td>
                    <td>98</td>
                    <td>Present</td>
                </tr>
                <tr>
                    <td>2023005</td>
                    <td>Ethan Hunt</td>
                    <td>rotc</td>
                    <td>100</td>
                    <td>Present</td>
                </tr>
            </tbody>
        </table>

        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add a Student!</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Imagine this is a form where you'd enter a new student's details.</p>
                        <p>For now, it's just a placeholder to show how it works!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save Student</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
    
    <script>
        // This is where the magic happens with JavaScript! ✨
        $(document).ready(function() {
            // This initializes our table with cool features like searching and sorting.
            $('#example').DataTable({
                // This 'dom' part is for the export buttons.
                dom: 'Bfrtip',
                buttons: [
                    'excelHtml5'
                ]
            });

            // This tells the "Add New Student" button to open the modal when clicked.
            $('#showModalBtn').on('click', function() {
                $('#myModal').modal('show');
            });
        });
    </script>

</body>
</html>