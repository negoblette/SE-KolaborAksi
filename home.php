<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['add_to_wishlist'])){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price, FILTER_SANITIZE_STRING);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);

   $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
   $check_wishlist_numbers->execute([$p_name, $user_id]);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_wishlist_numbers->rowCount() > 0){
      $message[] = 'already added to wishlist!';
   }elseif($check_cart_numbers->rowCount() > 0){
      $message[] = 'already added to cart!';
   }else{
      $insert_wishlist = $conn->prepare("INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
      $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
      $message[] = 'added to wishlist!';
   }

}

if(isset($_POST['add_to_cart'])){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price, FILTER_SANITIZE_STRING);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);
   $p_qty = $_POST['p_qty'];
   $p_qty = filter_var($p_qty, FILTER_SANITIZE_STRING);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_cart_numbers->rowCount() > 0){
      $message[] = 'already added to cart!';
   }else{

      $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist_numbers->execute([$p_name, $user_id]);

      if($check_wishlist_numbers->rowCount() > 0){
         $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE name = ? AND user_id = ?");
         $delete_wishlist->execute([$p_name, $user_id]);
      }

      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'added to cart!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home Page - Volunteer Opportunities</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Quick View Card Hover Effect */
      .box:hover {
         transform: scale(1.05);
         transition: all 0.3s ease;
         box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<!-- Home Section -->
<div class="home-bg">
   <section class="home">
      <div class="content">
         <span class="highlight">Make a Difference, Volunteer Today</span>
         <h3>Your Chance to Contribute and Grow</h3>
         <p>Explore a wide range of volunteering opportunities, pay to participate, and make a lasting impact in communities in need. Transform your passion into action!</p>
         <a href="about.php" class="btn">Learn More</a>
      </div>
   </section>
</div>

<!-- Volunteering Categories Section -->
<section class="home-category">
   <h1 class="title">Volunteer Categories</h1>

   <div class="box-container">
      <div class="box">
         <img src="images/home-edu.jpg" alt="education">
         <h3>Education</h3>
         <p>Improve education for underprivileged children and adults. Join paid volunteer opportunities and help shape a brighter future for them.</p>
         <a href="category.php?category=education" class="btn">Explore Education</a>
      </div>

      <div class="box">
         <img src="images/home-health.jpg" alt="health">
         <h3>Health</h3>
         <p>Support healthcare initiatives and promote health awareness in local communities. Join us and be a part of a meaningful cause.</p>
         <a href="category.php?category=health" class="btn">Explore Health</a>
      </div>

      <div class="box">
         <img src="images/home-social.jpg" alt="social">
         <h3>Social</h3>
         <p>Get involved in social projects, helping marginalized communities. Your contributions can make a real difference.</p>
         <a href="category.php?category=social" class="btn">Explore Social</a>
      </div>

      <div class="box">
         <img src="images/home-tech.jpg" alt="technology">
         <h3>Technology</h3>
         <p>Use your tech skills to support local initiatives that are improving lives. Volunteer for tech projects that matter.</p>
         <a href="category.php?category=technology" class="btn">Explore Technology</a>
      </div>
   </div>
</section>


<!-- Volunteering Opportunities Section -->
<section class="products">
   <h1 class="title">Find Volunteer Opportunities</h1>
   <div class="box-container">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){ 
      ?>
      <form action="" class="box" method="POST">
         <div class="price">Rp.<span><?= number_format($fetch_products['price'], 0, ',', '.'); ?></span>/-</div>
         <a href="view_page.php?pid=<?= $fetch_products['id']; ?>">
         <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="Opportunity">
         </a>
         <div class="name"><?= $fetch_products['name']; ?></div>
         <div class="category"><strong>Category:</strong> <?= $fetch_products['category']; ?></div>
         <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         <input type="hidden" name="p_name" value="<?= $fetch_products['name']; ?>">
         <input type="hidden" name="p_price" value="<?= $fetch_products['price']; ?>">
         <input type="hidden" name="p_image" value="<?= $fetch_products['image']; ?>">
         <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="btn">See More</a>
         <!-- (ignore)<input type="number" min="1" value="1" name="p_qty" class="qty"> -->
         <!-- (ignore)<input type="submit" value="Add to Wishlist" class="option-btn" name="add_to_wishlist"> -->
         <!-- (ignore)<input type="submit" value="Add to Cart" class="btn" name="add_to_cart"> -->
      </form>
      <?php
         }
      }else{
         echo '<p class="empty">No products added yet!</p>';
      }
      ?>
   </div>
</section>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
