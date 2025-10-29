<?php
require_once '../../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>

   <!-- font link, -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="/assets/css/style.css">

</head>
<body>
   
<!-- header section starts  -->

<header class="header">

   <nav class="navbar nav-1">
      <section class="flex">
         <a href="index.php" class="logo"><i class="fas fa-house"></i>MyHome</a>
      </section>
   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div class="menu">
            <ul>
               </li>
               <li><a href="#">help<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="about.php">about us</a></i></li>
                     <li><a href="contact.php">contact us</a></i></li>
                  </ul>
               </li>
            </ul>
         </div>

         <ul>
            <li><a href="register.php"><i class="fas fa-user"></i> register</a></li>
                  <li><a href="login.php">login</a></li>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->
<!-- home section starts  -->

<div class="home">
   <section class="center">
      <form id="searchForm">
         <h3>Find your new Boarding House</h3>
         <div class="box">
            <p>enter location <span>*</span></p>
            <input type="text" name="location" required maxlength="50" placeholder="Enter street or city" class="input">
         </div>
         <div class="flex">
            <div class="box"> 
               <p>Room Type</p>
               <select name="room_type" class="input" required>
                  <option value="">Any Type</option>
                  <option value="Studio Type">Studio Type</option>
                  <option value="Bed Spacer">Bed Spacer</option>
               </select>
            </div>
            <div class="box">
               <p>Capacity</p>
               <select name="capacity" class="input" required>
                  <option value="">Any Capacity</option>
                  <option value="1">1 person</option>
                  <option value="2-4">2-4 person</option>
                  <option value="4-5">4-5 person</option>
               </select>
            </div>
            <div class="box">
               <p>Minimum budget</p>
               <select name="min_price" class="input" required>
                  <option value="0">Any</option>
                  <option value="1000">₱1000</option>
                  <option value="2000">₱2000</option>
                  <option value="3000">₱3000</option>
                  <option value="4000">₱4000</option>
                  <option value="5000">₱5000</option>
               </select>
            </div>   
            <div class="box">
               <p>Maximum budget</p>
               <select name="max_price" class="input" required>
                  <option value="100000">Any</option>
                  <option value="2000">₱2000</option>
                  <option value="3000">₱3000</option>
                  <option value="4000">₱4000</option>
                  <option value="5000">₱5000</option>
                  <option value="6000">₱6000</option>
               </select>
            </div>
         </div>
         <input type="submit" value="search boarding house" name="search" class="btn">
      </form>
   </section>
</div>

<script>
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Prepare search data
    const data = {
        location: formData.get('location'),
        room_type: formData.get('room_type'),
        capacity: formData.get('capacity'),
        min_price: parseInt(formData.get('min_price')),
        max_price: parseInt(formData.get('max_price'))
    };
    
    console.log('Sending search data:', data); // Debug log
    
    // Send to search API
    const apiUrl = window.location.origin + '/boarding house finder/design/temp_deploy/api/properties/search.php';
    console.log('Search API URL:', apiUrl); // Debug log
    
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Response status:', response.status); // Debug log
        return response.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Failed to parse JSON:', text); // Debug log
                throw new Error('Invalid JSON response');
            }
        });
    })
    .then(data => {
        console.log('Search response:', data); // Debug log
        if (data.message && data.message.includes('successfully')) {
            // Store results and redirect to search page
            localStorage.setItem('searchResults', JSON.stringify(data.properties));
            window.location.href = 'search.php';
        } else {
            throw new Error(data.message || 'Search failed');
        }
    })
    .catch(error => {
        console.error('Search error:', error);
        alert('Search failed: ' + error.message);
    });
});
</script>

<!-- home section ends -->
<!-- listings section starts  -->

<section class="listings">

   <h1 class="heading">searched results</h1>

   <div class="box-container">
   <?php
   // Get database connection
   require_once '../../config/database.php';
   $database = new Database();
   $db = $database->getConnection();

   // Fetch recent properties
   $query = "SELECT p.*, u.name as owner_name, 
            (SELECT COUNT(*) FROM property_images WHERE property_id = p.id) as image_count 
            FROM properties p 
            LEFT JOIN users u ON p.owner_id = u.id 
            WHERE p.status = 'Available' 
            ORDER BY p.created_at DESC 
            LIMIT 6";
            
   $stmt = $db->prepare($query);
   $stmt->execute();

   if($stmt->rowCount() > 0) {
       while($property = $stmt->fetch(PDO::FETCH_ASSOC)) {
           // Get the first image for the property
           $imageQuery = "SELECT image_path FROM property_images WHERE property_id = ? LIMIT 1";
           $imageStmt = $db->prepare($imageQuery);
           $imageStmt->execute([$property['id']]);
           $imagePath = $imageStmt->fetch(PDO::FETCH_COLUMN);
           
           if(!$imagePath) {
               $imagePath = '/assets/images/house-img-1.png'; // Default image
           }

           // Get owner's initial
           $initial = strtoupper(substr($property['owner_name'] ?? 'U', 0, 1));
           
           echo '<div class="box">
               <div class="admin">
                   <h3>'.$initial.'</h3>
                   <div>
                       <p>'.htmlspecialchars($property['owner_name']).'</p>
                       <span>'.date('Y-m-d', strtotime($property['created_at'])).'</span>
                   </div>
               </div>
               <div class="thumb">
                   <p class="total-images"><i class="far fa-image"></i><span>'.$property['image_count'].'</span></p>
                   <p class="type"><span>'.htmlspecialchars($property['room_type']).'</span><span>'.$property['status'].'</span></p>
                   <form action="" method="post" class="save">
                       <button type="submit" name="save" class="far fa-heart"></button>
                   </form>
                   <img src="'.htmlspecialchars($imagePath).'" alt="Property Image">
               </div>
               <h3 class="name">'.htmlspecialchars($property['title']).'</h3>
               <p class="location"><i class="fas fa-map-marker-alt"></i><span>'.htmlspecialchars($property['address']).', '.htmlspecialchars($property['city']).'</span></p>
               <div class="flex">
                   <p><i class="fas fa-person"></i><span>Capacity: '.$property['capacity'].'</span></p>
                   <p><i class="fas fa-peso-sign"></i><span>'.number_format($property['price']).'</span></p>
               </div>
               <a href="view_property.php?id='.$property['id'].'" class="btn">view property</a>
           </div>';
       }
   } else {
       echo '<p class="no-result">No properties found</p>';
   }
   ?>
   </div>

</section>
<!-- listings section ends -->
<!-- footer section starts  -->

<footer class="footer">

   <section class="flex">

      <div class="box">
         <a href="tel:1234567890"><i class="fas fa-phone"></i><span>09912412441</span></a>
          <a href="contact.php"><span>contact</span></a>
      </div>

      <div class="box">
          <a href="mailto:shaikhanas@gmail.com"><i class="fas fa-envelope"></i><span>GHboardinghouse@gmail.com</span></a>
         <a href="listings.php"><span>all listings</span></a>
      </div>

      <div class="box">
         <a href="#"><i class="fas fa-map-marker-alt"></i><span>Golden Harvest Subdivision, Carig Sur</span></a>
         <a href="about.php"><span>about</span></a>

      </div>
   </section>

   <div class="credit">Design and Developed by <span>CPE-3B</span></div>

</footer>

<!-- footer section ends -->
<!-- custom js file link  -->
<script src="/assets/js/script.js"></script>

</body>
</html>