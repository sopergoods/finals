<?php

include_once 'dbh.php';

class Room extends Dbh {

    public $id;
    public $name;
    public $type;
    public $price_per_night;
    public $max_guests;
    public $description;

    public function add() {
        $conn = $this->connect();
        $stmt = $conn->prepare("
            INSERT INTO rooms (name, type, price_per_night, max_guests, description)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssdis",
            $this->name,
            $this->type,
            $this->price_per_night,
            $this->max_guests,
            $this->description
        );
        $result = $stmt->execute();

        $stmt->close();
        $conn->close();
        return $result;
    }

    public function update() {
        $conn = $this->connect();
        $stmt = $conn->prepare("
            UPDATE rooms
            SET name = ?, type = ?, price_per_night = ?, max_guests = ?, description = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "ssdisi",
            $this->name,
            $this->type,
            $this->price_per_night,
            $this->max_guests,
            $this->description,
            $this->id
        );
        $result = $stmt->execute();

        $stmt->close();
        $conn->close();
        return $result;
    }

    public function delete() {
        $conn = $this->connect();
        $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
        $stmt->bind_param("i", $this->id);
        $result = $stmt->execute();

        $stmt->close();
        $conn->close();
        return $result;
    }

    public function find($id) {
        $conn = $this->connect();
        $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();
        $conn->close();
        return $row;
    }

    public function all() {
        $conn = $this->connect();
        $result = $conn->query("SELECT * FROM rooms ORDER BY id ASC");
        $rooms = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $rooms[] = $row;
            }
        }

        $conn->close();
        return $rooms;
    }
}

?>
