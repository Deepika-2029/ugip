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

$cat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get category details
$cat_query = "SELECT * FROM faq_categories WHERE id = $cat_id AND is_active = TRUE";
$cat_result = mysqli_query($conn, $cat_query);

if (mysqli_num_rows($cat_result) == 0) {
    header('Location: index.php');
    exit();
}

$category = mysqli_fetch_assoc($cat_result);

// Get FAQs for this category
$faqs_query = "SELECT * FROM faqs WHERE category_id = $cat_id AND is_active = TRUE ORDER BY display_order, views DESC";
$faqs = mysqli_query($conn, $faqs_query);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $category['category_name']; ?> - FAQs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial; background: #f8f9fa; padding: 30px; }
        .container { max-width: 900px; margin: 0 auto; background: white; border-radius: 15px; padding: 30px; }
        h1 { color: #667eea; margin-bottom: 20px; }
        .faq-item { border-bottom: 1px solid #eee; padding: 15px 0; }
        .faq-question { display: flex; justify-content: space-between; cursor: pointer; }
        .faq-answer { display: none; padding: 15px 0; color: #666; }
        .faq-item.active .faq-answer { display: block; }
        .back-link { margin-top: 20px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas <?php echo $category['icon']; ?>"></i> <?php echo $category['category_name']; ?></h1>
        <p><?php echo $category['category_description']; ?></p>
        
        <?php while($faq = mysqli_fetch_assoc($faqs)): ?>
        <div class="faq-item">
            <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                <strong><?php echo $faq['question']; ?></strong>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <?php echo nl2br($faq['answer']); ?>
            </div>
        </div>
        <?php endwhile; ?>
        
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>
</body>
</html>