<?php
require_once 'config.php';

// Get all active categories with course count
$categories_query = "SELECT c.*, COUNT(co.course_id) as course_count 
                     FROM categories c 
                     LEFT JOIN courses co ON c.category_id = co.category_id AND co.is_active = 1
                     WHERE c.is_active = 1 
                     GROUP BY c.category_id 
                     ORDER BY c.display_order ASC";
$categories_result = $conn->query($categories_query);

// Get featured courses
$featured_query = "SELECT c.*, cat.category_name, cat.category_slug,
                   (SELECT COUNT(*) FROM lessons WHERE course_id = c.course_id AND is_active = 1) as lesson_count
                   FROM courses c 
                   JOIN categories cat ON c.category_id = cat.category_id
                   WHERE c.is_active = 1 
                   ORDER BY c.created_at DESC 
                   LIMIT 6";
$featured_result = $conn->query($featured_query);
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - निःशुल्क ऑनलाइन शिक्षा</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="description" content="संस्कृत, वेब डेवलपमेंट, और प्रोग्रामिंग सीखें - पूरी तरह निःशुल्क">
	<style>
		/* Responsive for search widget */
		@media (max-width: 768px) {
			.quick-search-section form {
				flex-direction: column;
				border-radius: 12px !important;
			}
			
			.quick-search-section form button {
				border-radius: 8px !important;
			}
		}
	</style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>स्वागत है Sanskrit Jagat में</h1>
                <p class="hero-subtitle">संस्कृत, प्रोग्रामिंग और वेब डेवलपमेंट सीखें - पूरी तरह निःशुल्क</p>
                <div class="hero-buttons">
                    <?php if (is_logged_in()): ?>
                        <a href="my-courses.php" class="btn btn-primary">मेरे कोर्स</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary">अभी शुरू करें</a>
                        <a href="login.php" class="btn btn-secondary">लॉगिन करें</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>


	<!-- Quick Search Section - Add this in index.php after Hero Section -->

	<section class="quick-search-section" style="padding: 3rem 0; background: var(--bg-white);">
		<div class="container">
			<h2 style="text-align: center; font-size: 2rem; margin-bottom: 1rem; color: var(--text-dark);">
				🔍 क्या सीखना चाहते हैं?
			</h2>
			<p style="text-align: center; color: var(--text-light); margin-bottom: 2rem; font-size: 1.1rem;">
				कोर्स, पाठ, या किसी भी विषय को खोजें
			</p>
			
			<div style="max-width: 700px; margin: 0 auto;">
				<form method="GET" action="search.php" style="display: flex; gap: 0.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-radius: 50px; overflow: hidden;">
					<input type="search" 
						   name="q" 
						   placeholder="उदाहरण: संस्कृत, HTML, JavaScript, प्रोग्रामिंग..." 
						   style="flex: 1; padding: 1.2rem 2rem; border: none; font-size: 1.1rem; outline: none;"
						   required>
					<button type="submit" 
							style="padding: 1.2rem 3rem; background: var(--primary-color); color: white; border: none; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: background 0.3s ease;"
							onmouseover="this.style.background='var(--accent-color)'"
							onmouseout="this.style.background='var(--primary-color)'">
						खोजें
					</button>
				</form>
				
				<!-- Popular Search Tags -->
				<div style="margin-top: 1.5rem; text-align: center;">
					<span style="color: var(--text-light); font-size: 0.9rem; margin-right: 0.5rem;">लोकप्रिय:</span>
					<a href="search.php?q=संस्कृत" style="display: inline-block; padding: 0.4rem 1rem; margin: 0.3rem; background: var(--bg-light); border-radius: 20px; color: var(--text-dark); font-size: 0.9rem; transition: all 0.3s ease;"
					   onmouseover="this.style.background='var(--primary-color)'; this.style.color='white'"
					   onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--text-dark)'">
						संस्कृत
					</a>
					<a href="search.php?q=HTML" style="display: inline-block; padding: 0.4rem 1rem; margin: 0.3rem; background: var(--bg-light); border-radius: 20px; color: var(--text-dark); font-size: 0.9rem; transition: all 0.3s ease;"
					   onmouseover="this.style.background='var(--primary-color)'; this.style.color='white'"
					   onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--text-dark)'">
						HTML
					</a>
					<a href="search.php?q=प्रोग्रामिंग" style="display: inline-block; padding: 0.4rem 1rem; margin: 0.3rem; background: var(--bg-light); border-radius: 20px; color: var(--text-dark); font-size: 0.9rem; transition: all 0.3s ease;"
					   onmouseover="this.style.background='var(--primary-color)'; this.style.color='white'"
					   onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--text-dark)'">
						प्रोग्रामिंग
					</a>
					<a href="search.php?q=वेब+डेवलपमेंट" style="display: inline-block; padding: 0.4rem 1rem; margin: 0.3rem; background: var(--bg-light); border-radius: 20px; color: var(--text-dark); font-size: 0.9rem; transition: all 0.3s ease;"
					   onmouseover="this.style.background='var(--primary-color)'; this.style.color='white'"
					   onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--text-dark)'">
						वेब डेवलपमेंट
					</a>
				</div>
			</div>
			
			<!-- Search Features -->
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 3rem; max-width: 900px; margin-left: auto; margin-right: auto;">
				<div style="text-align: center; padding: 1.5rem; background: var(--bg-light); border-radius: 8px;">
					<div style="font-size: 2rem; margin-bottom: 0.5rem;">📚</div>
					<strong style="display: block; margin-bottom: 0.3rem;">सभी कोर्स</strong>
					<small style="color: var(--text-light);">हर विषय पर खोजें</small>
				</div>
				
				<div style="text-align: center; padding: 1.5rem; background: var(--bg-light); border-radius: 8px;">
					<div style="font-size: 2rem; margin-bottom: 0.5rem;">📖</div>
					<strong style="display: block; margin-bottom: 0.3rem;">सभी पाठ</strong>
					<small style="color: var(--text-light);">विस्तृत खोज</small>
				</div>
				
				<div style="text-align: center; padding: 1.5rem; background: var(--bg-light); border-radius: 8px;">
					<div style="font-size: 2rem; margin-bottom: 0.5rem;">⚡</div>
					<strong style="display: block; margin-bottom: 0.3rem;">तेज परिणाम</strong>
					<small style="color: var(--text-light);">तुरंत खोजें</small>
				</div>
				
				<div style="text-align: center; padding: 1.5rem; background: var(--bg-light); border-radius: 8px;">
					<div style="font-size: 2rem; margin-bottom: 0.5rem;">🎯</div>
					<strong style="display: block; margin-bottom: 0.3rem;">सटीक खोज</strong>
					<small style="color: var(--text-light);">बेहतर परिणाम</small>
				</div>
			</div>
		</div>
	</section>


    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">सभी श्रेणियां</h2>
            <div class="categories-grid">
                <?php while ($category = $categories_result->fetch_assoc()): ?>
                    <a href="category.php?slug=<?php echo $category['category_slug']; ?>" class="category-card">
                        <div class="category-icon"><?php echo $category['icon']; ?></div>
                        <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                        <span class="course-count"><?php echo $category['course_count']; ?> कोर्स</span>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Featured Courses Section -->
    <section class="courses-section">
        <div class="container">
            <h2 class="section-title">लोकप्रिय कोर्स</h2>
            <div class="courses-grid">
                <?php while ($course = $featured_result->fetch_assoc()): ?>
                    <div class="course-card">
                        <?php if ($course['thumbnail']): ?>
                            <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>" alt="<?php echo htmlspecialchars($course['course_title']); ?>">
                        <?php else: ?>
                            <div class="course-placeholder">📚</div>
                        <?php endif; ?>
                        <div class="course-content">
                            <span class="course-category"><?php echo htmlspecialchars($course['category_name']); ?></span>
                            <h3><?php echo htmlspecialchars($course['course_title']); ?></h3>
                            <p><?php echo htmlspecialchars($course['short_description']); ?></p>
                            <div class="course-meta">
                                <span class="difficulty <?php echo $course['difficulty_level']; ?>">
                                    <?php 
                                    $levels = ['beginner' => 'शुरुआती', 'intermediate' => 'मध्यम', 'advanced' => 'उन्नत'];
                                    echo $levels[$course['difficulty_level']];
                                    ?>
                                </span>
                                <span class="lesson-count"><?php echo $course['lesson_count']; ?> पाठ</span>
                            </div>
                            <a href="course.php?slug=<?php echo $course['course_slug']; ?>" class="btn btn-small">शुरू करें</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">हमारी विशेषताएं</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🆓</div>
                    <h3>पूरी तरह निःशुल्क</h3>
                    <p>सभी कोर्स और सामग्री बिल्कुल मुफ्त में उपलब्ध</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📖</div>
                    <h3>लिखित ट्यूटोरियल</h3>
                    <p>आसान हिन्दी में विस्तृत लिखित सामग्री</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>अपनी गति से सीखें</h3>
                    <p>कभी भी, कहीं भी अपनी सुविधा से अध्ययन करें</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>प्रगति ट्रैकिंग</h3>
                    <p>अपनी सीखने की प्रगति को ट्रैक करें</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>