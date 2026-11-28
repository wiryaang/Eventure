
<?php
class Recommendation {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getRecommendations($userId) {

        $sql = "
            SELECT
                e.*,
                c.category_name,
                u.full_name AS organizer_name,

                (
                    CASE WHEN EXISTS (
                        SELECT 1
                        FROM user_interests ui
                        WHERE ui.user_id = :user_id1
                        AND ui.category_id = e.category_id
                    ) THEN 3 ELSE 0 END

                    +

                    CASE WHEN EXISTS (
                        SELECT 1
                        FROM bookings b
                        JOIN tickets t ON b.ticket_id = t.ticket_id
                        JOIN events previous_event
                            ON t.event_id = previous_event.event_id
                        WHERE b.user_id = :user_id2
                        AND previous_event.category_id = e.category_id
                    ) THEN 2 ELSE 0 END

                    +

                    (
                        SELECT COUNT(*)
                        FROM bookings popular
                        JOIN tickets popular_ticket
                            ON popular.ticket_id = popular_ticket.ticket_id
                        WHERE popular_ticket.event_id = e.event_id
                    )
                ) AS recommendation_score

            FROM events e

            LEFT JOIN categories c
                ON e.category_id = c.category_id

            JOIN users u
                ON e.organizer_id = u.user_id

            WHERE e.event_date >= NOW()

            ORDER BY recommendation_score DESC, e.event_date ASC

            LIMIT 6
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id1' => $userId,
            ':user_id2' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
