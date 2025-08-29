<?php
class Student {
    private $conn;
    private $table = "student";

    public $student_id;
    public $firstname;
    public $middlename;
    public $lastname;
    public $course;
    public $present;
    public $absent;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all students
    public function readAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Add new student
    public function create() {
        $query = "INSERT INTO " . $this->table . 
                 " (firstname, middlename, lastname, course, present, absent) 
                   VALUES (:firstname, :middlename, :lastname, :course, :present, :absent)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":firstname", $this->firstname);
        $stmt->bindParam(":middlename", $this->middlename);
        $stmt->bindParam(":lastname", $this->lastname);
        $stmt->bindParam(":course", $this->course);
        $stmt->bindParam(":present", $this->present);
        $stmt->bindParam(":absent", $this->absent);

        return $stmt->execute();
    }

    // Update student
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET firstname=:firstname, middlename=:middlename, lastname=:lastname,
                      course=:course, present=:present, absent=:absent
                  WHERE student_id=:student_id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":firstname", $this->firstname);
        $stmt->bindParam(":middlename", $this->middlename);
        $stmt->bindParam(":lastname", $this->lastname);
        $stmt->bindParam(":course", $this->course);
        $stmt->bindParam(":present", $this->present);
        $stmt->bindParam(":absent", $this->absent);
        $stmt->bindParam(":student_id", $this->student_id);

        return $stmt->execute();
    }

    // Delete student
    public function delete() {
        $query = "DELETE FROM students WHERE student_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->student_id);
        return $stmt->execute();
    }
}
?>
