<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'faq_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get all categories
$categories_query = "SELECT * FROM faq_categories WHERE is_active = TRUE ORDER BY display_order";
$categories = mysqli_query($conn, $categories_query);

// Get featured FAQs
$featured_query = "SELECT f.*, c.category_name 
                   FROM faqs f 
                   LEFT JOIN faq_categories c ON f.category_id = c.id 
                   WHERE f.is_featured = TRUE AND f.is_active = TRUE 
                   ORDER BY f.views DESC LIMIT 5";
$featured = mysqli_query($conn, $featured_query);

// Get popular FAQs by views
$popular_query = "SELECT f.*, c.category_name 
                  FROM faqs f 
                  LEFT JOIN faq_categories c ON f.category_id = c.id 
                  WHERE f.is_active = TRUE 
                  ORDER BY f.views DESC LIMIT 5";
$popular = mysqli_query($conn, $popular_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Frequently Asked Questions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
        .logo i {
            margin-right: 10px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 30px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255,255,255,0.2);
        }
        .hero {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 60px 5%;
            text-align: center;
        }
        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 18px;
            max-width: 800px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }
        .search-box {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            background: white;
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .search-box input {
            flex: 1;
            padding: 18px 25px;
            border: none;
            font-size: 16px;
            outline: none;
        }
        .search-box button {
            padding: 0 30px;
            background: #ffd700;
            color: #333;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        .search-box button:hover {
            background: #ffed4a;
        }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }
        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }
        .section-title h2 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }
        .section-title p {
            color: #666;
        }
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        .category-card {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            display: block;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(102,126,234,0.2);
        }
        .category-card i {
            font-size: 40px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .category-card h3 {
            margin-bottom: 10px;
        }
        .category-card p {
            color: #666;
            font-size: 14px;
        }
        .faq-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        .featured-faqs {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .featured-faqs h3 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .faq-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .faq-item:last-child {
            border-bottom: none;
        }
        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }
        .faq-question h4 {
            font-size: 16px;
            color: #333;
        }
        .faq-question i {
            color: #667eea;
            transition: 0.3s;
        }
        .faq-answer {
            display: none;
            padding: 15px 0 5px;
            color: #666;
            line-height: 1.6;
        }
        .faq-item.active .faq-answer {
            display: block;
        }
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        .popular-sidebar {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .popular-sidebar h3 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .popular-list {
            list-style: none;
        }
        .popular-list li {
            margin-bottom: 15px;
        }
        .popular-list a {
            text-decoration: none;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }
        .popular-list a:hover {
            color: #667eea;
        }
        .popular-list i {
            color: #ffd700;
            font-size: 14px;
        }
        .ask-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            transition: 0.3s;
        }
        .ask-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 50px;
        }
        .footer a {
            color: #ffd700;
            text-decoration: none;
        }
        @media (max-width: 768px) {
            .faq-section {
                grid-template-columns: 1fr;
            }
            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">
            <i class="fas fa-question-circle"></i> FAQ System
        </div>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="category.php">Category</a>
            <a href="ask.php">Ask Question</a>
            <a href="search.php">Search</a>
        </div>
    </div>

    <!-- Hero Section with Search -->
    <div class="hero">
        <h1>How can we help you?</h1>
        <p>Find answers to frequently asked questions or ask your own question</p>
        <form action="search.php" method="GET" class="search-box">
            <input type="text" name="q" placeholder="Search for answers..." required>
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>

    <div class="container">
        <!-- Categories Section -->
        <div class="section-title">
            <h2>Browse by Category</h2>
            <p>Find answers quickly by selecting a category</p>
        </div>

        <div class="categories-grid">
            <?php while($cat = mysqli_fetch_assoc($categories)): ?>
            <a href="category.php?id=<?php echo $cat['id']; ?>" class="category-card">
                <i class="fas <?php echo $cat['icon']; ?>"></i>
                <h3><?php echo $cat['category_name']; ?></h3>
                <p><?php echo $cat['category_description']; ?></p>
            </a>
            <?php endwhile; ?>
        </div>

        <!-- FAQs Section -->
        <div class="faq-section">
            <!-- Featured FAQs -->
            <div class="featured-faqs">
                <h3><i class="fas fa-star" style="color: #ffd700;"></i> Featured FAQs</h3>
                
                <?php while($faq = mysqli_fetch_assoc($featured)): ?>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h4><?php echo $faq['question']; ?></h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <?php echo nl2br($faq['answer']); ?>
                        <div style="margin-top: 10px; font-size: 12px; color: #999;">
                            <i class="fas fa-eye"></i> <?php echo $faq['views']; ?> views |
                            <i class="fas fa-thumbs-up"></i> <?php echo $faq['helpful_count']; ?> found helpful
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <a href="ask.php" class="ask-btn"><i class="fas fa-pen"></i> Ask Your Question</a>
            </div>

            <!-- Popular FAQs -->
            <div class="popular-sidebar">
                <h3><i class="fas fa-fire" style="color: #ff6b6b;"></i> Popular Questions</h3>
                <ul class="popular-list">
                    <?php while($pop = mysqli_fetch_assoc($popular)): ?>
                    <li>
                        <a href="view.php?id=<?php echo $pop['id']; ?>">
                            <i class="fas fa-question-circle"></i>
                            <?php echo substr($pop['question'], 0, 60); ?>...
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
                
                <div style="margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h4 style="margin-bottom: 10px;">Can't find what you're looking for?</h4>
                    <p style="color: #666; margin-bottom: 15px;">Ask your own question and we'll help you out.</p>
                    <a href="ask.php" style="color: #667eea; text-decoration: none;">
                        Ask a Question <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© <?php echo date('Y'); ?> FAQ System. All rights reserved. | <a href="ask.php">Ask Question</a> | <a href="categories.php">Browse Categories</a></p>
    </div>

    <script>
        function toggleFAQ(element) {
            const faqItem = element.parentElement;
            faqItem.classList.toggle('active');
        }
    </script>
</body>
</html>