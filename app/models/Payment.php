
<?php
class Payment {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function createPayment($bookingId, $amount, $paymentMethod) {
    try {
        $this->db->beginTransaction();

        // Lock the booking and verify that it is still pending
        $sql = "SELECT booking_status, total_price
                FROM bookings
                WHERE booking_id = :booking_id
                FOR UPDATE";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':booking_id' => $bookingId]);

        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking || $booking['booking_status'] !== 'pending') {
            $this->db->rollBack();
            return false;
        }

        // Check whether a payment already exists
        $sql = "SELECT payment_id
                FROM payments
                WHERE booking_id = :booking_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':booking_id' => $bookingId]);

        if ($stmt->fetch()) {
            $this->db->rollBack();
            return false;
        }

        // Use the actual booking amount from the database
        $amount = $booking['total_price'];

        // Record the payment
        $sql = "INSERT INTO payments
                (booking_id, amount, payment_method, payment_status)
                VALUES (:booking_id, :amount, :method, 'paid')";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':booking_id' => $bookingId,
            ':amount' => $amount,
            ':method' => $paymentMethod
        ]);

        // Confirm the booking
        $sql = "UPDATE bookings
                SET booking_status = 'confirmed'
                WHERE booking_id = :booking_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':booking_id' => $bookingId]);

        $this->db->commit();
        return true;

    } catch (Exception $e) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        throw $e;
    }
}
}
?>
