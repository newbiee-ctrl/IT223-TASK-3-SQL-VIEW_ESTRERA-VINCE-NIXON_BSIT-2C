<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hr";


$conn = new mysqli($servername, $username, $password, $dbname);


$sql = "SELECT * FROM hr_employee_summary";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>HR Employee Summary</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .pagination {
            margin-top: 15px;
        }

        .pagination a {
            text-decoration: none;
            padding: 8px 12px;
            border: 1px solid #4CAF50;
            color: #4CAF50;
            margin: 2px;
            display: inline-block;
            border-radius: 4px;
        }

        .pagination a:hover {
            background-color: #4CAF50;
            color: white;
        }
    </style>
    </style>
</head>

<body>

    <h2>HR Employee Summary</h2>

    <table>
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Job Title</th>
            <th>Employment Date</th>
            <th>Manager Name</th>
            <th>Department Name</th>
            <th>Location</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["Employee ID"] . "</td>";
                echo "<td>" . $row["Name"] . "</td>";
                echo "<td>" . $row["Job Title"] . "</td>";
                echo "<td>" . $row["Employment Date"] . "</td>";
                echo "<td>" . $row["Manager Name"] . "</td>";
                echo "<td>" . $row["Department Name"] . "</td>";
                echo "<td>" . $row["Location"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No records found</td></tr>";
        }

        $conn->close();
        ?>


    </table>

</body>

</html>