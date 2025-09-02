<?php
include("../db/config.php");

$sql = "SELECT * FROM std_info";
$result = mysqli_query($myconnect, $sql);

echo '<table border="2px" width="100%">
    <tr>
        <th>Student ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th colspan="2">Action</th>
    </tr>';

while ($row = mysqli_fetch_array($result)) {
    $id = $row['std_id'];
    $name = $row['name'];
    $email = $row['email'];
    $password = $row['password'];

    echo '<tr>
        <td>' . $id . '</td>
        <td>' . $name . '</td>
        <td>' . $email . '</td>
        <td>' . $password . '</td>
        <td style="color:green;">Edit</td>
        <td style="color:red;">
            <a href="../model/delete.php?id=' . $id . '" onclick="return confirm(\'Are you sure you want to delete this student?\')">Delete</a>
        </td>
    </tr>';
}

echo '</table>';
?>
