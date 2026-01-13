<?php



class GradeManager {

    public $grades = [];

    public $studentName;

    public $connection;

    

    public function __construct($name) {

        $this->studentName = $name;

        $this->connection = new PDO('mysql:host=localhost;dbname=school', 'root', '');

    }

    

    public function addGrade($subject, $grade) {

        // Store in array

        $this->grades[$subject] = $grade;

        

        // Also save to database

        $stmt = $this->connection->prepare("INSERT INTO grades (student, subject, grade) VALUES (?, ?, ?)");

        $stmt->execute([$this->studentName, $subject, $grade]);

        

        // Also send email if grade is low

        if ($grade < 10) {

            mail('teacher@school.com', 'Low grade alert', "Student {$this->studentName} got {$grade} in {$subject}");

        }

        

        // Also update statistics file

        $stats = file_get_contents('stats.json');

        $data = json_decode($stats, true);

        $data['total_grades'] = ($data['total_grades'] ?? 0) + 1;

        file_put_contents('stats.json', json_encode($data));

    }

    

    public function calculateAverage() {

        $sum = 0;

        foreach ($this->grades as $grade) {

            $sum += $grade;

        }

        return count($this->grades) > 0 ? $sum / count($this->grades) : 0;

    }

    

    public function exportToPDF() {

        // PDF generation logic here

        return "PDF report for {$this->studentName}";

    }

    

    public function sendReportToParents() {

        $average = $this->calculateAverage();

        $message = "Your child {$this->studentName} has average: {$average}";

        mail('parents@email.com', 'Grade Report', $message);

    }

    

    public function backupToCloud() {

        // Cloud backup logic

        echo "Backing up grades to cloud...";

    }

}



// Usage example

$manager = new GradeManager('John Doe');

$manager->addGrade('Math', 15);

$manager->addGrade('Physics', 8);  // This will trigger email

echo "Average: " . $manager->calculateAverage();