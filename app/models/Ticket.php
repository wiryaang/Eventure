
<?php

class Ticket {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    // Get tickets belonging to an event
    public function getTicketsByEvent($eventId) {
        $sql = "SELECT * FROM tickets
                WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':event_id' => $eventId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create a new ticket type
    public function createTicket($eventId, $name, $price, $quantity) {
        $sql = "INSERT INTO tickets
                (event_id, ticket_name, price, quantity)
                VALUES
                (:event_id, :name, :price, :quantity)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':event_id' => $eventId,
            ':name' => $name,
            ':price' => $price,
            ':quantity' => $quantity
        ]);
    }
}
?>
