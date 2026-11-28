
<?php
class UserInterest {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    // Retrieve all available event categories
    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retrieve categories selected by a customer
    public function getUserInterests($userId) {
        $sql = "SELECT category_id FROM user_interests
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Save the customer's selected interests
    public function saveInterests($userId, $categoryIds) {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                "DELETE FROM user_interests WHERE user_id = :user_id"
            );

            $stmt->execute([':user_id' => $userId]);

            $stmt = $this->db->prepare(
                "INSERT INTO user_interests (user_id, category_id)
                 VALUES (:user_id, :category_id)"
            );

            foreach ($categoryIds as $categoryId) {
                $stmt->execute([
                    ':user_id' => $userId,
                    ':category_id' => $categoryId
                ]);
            }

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
