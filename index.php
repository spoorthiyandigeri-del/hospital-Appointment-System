<?php
require_once "database.php";
require_once "classes.php";

date_default_timezone_set("Asia");
$pdo = Database::getInstance()->getConnection();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $patient = new Patient(trim($_POST["name"]), (int)$_POST["age"], trim($_POST["phone"]), trim($_POST["address"]));
        $details = $patient->getDetails();

        $date = $_POST["date"];
        $time = $_POST["time"];

        $selectedDate = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$selectedDate || $selectedDate < new DateTime("today")) {
            throw new Exception("Please select a valid future date.");
        }
        if (!DateTime::createFromFormat('!H:i', $time)) {
            throw new Exception("Please select a valid time.");
        }

        $doctor = DoctorFactory::createDoctor($_POST["department"]);
        $fee = (new FeeCalculator(new OnlineFee()))->getFee();

        $check = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor = ? AND appointment_date = ? AND appointment_time = ? AND status = 'Booked'");
        $check->execute([$doctor->name, $date, $time . ":00"]);
        if ($check->fetchColumn() > 0) {
            throw new Exception("This appointment slot is already booked.");
        }
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO patients (name, age, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$details["name"], $details["age"], $details["phone"], $details["address"]]);

        $booking = new AppointmentFacade($pdo);
        $booking->bookAppointment($pdo->lastInsertId(), $doctor->name, $date, $time . ":00");

        $pdo->commit();
        $message = "Appointment booked! Patient: {$details['name']} | Doctor: {$doctor->name} | Fee: Rs. $fee";

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $message = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hospital Appointment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Hospital Appointment Management System</h1>
<h2>Book Your Appointment</h2>

<?php if ($message !== ""): ?>
    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php endif; ?>

<form method="POST">
    <label>Patient Name:</label>
    <input type="text" name="name" required>
    <br><br>

    <label>Age:</label>
    <input type="number" name="age" min="1" max="120" required>
    <br><br>

    <label>Phone:</label>
    <input type="text" name="phone" required>
    <br><br>

    <label>Address:</label>
    <input type="text" name="address" required>
    <br><br>

    <label>Select Department:</label>
    <select name="department" required>
        <option value="General">General</option>
        <option value="Cardiology">Cardiology</option>
        <option value="Dentist">Dentist</option>
    </select>
    <br><br>

    <label>Appointment Date:</label>
    <input type="date" name="date" required>
    <br><br>

    <label>Appointment Time:</label>
    <input type="time" name="time" required>
    <br><br>

    <button type="submit">Book Appointment</button>
</form>

</body>
</html>
