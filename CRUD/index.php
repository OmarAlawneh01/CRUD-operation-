<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css ">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
</head>

<body>
    <div class="container my-5">
        <h2>List of clients</h2>
        <button id="newclient" class="btn btn-primary">New Client</button>
        <div id="dialog" style="display:none;">
            <form action="" method="POST" id="dataFrm">
                <input type="hidden" name="action"  value =""> <!-- Create, Edit -->
                <input type="hidden" name="rowId" value ="">
                
                <div class="row mb-3">
                    <label for="name" class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="name" name="name" value="">
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="email" class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" id="email" name="email" value="">
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="phone" class="col-sm-2 col-form-label">Phone</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="phone" name="phone" value="">
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="address" class="col-sm-2 col-form-label">Address</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="address" name="address" value="">
                    </div>
                </div>
            </form>
        </div>
        <table id ="tabledata"class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Created-at</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody> <?php $hostname = "localhost";
                    $username = "root";
                    $password = "";
                    $database = "t_project";
                    $conn = new mysqli($hostname, $username, $password, $database);
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    $sql = "SELECT * FROM clients";
                    $result = $conn->query($sql);
                    if (!$result) {
                        echo "<tr><td colspan='7'>Query failed: " . $conn->error . "</td></tr>";
                    } else if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr> <td>" . htmlspecialchars($row['id']) . "</td> 
                            <td>" . htmlspecialchars($row['name']) . "</td> 
                            <td>" . htmlspecialchars($row['email']) . "</td> 
                            <td>" . htmlspecialchars($row['phone']) . "</td> 
                            <td>" . htmlspecialchars($row['address']) . "</td>
                             <td>" . htmlspecialchars($row['creat-at']) . "</td> 
                             <td> 
                               <button class='editBtn btn btn-sm btn-primary' data-id='".$row['id']."'>Edit</button>
                               <button class='deleteBtn btn btn-sm btn-danger' data-id='".$row['id']."'>Delete</button>
                              
                              </td>
                               </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No clients found.</td></tr>";
                    } ?> </tbody>
        </table>
    </div>
</body>

<script src="./assets/main.js"></script>

</html>

