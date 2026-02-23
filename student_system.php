<?php
// -------------------- ARRAYS --------------------
$records = [];


// -------------------- FUNCTION --------------------
function calculateGrade($marks) {
    if ($marks >= 80) {
        return "A";
    } elseif ($marks >= 70) {
        return "B";
    } elseif ($marks >= 60) {
        return "C";
    } elseif ($marks >= 50) {
        return "D";
    } else {
        return "F";
    }
}

// -------------------- HANDLE FORM --------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student = $_POST["student"];
    $course  = $_POST["course"];
    $marks   = $_POST["marks"];
    $grade   = calculateGrade($marks);

    $records[] = [
        "student" => $student,
        "course"  => $course,
        "marks"   => $marks,
        "grade"   => $grade
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Marks System</title>
   <style>
body{font-family:Arial;background:#f4f6f8;padding:20px}
h1,h2{text-align:center;color:#2c3e50}
form{background:#fff;padding:15px;border-radius:8px;max-width:400px;margin:10px auto}
input,button{width:100%;padding:8px;margin:6px 0}
button{background:#3498db;color:#fff;border:none;border-radius:5px}
button:hover{background:#2980b9}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ddd;padding:8px;text-align:center}
th{background:#3498db;color:#fff}
tr:nth-child(even){background:#f2f2f2}
</style>
</head>
<body>

<h1>Student Management System </h1>

<!-- RECORD MARKS FORM -->
<h2>Record Student Marks</h2>
<form method="POST">
    <label>Student Name:</label><br>
    <input type="text" name="student" required><br><br>

    <label>Math:</label><br>
    <input type="text" name="course" required><br><br>

     <label>PHP:</label><br>
    <input type="text" name="course" required><br><br>

     <label>English:</label><br>
    <input type="text" name="course" required><br><br>

    <label>Marks:</label><br>
    <input type="number" name="marks" min="0" max="100" required><br><br>

    <button type="submit">Save</button>
</form>

<!-- DISPLAY DATA -->
<h2>Student Marks and Grades</h2>
<table>
    <tr>
        <th>Student</th>
        <th>Course</th>
        <th>Marks</th>
        <th>Grade</th>
    </tr>

    <?php if (!empty($records)): ?>
        <?php foreach ($records as $row): ?>
            <tr>
                <td><?= $row["student"] ?></td>
                <td><?= $row["course"] ?></td>
                <td><?= $row["marks"] ?></td>
                <td><?= $row["grade"] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">No records yet</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>