
<?php
//مصطفى معاوية عبد السلام نصر 
$host = "localhost";
$dbname = "students";
$user = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}

$message = "";

/* حذف طالب */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE id=?"
    );

    $stmt->execute([$id]);

    header("Location:nn.php");
    exit();
}

/* إضافة طالب */

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = trim($_POST['student_name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['student_number']);
    $year = trim($_POST['year_of_study']);
    $batch = trim($_POST['batch_name']);

    if(
        empty($name) ||
        empty($email) ||
        empty($number) ||
        empty($year) ||
        empty($batch)
    )
    {
        $message = "جميع الحقول مطلوبة";
    }
    elseif(!

filter_var($email,FILTER_VALIDATE_EMAIL))
    {
        $message = "البريد الإلكتروني غير صحيح";
    }
    else
    {
        try {

            $stmt = $pdo->prepare(
                "INSERT INTO students
                (student_name,email,student_number,year_of_study,batch_name)
                VALUES(?,?,?,?,?)"
            );

            $stmt->execute([
                $name,
                $email,
                $number,

                $year,
                $batch
            ]);

            $message = "تم تسجيل الطالب بنجاح";

        } catch(PDOException $e) {

            $message = "الرقم الجامعي أو البريد موجود مسبقاً";

        }
    }
}

/* جلب الطلاب */
$stmt = $pdo->query(
    "SELECT * FROM students ORDER BY id DESC"
);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Student Registration System</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
direction:rtl;
}

.container{

width:90%;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.1);
}

h1{
text-align:center;
color:#333;
}

input{
width:100%;
padding:10px;
margin:8px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
background:#28a745;
color:white;
padding:10px;
border:none;
width:100%;
cursor:pointer;
border-radius:5px;
}

button:hover{
background:#218838;
}

.message{
text-align:center;
font-weight:bold;
margin:10px;
}

table{

width:100%;
margin-top:20px;
border-collapse:collapse;
}

table th,
table td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

th{
background:#007bff;
color:white;
}

.delete{
background:red;
color:white;
padding:5px 10px;

text-decoration:none;
border-radius:5px;
}

</style>

</head>
<body>

<div class="container">

<h1>نظام تسجيل الطلاب</h1>

<div class="message">
<?php echo $message; ?>
</div>

<form method="POST">

<input type="text"
name="student_name"

placeholder="اسم الطالب">

<input type="email"
name="email"
placeholder="البريد الإلكتروني">

<input type="text"
name="student_number"
placeholder="الرقم الجامعي">

<input type="number"
name="year_of_study"
placeholder="السنة الدراسية">

<input type="text"
name="batch_name"
placeholder="الدفعة">

<button type="submit">
تسجيل الطالب
</button>


</form>

<table>

<tr>
<th>ID</th>
<th>الاسم</th>
<th>البريد</th>
<th>الرقم الجامعي</th>
<th>السنة</th>
<th>الدفعة</th>
<th>حذف</th>
</tr>

<?php foreach($students as $student): ?>

<tr>

<td><?= $student['id']; ?></td>
<td><?= $student['student_name']; ?></td>

<td><?= $student['email']; ?></td>
<td><?= $student['student_number']; ?></td>
<td><?= $student['year_of_study']; ?></td>
<td><?= $student['batch_name']; ?></td>

<td>
<a class="delete"
href="?delete=<?= $student['id']; ?>">
Delete
</a>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>