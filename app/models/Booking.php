<?php

class Booking {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function createBooking($userId, $ticketId, $quantity) {
        try {
            $this->db->beginTransaction();

            // Lock the ticket row to prevent overselling
            $sql = "SELECT tickets.price, tickets.quantity,
               events.event_date
        FROM tickets
        JOIN events
            ON tickets.event_id = events.event_id
        WHERE tickets.ticket_id = :ticket_id
        FOR UPDATE";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':ticket_id' => $ticketId]);

            $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$ticket ||
    $quantity < 1 ||
    $ticket['quantity'] < $quantity ||
    strtotime($ticket['event_date']) <= time()) {

    $this->db->rollBack();
    return false;
}
            $totalPrice = $ticket['price'] * $quantity;

            // Create booking
            $sql = "INSERT INTO bookings
                    (user_id, ticket_id, quantity, total_price)
                    VALUES (:user_id, :ticket_id, :quantity, :total)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId,
                ':ticket_id' => $ticketId,
                ':quantity' => $quantity,
                ':total' => $totalPrice
            ]);

            // Reduce available ticket quantity
            $sql = "UPDATE tickets
                    SET quantity = quantity - :quantity
                    WHERE ticket_id = :ticket_id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':quantity' => $quantity,
                ':ticket_id' => $ticketId
            ]);

            $this->db->commit();

            return true;

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function getBookingsByUser($userId) {
        $sql = "SELECT bookings.*, tickets.ticket_name,
                       events.event_name
                FROM bookings
                JOIN tickets
                    ON bookings.ticket_id = tickets.ticket_id
                JOIN events
                    ON tickets.event_id = events.event_id
                WHERE bookings.user_id = :user_id
                ORDER BY bookings.booking_date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
