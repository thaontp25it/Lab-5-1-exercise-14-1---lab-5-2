<?php
class CategoryDB {
    public static function getCategories() {
        $db = Database::getDB();
        $query = 'SELECT * FROM categories
                  ORDER BY categoryID';
        $result = $db->query($query);
        $categories = array();
        foreach ($result as $row) {
            $category = new Category($row['categoryID'],
                                     $row['categoryName']);
            $categories[] = $category;
        }
        return $categories;
    }

    public static function getCategory($category_id) {
        $db = Database::getDB();
        $query = 'SELECT * FROM categories
                  WHERE categoryID = :category_id';
        $statement = $db->prepare($query);
        $statement->bindValue(':category_id', $category_id);
        $statement->execute();
        $row = $statement->fetch();
        $statement->closeCursor();
        
        // Kiểm tra nếu tìm thấy dữ liệu thì mới tạo đối tượng Category
        if ($row) {
            $category = new Category($row['categoryID'],
                                   $row['categoryName']);
            return $category;
        }
        
        // Trả về null nếu không tìm thấy danh mục phù hợp
        return null;
    }
}
?>