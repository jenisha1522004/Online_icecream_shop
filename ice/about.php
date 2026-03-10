<?php
session_start();
require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Sweet Scoops</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body, html { margin:0; padding:0; font-family: 'Poppins', sans-serif; background: #fff8f5; color:#2c3e50; }
.page-header { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%); color:white; text-align:center; padding:6rem 2rem; position:relative; overflow:hidden; }
.page-header h1 { font-size:3rem; margin-bottom:1rem; animation: fadeInDown 1s ease forwards; }
.page-header p { font-size:1.2rem; animation: fadeInUp 1s ease forwards; }

@keyframes fadeInDown { from {opacity:0; transform: translateY(-50px);} to {opacity:1; transform: translateY(0);} }
@keyframes fadeInUp { from {opacity:0; transform: translateY(50px);} to {opacity:1; transform: translateY(0);} }

.our-story { padding:4rem 2rem; background:#fff; }
.story-content { display:flex; flex-wrap:wrap; align-items:center; gap:2rem; max-width:1200px; margin:0 auto; }
.story-text { flex:1 1 500px; animation: slideInLeft 1s ease forwards; }
.story-image { flex:1 1 400px; animation: slideInRight 1s ease forwards; }
.story-image img { width:100%; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }

@keyframes slideInLeft { from {opacity:0; transform: translateX(-50px);} to {opacity:1; transform: translateX(0);} }
@keyframes slideInRight { from {opacity:0; transform: translateX(50px);} to {opacity:1; transform: translateX(0);} }

.our-values { padding:4rem 2rem; text-align:center; background:#fff3f0; }
.our-values h2 { font-size:2.5rem; margin-bottom:2rem; }
.values-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(250px,1fr)); gap:2rem; max-width:1100px; margin:0 auto; }
.value-item { background:white; padding:2rem; border-radius:20px; box-shadow:0 5px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
.value-item:hover { transform: translateY(-10px); }
.value-item i { font-size:2.5rem; color:#ff6b6b; margin-bottom:1rem; }

.our-team { padding:4rem 2rem; background:#fff; text-align:center; }
.our-team h2 { font-size:2.5rem; margin-bottom:3rem; }
.team-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(250px,1fr)); gap:2rem; max-width:1200px; margin:0 auto; }
.team-member { background:#fff3f0; padding:2rem; border-radius:20px; box-shadow:0 5px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
.team-member:hover { transform: translateY(-10px); }
.team-member img { width:150px; height:150px; object-fit:cover; border-radius:50%; margin-bottom:1rem; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
.team-member h3 { margin:0.5rem 0; font-size:1.2rem; }
.team-member p { font-size:0.95rem; color:#7f8c8d; }

@media(max-width:768px){
    .story-content { flex-direction:column; text-align:center; }
    .story-text, .story-image { flex:1 1 100%; }
}
</style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>About Sweet Scoops</h1>
        <p>Learn about our story, values, and commitment to quality</p>
    </div>
</section>

<!-- Our Story -->
<section class="our-story">
    <div class="container">
        <div class="story-content">
            <div class="story-text">
                <h2>Our Story</h2>
                <p>Sweet Scoops was founded in 1995 by the Johnson family with a simple mission: to create the creamiest, most delicious ice cream using only the finest ingredients. What started as a small neighborhood ice cream shop has grown into a beloved local institution.</p>
                <p>For over 25 years, we've been committed to crafting small batches of ice cream with attention to detail and a passion for flavor. We source locally whenever possible, supporting our community farmers and producers.</p>
            </div>
            <div class="story-image">
                <img src="https://www.keep-calm-and-eat-ice-cream.com/wp-content/uploads/2022/08/Ice-cream-sundae-hero-11.jpg" alt="Our Ice Cream Store">
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="our-values">
    <div class="container">
        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value-item">
                <i class="fas fa-heart"></i>
                <h3>Quality Ingredients</h3>
                <p>We use only the finest ingredients, sourced locally when possible, to ensure every scoop is perfect.</p>
            </div>
            <div class="value-item">
                <i class="fas fa-users"></i>
                <h3>Community Focus</h3>
                <p>We're proud to be part of this community and support local events, schools, and organizations.</p>
            </div>
            <div class="value-item">
                <i class="fas fa-leaf"></i>
                <h3>Sustainability</h3>
                <p>We're committed to environmentally friendly practices, from sourcing to packaging.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Team -->
<section class="our-team">
    <div class="container">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <img src="https://media.istockphoto.com/id/1371934584/photo/portrait-of-a-confident-mature-businesswoman-working-in-a-modern-office.jpg?s=612x612&w=0&k=20&c=NF_IO6IEXY3HifRIhRqP0KDFJFdlFwaMwo3zfOOvKnQ=" alt="Mary Johnson">
                <h3>Mary Johnson</h3>
                <p>Founder & Head Ice Cream Maker</p>
            </div>
            <div class="team-member">
                <img src="https://www.n2growth.com/wp-content/uploads/2019/08/happy-ceo-at-desk.jpg" alt="John Johnson">
                <h3>John Johnson</h3>
                <p>Co-Founder & Operations Manager</p>
            </div>
            <div class="team-member">
                <img src="https://img.freepik.com/free-photo/woman-with-crossed-arms_23-2147574177.jpg" alt="Sarah Wilson">
                <h3>Sarah Wilson</h3>
                <p>Head of Flavor Development</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>
