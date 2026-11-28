
<?php

class Event {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    // Retrieve all events, with optional search and category filters
    public function getAllEvents($search = '', $categoryId = '') {

        $sql = "SELECT events.*, categories.category_name,
                       users.full_name AS organizer_name
                FROM events
                LEFT JOIN categories
                    ON events.category_id = categories.category_id
                JOIN users
                    ON events.organizer_id = users.user_id
                WHERE 1=1";

        $params = [];

        if ($search !== '') {
            $sql .= " AND events.event_name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        if ($categoryId !== '') {
            $sql .= " AND events.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $sql .= " ORDER BY events.event_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retrieve one event
    public function getEventById($id) {
        $sql = "SELECT * FROM events WHERE event_id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create an event
    public function createEvent($organizer, $category, $name,
                                $description, $location, $date) {

        $sql = "INSERT INTO events
                (organizer_id, category_id, event_name,
                 description, location, event_date)
                VALUES
                (:organizer, :category, :name,
                 :description, :location, :date)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':organizer' => $organizer,
            ':category' => $category,
            ':name' => $name,
            ':description' => $description,
            ':location' => $location,
            ':date' => $date
        ]);
    }

    // Update an existing event
    public function updateEvent($id, $category, $name,
                                $description, $location, $date) {

        $sql = "UPDATE events
                SET category_id = :category,
                    event_name = :name,
                    description = :description,
                    location = :location,
                    event_date = :date
                WHERE event_id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':category' => $category,
            ':name' => $name,
            ':description' => $description,
            ':location' => $location,
            ':date' => $date
        ]);
    }

    // Delete an event
    public function deleteEvent($id) {
        $sql = "DELETE FROM events WHERE event_id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
