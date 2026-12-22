<?php

// 1. Encapsulation: Patient Class
class Patient
{
    public $name;
    private $age;
    private $phone;
    protected $address;

    public function __construct($name, $age, $phone, $address)
    {
        $this->name = $name;
        $this->setAge($age);
        $this->phone = $phone;
        $this->address = $address;
    }

    public function setAge($age)
    {
        if ($age > 0 && $age <= 120) {
            $this->age = $age;
        } else {
            throw new Exception("Enter a valid age");
        }
    }

    public function getAge()
    {
        return $this->age;
    }

    public function getPhone()
    {
        return $this->phone;
    }

    public function getDetails()
    {
        return [
            "name" => $this->name,
            "age" => $this->age,
            "phone" => $this->phone,
            "address" => $this->address
        ];
    }
}

// 2. Factory Pattern: Doctor Creation
class Doctor
{
    public function __construct(public string $name) {}
}

class DoctorFactory
{
    public static function createDoctor($department)
    {
        switch ($department) {
            case "Cardiology":
                return new Doctor("Dr. Kumar");
            case "Dentist":
                return new Doctor("Dr. Priya");
            case "General":
                return new Doctor("Dr. Arun");
            default:
                throw new Exception("Doctor not available");
        }
    }
}

// 3. Strategy Pattern: Fee Calculation
interface FeeStrategy
{
    public function calculateFee();
}

class OnlineFee implements FeeStrategy
{
    public function calculateFee()
    {
        return 500;
    }
}

class OfflineFee implements FeeStrategy
{
    public function calculateFee()
    {
        return 300;
    }
}

class FeeCalculator
{
    private $strategy;

    public function __construct(FeeStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    public function getFee()
    {
        return $this->strategy->calculateFee();
    }
}

// 4. Facade Pattern + Dependency Injection: Booking Appointments
class AppointmentFacade
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function bookAppointment($patientId, $doctor, $date, $time)
    {
        $sql = "INSERT INTO appointments (patient_id, doctor, appointment_date, appointment_time) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $patientId,
            $doctor,
            $date,
            $time
        ]);
    }
}

// 5. Command Pattern: Cancelling Appointments
interface Command
{
    public function execute();
}

class CancelAppointmentCommand implements Command
{
    private $pdo;
    private $appointmentId;

    public function __construct(PDO $pdo, $appointmentId)
    {
        $this->pdo = $pdo;
        $this->appointmentId = $appointmentId;
    }

    public function execute()
    {
        $stmt = $this->pdo->prepare(
            "UPDATE appointments SET status = 'Cancelled' WHERE id = ?"
        );
        return $stmt->execute([$this->appointmentId]);
    }
}

// 6. Abstract Factory Pattern: Notifications
interface NotificationFactory
{
    public function createNotification();
}

class SMSNotification
{
    public function send($message)
    {
        echo "SMS: " . $message;
    }
}

class EmailNotification
{
    public function send($message)
    {
        echo "Email: " . $message;
    }
}

class SMSFactory implements NotificationFactory
{
    public function createNotification()
    {
        return new SMSNotification();
    }
}

class EmailFactory implements NotificationFactory
{
    public function createNotification()
    {
        return new EmailNotification();
    }
}

// 7. Adapter Pattern: Legacy Alert System
interface NotificationSender
{
    public function send($message);
}

class OldHospitalAlert
{
    public function sendAlert($text)
    {
        echo "Old alert system: " . $text;
    }
}

class NotificationAdapter implements NotificationSender
{
    private $oldAlert;

    public function __construct(OldHospitalAlert $oldAlert)
    {
        $this->oldAlert = $oldAlert;
    }

    public function send($message)
    {
        $this->oldAlert->sendAlert($message);
    }
}

// 8. Decorator Pattern: Extra Services
interface AppointmentService
{
    public function getDescription();
}

class BasicAppointment implements AppointmentService
{
    public function getDescription()
    {
        return "Doctor consultation";
    }
}

class ReminderDecorator implements AppointmentService
{
    private $appointment;

    public function __construct(AppointmentService $appointment)
    {
        $this->appointment = $appointment;
    }

    public function getDescription()
    {
        return $this->appointment->getDescription() . " + Appointment reminder";
    }
}