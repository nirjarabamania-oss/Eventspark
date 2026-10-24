<?php

include("../admin_auth.php");
include("../../config/database.php");

$query = "SELECT
            r.registration_id,
            r.student_id,
            r.event_id,
            r.registration_date,
            r.status,

            s.full_name AS student_name,
            s.email AS student_email,
            s.phone AS student_phone,

            student_college.college_name AS student_college,

            e.event_title,

            event_college.college_name AS event_college

          FROM registrations r

          LEFT JOIN students s
            ON r.student_id = s.student_id

          LEFT JOIN colleges student_college
            ON s.college_id = student_college.college_id

          LEFT JOIN events e
            ON r.event_id = e.event_id

          LEFT JOIN colleges event_college
            ON e.college_id = event_college.college_id

          ORDER BY r.registration_id DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching registrations: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrations - EventSpark</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .registration-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .table th {
            white-space: nowrap;
        }
    </style>

</head>

<body>

<div class="container-fluid mt-4 px-4">

    <div class="page-header d-flex justify-content-between
                align-items-center flex-wrap gap-3">

        <div>
            <h2>Event Registrations</h2>
            <p class="text-muted mb-0">
                View all student registrations across EventSpark.
            </p>
        </div>

        <a href="../dashboard.php" class="btn btn-dark">
            Back to Dashboard
        </a>

    </div>

    <div class="registration-card">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <div class="table-responsive">

                <table class="table table-bordered table-striped
                              table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>Registration ID</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Student College</th>
                            <th>Event</th>
                            <th>Event College</th>
                            <th>Registration Date</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php while ($registration = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>
                                <?php
                                echo (int) $registration['registration_id'];
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    (string) ($registration['student_id'] ?? 'N/A')
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $registration['student_name'] ?? 'N/A'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $registration['student_email'] ?? 'N/A'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $registration['student_phone'] ?? 'N/A'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $registration['student_college'] ?? 'N/A'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $registration['event_title'] ?? 'N/A'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $registration['event_college'] ?? 'N/A'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                if (!empty($registration['registration_date'])) {
                                    echo htmlspecialchars(
                                        date(
                                            'd M Y, h:i A',
                                            strtotime($registration['registration_date'])
                                        )
                                    );
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                $status = $registration['status'] ?? 'Unknown';

                                if ($status === 'Registered') {
                                    echo '<span class="badge bg-success">Registered</span>';
                                } else {
                                    echo '<span class="badge bg-secondary">'
                                        . htmlspecialchars($status)
                                        . '</span>';
                                }
                                ?>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="alert alert-info mb-0">
                No registrations found. No rows were returned from the
                registrations table in the connected database.
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>

<?php
mysqli_free_result($result);
?>