<?php
session_start();
include('includes/dbconnection.php');

if (empty($_SESSION['teachermsaid'])) {
    exit('Unauthorized');
}

if (!isset($_GET['classid']) || $_GET['classid'] === '') {
    echo '<option value="">Thiếu thông tin lớp</option>';
    exit;
}

$teacherid = $_SESSION['teachermsaid'];
$classid   = $_GET['classid'];

// Kiểm tra giáo viên có quyền với lớp này không
$verify_sql = "SELECT ClassID FROM tblteacherclass WHERE ClassID = :classid AND TeacherID = :teacherid";
$verify_query = $dbh->prepare($verify_sql);
$verify_query->bindParam(':classid', $classid, PDO::PARAM_INT);
$verify_query->bindParam(':teacherid', $teacherid, PDO::PARAM_INT);
$verify_query->execute();

if ($verify_query->rowCount() > 0) {
    $sql = "SELECT ID, StudentName FROM tblstudent WHERE StudentClass = :classid ORDER BY StudentName";
    $query = $dbh->prepare($sql);
    // Vì StudentClass là VARCHAR, dùng PARAM_STR
    $query->bindParam(':classid', $classid, PDO::PARAM_STR);
    $query->execute();

    $results = $query->fetchAll(PDO::FETCH_OBJ);

    echo '<option value="">Chọn học sinh</option>';
    if ($query->rowCount() > 0) {
        foreach ($results as $row) {
            echo '<option value="' . $row->ID . '">' . htmlentities($row->StudentName) . '</option>';
        }
    } else {
        echo '<option value="">Không có học sinh trong lớp</option>';
    }
} else {
    echo '<option value="">Không có quyền truy cập</option>';
}
?>