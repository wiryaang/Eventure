
<?php
class Analytics {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getOverview($userId, $role) {
        $condition = "";
        $params = [];

        if ($role === 'organizer') {
            $condition = " WHERE organizer_id = :user_id";
            $params[':user_id'] = $userId;
        }

        // Total events
        $sql = "SELECT COUNT(*) FROM events" . $condition;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $totalEvents = $stmt->fetchColumn();

        // Upcoming events
        $sql = "SELECT COUNT(*) FROM events
                WHERE event_date > NOW()";

        if ($role === 'organizer') {
            $sql .= " AND organizer_id = :user_id";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $upcomingEvents = $stmt->fetchColumn();

        // Total bookings
        $sql = "SELECT COUNT(*)
                FROM bookings b
                JOIN tickets t ON b.ticket_id = t.ticket_id
                JOIN events e ON t.event_id = e.event_id
                WHERE b.booking_status != 'cancelled'";

        if ($role === 'organizer') {
            $sql .= " AND e.organizer_id = :user_id";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $totalBookings = $stmt->fetchColumn();

        // Total confirmed revenue
        $sql = "SELECT COALESCE(SUM(p.amount), 0)
                FROM payments p
                JOIN bookings b ON p.booking_id = b.booking_id
                JOIN tickets t ON b.ticket_id = t.ticket_id
                JOIN events e ON t.event_id = e.event_id
                WHERE p.payment_status = 'paid'";

        if ($role === 'organizer') {
            $sql .= " AND e.organizer_id = :user_id";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $totalRevenue = $stmt->fetchColumn();

        return [
            'total_events' => $totalEvents,
            'upcoming_events' => $upcomingEvents,
            'total_bookings' => $totalBookings,
            'total_revenue' => $totalRevenue
        ];
    }
}
?>
