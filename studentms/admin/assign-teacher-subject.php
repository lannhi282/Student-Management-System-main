<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Code for deletion
if (isset($_GET['delid'])) {
    $rid = intval($_GET['delid']);
    $sql = "DELETE FROM tblteachersubject WHERE ID=:rid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':rid', $rid, PDO::PARAM_STR);
    $query->execute();
    echo "<script>alert('Assignment removed successfully');</script>";
    echo "<script>window.location.href = 'assign-teacher-subject.php'</script>";
}

if (strlen($_SESSION['sturecmsaid']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {
        $teacherid = $_POST['teacherid'];
        $classid = $_POST['classid'];
        $subjectid = $_POST['subjectid'];

        // Check if assignment already exists
        $checksql = "SELECT ID FROM tblteachersubject WHERE TeacherID=:teacherid AND ClassID=:classid AND SubjectID=:subjectid";
        $checkquery = $dbh->prepare($checksql);
        $checkquery->bindParam(':teacherid', $teacherid, PDO::PARAM_STR);
        $checkquery->bindParam(':classid', $classid, PDO::PARAM_STR);
        $checkquery->bindParam(':subjectid', $subjectid, PDO::PARAM_STR);
        $checkquery->execute();

        if ($checkquery->rowCount() > 0) {
            echo '<script>alert("This teacher is already assigned to this subject for this class.")</script>';
        } else {
            $sql = "INSERT INTO tblteachersubject(TeacherID,ClassID,SubjectID) VALUES(:teacherid,:classid,:subjectid)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':teacherid', $teacherid, PDO::PARAM_STR);
            $query->bindParam(':classid', $classid, PDO::PARAM_STR);
            $query->bindParam(':subjectid', $subjectid, PDO::PARAM_STR);
            $query->execute();
            $LastInsertId = $dbh->lastInsertId();
            if ($LastInsertId > 0) {
                echo '<script>alert("Teacher has been assigned to subject successfully.")</script>';
                echo "<script>window.location.href ='assign-teacher-subject.php'</script>";
            } else {
                echo '<script>alert("Something went wrong. Please try again.")</script>';
            }
        }
    }
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>Student Management System|| Assign Teacher to Subject</title>
        <!-- plugins:css -->
        <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
        <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
        <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
        <!-- endinject -->
        <!-- Plugin css for this page -->
        <link rel="stylesheet" href="vendors/select2/select2.min.css">
        <link rel="stylesheet" href="vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <!-- endinject -->
        <!-- Layout styles -->
        <link rel="stylesheet" href="css/style.css" />
        <style>
            .teacher-group {
                border: 1px solid #e0e0e0;
                border-radius: 5px;
                margin-bottom: 10px;
                background: #f9f9f9;
            }

            .teacher-header {
                padding: 15px;
                background: #fff;
                border-bottom: 1px solid #e0e0e0;
                cursor: pointer;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .teacher-header:hover {
                background: #f5f5f5;
            }

            .teacher-subjects {
                padding: 15px;
                display: none;
            }

            .teacher-subjects.show {
                display: block;
            }

            .arrow {
                transition: transform 0.3s;
            }

            .arrow.rotated {
                transform: rotate(90deg);
            }

            .subject-item {
                padding: 8px 0;
                border-bottom: 1px solid #f0f0f0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .subject-item:last-child {
                border-bottom: none;
            }
        </style>
    </head>

    <body>
        <div class="container-scroller">
            <!-- partial:partials/_navbar.html -->
            <?php include_once('includes/header.php'); ?>
            <!-- partial -->
            <div class="container-fluid page-body-wrapper">
                <!-- partial:partials/_sidebar.html -->
                <?php include_once('includes/sidebar.php'); ?>
                <!-- partial -->
                <div class="main-panel">
                    <div class="content-wrapper">
                        <div class="page-header">
                            <h3 class="page-title">Assign Teacher to Subject</h3>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Assign Teacher to Subject</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="row">
                            <div class="col-6 grid-margin stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title" style="text-align: center;">Assign Subject to Teacher</h4>
                                        <form class="forms-sample" method="post">
                                            <div class="form-group">
                                                <label for="teacherid">Select Teacher</label>
                                                <select name="teacherid" class="form-control" required='true'>
                                                    <option value="">Select Teacher</option>
                                                    <?php
                                                    $sql2 = "SELECT * FROM tblteacher";
                                                    $query2 = $dbh->prepare($sql2);
                                                    $query2->execute();
                                                    $result2 = $query2->fetchAll(PDO::FETCH_OBJ);
                                                    foreach ($result2 as $row2) {
                                                    ?>
                                                        <option value="<?php echo htmlentities($row2->ID); ?>"><?php echo htmlentities($row2->TeacherName); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="classid">Select Class</label>
                                                <select name="classid" class="form-control" required='true'>
                                                    <option value="">Select Class</option>
                                                    <?php
                                                    $sql3 = "SELECT * FROM tblclass";
                                                    $query3 = $dbh->prepare($sql3);
                                                    $query3->execute();
                                                    $result3 = $query3->fetchAll(PDO::FETCH_OBJ);
                                                    foreach ($result3 as $row3) {
                                                    ?>
                                                        <option value="<?php echo htmlentities($row3->ID); ?>"><?php echo htmlentities($row3->ClassName); ?> - <?php echo htmlentities($row3->Section); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="subjectid">Select Subject</label>
                                                <select name="subjectid" class="form-control" required='true'>
                                                    <option value="">Select Subject</option>
                                                    <?php
                                                    $sql = "SELECT * FROM tblsubject";
                                                    $query = $dbh->prepare($sql);
                                                    $query->execute();
                                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                    if ($query->rowCount() > 0) {
                                                        foreach ($results as $row) {
                                                    ?>
                                                            <option value="<?php echo htmlentities($row->ID); ?>"><?php echo htmlentities($row->SubjectName); ?> (<?php echo htmlentities($row->SubjectCode); ?>)</option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary mr-2" name="submit">Assign</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 grid-margin stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex align-items-center mb-4">
                                            <h4 class="card-title mb-sm-0">Current Subject Assignments</h4>
                                        </div>
                                        <div class="border rounded p-3">
                                            <?php
                                            // Group assignments by teacher
                                            $sql = "SELECT ts.ID, t.TeacherName, s.SubjectName, s.SubjectCode, c.ClassName, c.Section, t.ID as TeacherID
                                                   FROM tblteachersubject ts
                                                   JOIN tblteacher t ON ts.TeacherID = t.ID
                                                   JOIN tblsubject s ON ts.SubjectID = s.ID
                                                   JOIN tblclass c ON ts.ClassID = c.ID
                                                   ORDER BY t.TeacherName, s.SubjectName";
                                            $query = $dbh->prepare($sql);
                                            $query->execute();
                                            $results = $query->fetchAll(PDO::FETCH_OBJ);

                                            $teacherGroups = array();
                                            foreach ($results as $row) {
                                                $teacherGroups[$row->TeacherID]['name'] = $row->TeacherName;
                                                $teacherGroups[$row->TeacherID]['subjects'][] = array(
                                                    'id' => $row->ID,
                                                    'name' => $row->SubjectName,
                                                    'code' => $row->SubjectCode,
                                                    'class' => $row->ClassName . ' - ' . $row->Section
                                                );
                                            }

                                            if (count($teacherGroups) > 0) {
                                                foreach ($teacherGroups as $teacherId => $teacher) {
                                                    $subjectCount = count($teacher['subjects']);
                                            ?>
                                                    <div class="teacher-group">
                                                        <div class="teacher-header" onclick="toggleTeacher(<?php echo $teacherId; ?>)">
                                                            <div>
                                                                <strong><?php echo htmlentities($teacher['name']); ?></strong>
                                                                <span class="text-muted">(<?php echo $subjectCount; ?> subject<?php echo $subjectCount > 1 ? 's' : ''; ?>)</span>
                                                            </div>
                                                            <span class="arrow" id="arrow-<?php echo $teacherId; ?>">▶</span>
                                                        </div>
                                                        <div class="teacher-subjects" id="subjects-<?php echo $teacherId; ?>">
                                                            <?php foreach ($teacher['subjects'] as $subject) { ?>
                                                                <div class="subject-item">
                                                                    <div>
                                                                        <strong><?php echo htmlentities($subject['name']); ?></strong>
                                                                        <span class="text-muted">(<?php echo htmlentities($subject['code']); ?>)</span>
                                                                        <br><small class="text-info">Class: <?php echo htmlentities($subject['class']); ?></small>
                                                                    </div>
                                                                    <a href="assign-teacher-subject.php?delid=<?php echo $subject['id']; ?>"
                                                                        onclick="return confirm('Do you really want to remove this assignment?');"
                                                                        class="btn btn-danger btn-sm">Remove</a>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                <?php
                                                }
                                            } else { ?>
                                                <div class="text-center text-muted">
                                                    <p>No subject assignments found</p>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- content-wrapper ends -->
                    <!-- partial:partials/_footer.html -->
                    <?php include_once('includes/footer.php'); ?>
                    <!-- partial -->
                </div>
                <!-- main-panel ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
        <!-- container-scroller -->

        <script>
            function toggleTeacher(teacherId) {
                const subjects = document.getElementById('subjects-' + teacherId);
                const arrow = document.getElementById('arrow-' + teacherId);

                if (subjects.classList.contains('show')) {
                    subjects.classList.remove('show');
                    arrow.classList.remove('rotated');
                } else {
                    subjects.classList.add('show');
                    arrow.classList.add('rotated');
                }
            }
        </script>

        <!-- plugins:js -->
        <script src="vendors/js/vendor.bundle.base.js"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="vendors/select2/select2.min.js"></script>
        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="js/off-canvas.js"></script>
        <script src="js/misc.js"></script>
        <!-- endinject -->
        <!-- Custom js for this page -->
        <script src="vendors/select2/select2.min.js"></script>
        <!-- End custom js for this page -->
    </body>

    </html><?php } ?>