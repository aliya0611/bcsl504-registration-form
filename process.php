<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/**
 * Safely escape user input for HTML output.
 */
function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$fullName   = sanitize($_POST['full_name'] ?? '');
$usn        = sanitize($_POST['usn'] ?? '');
$email      = sanitize($_POST['email'] ?? '');
$phone      = sanitize($_POST['phone'] ?? '');
$dob        = sanitize($_POST['dob'] ?? '');
$department = sanitize($_POST['department'] ?? '');
$gender     = sanitize($_POST['gender'] ?? '');
$terms      = sanitize($_POST['terms'] ?? '');

$rawAddress = trim($_POST['address'] ?? '');
$address    = nl2br(htmlspecialchars($rawAddress, ENT_QUOTES, 'UTF-8'));

$rawInterests = $_POST['interests'] ?? [];
$interestsList = [];
if (is_array($rawInterests)) {
    foreach ($rawInterests as $item) {
        $cleanItem = sanitize((string) $item);
        if ($cleanItem !== '') {
            $interestsList[] = $cleanItem;
        }
    }
}
$interestsDisplay = !empty($interestsList) ? implode(', ', $interestsList) : 'None selected';

$formattedDob = $dob;
if ($dob !== '') {
    $dateObj = DateTime::createFromFormat('Y-m-d', $dob);
    if ($dateObj !== false) {
        $formattedDob = $dateObj->format('d M Y');
    }
}

$registrationId = 'REG-2026-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
$timestamp      = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmed — <?php echo $registrationId; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrapper">
        <section class="glass-card summary-card" aria-labelledby="confirm-title">
            <header class="card-header">
                <div class="status-pill">Registration Confirmed</div>
                <h1 id="confirm-title">Thank You, <?php echo $fullName !== '' ? $fullName : 'Participant'; ?>!</h1>
                <p class="subtitle">Your registration has been recorded. Keep your Registration ID for event check-in.</p>
            </header>

            <div class="meta-strip">
                <div class="meta-item">
                    <span class="meta-label">Registration ID</span>
                    <strong class="meta-value"><?php echo $registrationId; ?></strong>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Submitted On</span>
                    <strong class="meta-value"><?php echo $timestamp; ?></strong>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="summary-table">
                    <tbody>
                        <tr>
                            <th scope="row">Full Name</th>
                            <td><?php echo $fullName !== '' ? $fullName : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">USN / Student ID</th>
                            <td><?php echo $usn !== '' ? $usn : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Email Address</th>
                            <td><?php echo $email !== '' ? $email : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Phone Number</th>
                            <td><?php echo $phone !== '' ? $phone : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Date of Birth</th>
                            <td><?php echo $formattedDob !== '' ? $formattedDob : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Department / Track</th>
                            <td><?php echo $department !== '' ? $department : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Gender</th>
                            <td><?php echo $gender !== '' ? $gender : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Event Interests</th>
                            <td><?php echo $interestsDisplay; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Address / City</th>
                            <td><?php echo $address !== '' ? $address : '—'; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Terms &amp; Conditions</th>
                            <td><?php echo $terms !== '' ? $terms : 'Not Accepted'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="form-actions no-print">
                <a href="index.php" class="btn btn-secondary">Register Another</a>
                <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
            </div>
        </section>
    </main>
</body>
</html>
