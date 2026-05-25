<?php
include 'db_connect.php';

$sql = "SELECT s.name, s.course, a.date, a.time, a.status
        FROM attendance_log a
        JOIN students s ON a.student_id = s.student_id
        ORDER BY a.date DESC, a.time DESC";
$result = $conn->query($sql);
?>

<h2>Faculty Dashboard</h2>
<table border="1" cellpadding="5">
<tr>
<th>Name</th>
<th>Course</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>
<?php
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['course']}</td>
            <td>{$row['date']}</td>
            <td>{$row['time']}</td>
            <td>{$row['status']}</td>
          </tr>";
}
?>
</table>
