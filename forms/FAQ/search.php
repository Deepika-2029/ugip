<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'faq_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$search_term = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$results = [];

if ($search_term) {
    // Log search
    $ip = $_SERVER['REMOTE_ADDR'];
    mysqli_query($conn, "INSERT INTO faq_search_log (search_term, ip_address) VALUES ('$search_term', '$ip')");
    
    // Search FAQs
    $query = "SELECT f.*, c.category_name 
              FROM faqs f 
              LEFT JOIN faq_categories c ON f.category_id = c.id 
              WHERE f.is_active = TRUE 
              AND (f.question LIKE '%$search_term%' 
                   OR f.answer LIKE '%$search_term%' 
                   OR f.tags LIKE '%$search_term%') 
              ORDER BY f.views DESC";
    $results = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search FAQs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial; background: #f8f9fa; padding: 30px; }
        .container { max-width: 900px; margin: 0 auto; background: white; border-radius: 15px; padding: 30px; }
        .search-box { display: flex; margin-bottom: 30px; }
        .search-box input { flex: 1; padding: 15px; border: 2px solid #667eea; border-radius: 10px 0 0 10px; }
        .search-box button { padding: 15px 30px; background: #667eea; color: white; border: none; border-radius: 0 10px 10px 0; cursor: pointer; }
        .result-item { padding: 20px; border-bottom: 1px solid #eee; }
        .result-item h3 { color: #667eea; margin-bottom: 10px; }
        .result-item p { color: #666; }
        .category { font-size: 12px; color: #999; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Search FAQs</h1>
        
        <form method="GET" class="search-box">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="Enter your question...">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>
        
        <?php if ($search_term): ?>
            <h2>Search Results for "<?php echo htmlspecialchars($search_term); ?>"</h2>
            
            <?php if ($results && mysqli_num_rows($results) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($results)): ?>
                <div class="result-item">
                    <h3><?php echo $row['question']; ?></h3>
                    <p><?php echo substr($row['answer'], 0, 200); ?>...</p>
                    <div class="category">
                        <i class="fas fa-folder"></i> <?php echo $row['category_name']; ?> | 
                        <i class="fas fa-eye"></i> <?php echo $row['views']; ?> views
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No results found. Try different keywords or <a href="ask.php">ask your question</a>.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>