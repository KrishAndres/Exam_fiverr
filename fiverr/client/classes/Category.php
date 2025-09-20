<?php
class Category extends Database
{
    // Create a category
        public function createCategory($name)
    {
        // Check if category already exists
        $existing = $this->executeQuery(
            "SELECT * FROM categories WHERE name = ?",
            [$name]
        );

        if ($existing) {
            return false; // Already exists
        }

        $sql = "INSERT INTO categories (name) VALUES (?)";
        return $this->executeNonQuery($sql, [$name]);
    }


        // Create a subcategory
        public function createSubcategory($category_id, $name)
    {
        // Check if it already exists
        $existing = $this->executeQuery(
            "SELECT * FROM subcategories WHERE category_id = ? AND name = ?",
            [$category_id, $name]
        );
        if ($existing) {
            return false; // Already exists
        }

    $sql = "INSERT INTO subcategories (category_id, name) VALUES (?, ?)";
    return $this->executeNonQuery($sql, [$category_id, $name]);
}


    // Get all categories
    public function getCategories()
    {
        $sql = "SELECT * FROM categories ORDER BY name";
        return $this->executeQuery($sql);
    }

    // Get subcategories by category
    public function getSubcategoriesByCategory($category_id)
    {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY name";
        return $this->executeQuery($sql, [$category_id]);
    }

    // Delete a category
    public function deleteCategory($category_id)
    {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_id]);
    }

    // Delete a subcategory
    public function deleteSubcategory($subcategory_id)
    {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$subcategory_id]);
    }
}
?>
