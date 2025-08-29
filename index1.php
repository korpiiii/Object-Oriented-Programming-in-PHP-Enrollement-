<?php

class Student {
    private $name;
    private $courses;
    private $coursePrice;

    public function __construct($name) {
        $this->name = $name;
        $this->courses = [];
        $this->coursePrice = 1450;
    }

    public function enrollCourse($courseName) {
        if (!in_array($courseName, $this->courses)) {
            $this->courses[] = $courseName;
            echo "Enrolled in: $courseName\n";
        } else {
            echo "Already enrolled in: $courseName\n";
        }
    }

    public function dropCourse($courseName) {
        $index = array_search($courseName, $this->courses);
        if ($index !== false) {
            unset($this->courses[$index]);
            echo "Dropped: $courseName\n";
        } else {
            echo "Not enrolled in: $courseName\n";
        }
    }

    public function getTotalFee() {
        $total = count($this->courses) * $this->coursePrice;
        return $total;
    }

    public function displayEnrollmentDetails() {
        echo "\nEnrollment Details for: {$this->name}\n";
        echo "----------------------------------------\n";
        echo "Courses enrolled (" . count($this->courses) . "):\n";

        foreach ($this->courses as $course) {
            echo " - $course\n";
        }

        echo "Total fee: " . $this->getTotalFee() . " PHP\n";
        echo "----------------------------------------\n";
    }
}

// Simulation
$student = new Student("John Harvy R. Castillo");

// Enrolled courses
$student->enrollCourse("Mathematics");
$student->enrollCourse("Science");
$student->enrollCourse("Programming");
$student->enrollCourse("History");

// Try to enroll in the same course again
$student->enrollCourse("Mathematics");

// Drop a course
$student->dropCourse("History");

// Display final enrollment details
$student->displayEnrollmentDetails();

?>
