<?php
include_once "../../../conn.php";

// Get filter parameters
$filterType = isset($_POST['filter_type']) ? $_POST['filter_type'] : 'all';
$stockFilter = isset($_POST['stock_filter']) ? $_POST['stock_filter'] : 'all';
$search = isset($_POST['search']) ? $_POST['search'] : '';

// Build query with filters
$sql = "
    SELECT a.*, b.size, c.breed, c.weight_kg
    FROM tb_inventory as a 
    LEFT JOIN tb_egg_size as b ON b.egg_size_id = a.egg_size_id
    LEFT JOIN tb_chicken as c ON c.inventory_id = a.inventory_id
    WHERE 1=1
";

$params = [];

if ($filterType !== 'all') {
    $sql .= " AND a.item_type = ?";
    $params[] = $filterType;
}

// Stock filter
if ($stockFilter === 'low') {
    $sql .= " AND a.quantity_available BETWEEN 1 AND 10";
} elseif ($stockFilter === 'very_low') {
    $sql .= " AND a.quantity_available BETWEEN 1 AND 5";
}

// Search filter
if (!empty($search)) {
    $sql .= " AND (c.breed LIKE ? OR a.item_type LIKE ? OR b.size LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$sql .= " ORDER BY a.item_type, a.inventory_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->prepare("SELECT egg_size_id, size FROM tb_egg_size ORDER BY size");
$stmt2->execute();
$sizes = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Convert weight to integer for display
foreach ($inventory as &$item) {
    if ($item['weight_kg']) {
        $item['weight_kg'] = (int)$item['weight_kg'];
    }
}

echo json_encode([
    "inventory" => $inventory,
    "sizes" => $sizes
]);
?>