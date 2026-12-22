<?php
require_once "database.php";
require_once "classes.php";

date_default_timezone_set("Asia/Kolkata");

$pdo = Database::getInstance()->getConnection();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        // Get form details
        $name       = trim($_POST["name"]);
        $age        = (int) $_POST["age"];
        $phone      = trim($_POST["phone"]);
        $address    = trim($_POST["address"]);
        $department = $_POST["department"];
        $date       = $_POST["date"];
        $time       = $_POST["time"];

        // Encapsulation: create Patient object
        $patient = new Patient($name, $age, $phone, $address);
        $details = $patient->getDetails();

        // Date and time validation
        $selectedDate = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$selectedDate || $selectedDate->format("Y-m-d") !== $date || $selectedDate < new DateTime("today")) {
            throw new Exception("Please select a valid future date.");
        }

        if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
            throw new Exception("Please select a valid time.");
        }

        $selectedTime = DateTime::createFromFormat('!H:i', $time);
        if (!$selectedTime) {
            throw new Exception("Invalid appointment time.");
        }

        // Factory Pattern: create doctor
        $doctor = DoctorFactory::createDoctor($department);

        // Strategy Pattern: calculate fee
        $feeCalculator = new FeeCalculator(new OnlineFee());
        $fee = $feeCalculator->getFee();

        // Check whether the slot is already booked
        $check = $pdo->prepare(
            "SELECT COUNT(*) FROM appointments 
             WHERE doctor = ? AND appointment_date = ? AND appointment_time = ? AND status = 'Booked'"
        );
        $check->execute([$doctor->name, $date, $time . ":00"]);

        if ($check->fetchColumn() > 0) {
            throw new Exception("This appointment slot is already booked.");
        }

        // Start database transaction
        $pdo->beginTransaction();

        // PDO: save patient details
        $stmt = $pdo->prepare(
            "INSERT INTO patients (name, age, phone, address) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $details["name"],
            $details["age"],
            $details["phone"],
            $details["address"]
        ]);

        $patientId = $pdo->lastInsertId();

        // Dependency Injection + Facade Pattern
        $booking = new AppointmentFacade($pdo);
        $booking->bookAppointment(
            $patientId,
            $doctor->name,
            $date,
            $time . ":00"
        );

        $pdo->commit();

        // Display statements
        $message = sprintf(
            "Appointment booked successfully! Patient: %s | Doctor: %s | Fee: Rs. %.2f",
            $name,
            $doctor->name,
            $fee
        );
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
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