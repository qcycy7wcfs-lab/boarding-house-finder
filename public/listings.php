<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>All Listings</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- header section starts  -->

<header class="header">

   <nav class="navbar nav-1">
      <section class="flex">
         <a href="home.html" class="logo"><i class="fas fa-house"></i>MyHome</a>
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
                     <li><a href="about.html">about us</a></i></li>
                     <li><a href="contact.html">contact us</a></i></li>
                  </ul>
               </li>
            </ul>
         </div>

         <ul>
    <li><a href="<?php echo isLandlord() ? 'landlord/profile.php' : 'boarder/profile.php'; ?>">
        <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
    </a></li>
    <li><a href="http://localhost/boarding%20house%20finder/design/auth/logout.php"><i class="fas fa-sign-out"></i> Logout</a></li>
</ul>
            </li>
         </ul>
      </section>
   </nav>

</header>
<!-- header section ends -->

<!-- listings section starts  -->

<section class="listings">

   <h1 class="heading">all listings</h1>

   <div class="box-container">
      <!-- Properties will be loaded dynamically -->
      <div class="loading">
         <i class="fas fa-spinner fa-spin"></i>
         <p>Loading properties...</p>
      </div>
   </div>

   <style>
   .listings .box-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
      gap: 2rem;
      justify-content: center;
      align-items: stretch;
      padding: 2rem;
   }

   .listings .box {
      background-color: var(--white);
      box-shadow: var(--box-shodow);
      border-radius: 1rem;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.3s ease;
   }

   .listings .box:hover {
      transform: translateY(-5px);
   }

   .listings .box .admin {
      display: flex;
      align-items: center;
      gap: 1.5rem;
      padding: 1.5rem;
      border-bottom: 1px solid var(--light-bg);
   }

   .listings .box .admin h3 {
      width: 4.5rem;
      height: 4.5rem;
      border-radius: 50%;
      background-color: #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
   }

   .listings .box .admin h3 img {
      width: 100%;
      height: 100%;
      object-fit: cover;
   }

   .listings .box .admin div p {
      font-size: 1.8rem;
      color: var(--black);
      font-weight: 500;
      margin-bottom: 0.3rem;
   }

   .listings .box .admin div span {
      font-size: 1.5rem;
      color: var(--light-color);
   }

   .listings .box .thumb {
      position: relative;
      height: 220px;
      overflow: hidden;
   }

   .listings .box .thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
   }

   .listings .box:hover .thumb img {
      transform: scale(1.1);
   }

   .listings .box .thumb .total-images,
   .listings .box .thumb .type {
      position: absolute;
      padding: 0.5rem 1rem;
      font-size: 1.4rem;
      border-radius: 0.5rem;
      background: rgba(0, 0, 0, 0.7);
      color: var(--white);
   }

   .listings .box .thumb .total-images {
      top: 1rem;
      left: 1rem;
   }

   .listings .box .thumb .type {
      bottom: 1rem;
      left: 1rem;
      display: flex;
      gap: 1rem;
   }

   .listings .box .thumb .type span:last-child {
      background: var(--main-color);
      padding: 0.2rem 1rem;
      border-radius: 0.3rem;
   }

   .listings .box .thumb .save {
      position: absolute;
      top: 1rem;
      right: 1rem;
   }

   .listings .box .thumb .save button {
      background: rgba(0, 0, 0, 0.7);
      color: var(--white);
      width: 4rem;
      height: 4rem;
      border-radius: 50%;
      cursor: pointer;
      transition: background 0.3s ease;
   }

   .listings .box .thumb .save button:hover {
      background: var(--main-color);
   }

   .listings .box .name {
      font-size: 2rem;
      color: var(--black);
      padding: 1.5rem;
      margin: 0;
   }

   .listings .box .location {
      padding: 0 1.5rem;
      font-size: 1.6rem;
      color: var(--light-color);
   }

   .listings .box .location i {
      color: var(--main-color);
      margin-right: 1rem;
   }

   .listings .box .flex {
      padding: 1.5rem;
      display: flex;
      gap: 1rem;
      align-items: center;
      margin: 0;
   }

   .listings .box .flex p {
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      background: var(--light-bg);
      font-size: 1.6rem;
      color: var(--black);
   }

   .listings .box .flex p i {
      margin-right: 0.7rem;
      color: var(--main-color);
   }

   .listings .box .btn {
      margin: 1.5rem;
      width: calc(100% - 3rem);
      text-transform: capitalize;
   }

   .loading {
      text-align: center;
      padding: 3rem;
   }

   .loading i {
      font-size: 3rem;
      color: var(--main-color);
      margin-bottom: 1rem;
   }

   .loading p {
      font-size: 1.8rem;
      color: var(--light-color);
   }

   .no-result {
      text-align: center;
      padding: 3rem;
   }

   .no-result p {
      font-size: 2rem;
      color: var(--light-color);
   }
   </style>
   </div>

</section>

<!-- listings section ends -->
<!-- footer section starts  -->

<footer class="footer">

   <section class="flex">

      <div class="box">
         <a href="tel:1234567890"><i class="fas fa-phone"></i><span>09912412441</span></a>
          <a href="contact.html"><span>contact</span></a>
      </div>

      <div class="box">
          <a href="mailto:GHboardinghouse@gmail.com"><i class="fas fa-envelope"></i><span> GHboardinghouse@gmail.com</span></a>
         <a href="listings.html"><span> all listings</span></a>
      </div>

      <div class="box">
         <a href="#"><i class="fas fa-map-marker-alt"></i><span> address</span></a>
         <a href="about.html"><span> about</span></a>

      </div>

   </section>

   <div class="credit">Design and Developed by <span>CPE-3B</span></div>

</footer>

<!-- footer section ends -->


<!-- custom js file link  -->
<script src="js/script.js"></script>
<script>
class PropertyListings {
    constructor() {
        // Get the base URL dynamically
        const baseUrl = window.location.protocol === 'file:' 
            ? 'http://localhost' 
            : '';
        this.apiUrl = `${baseUrl}/boarding house finder/design/api/properties/search.php`;
        console.log('API URL:', this.apiUrl); // Debug log
        this.containerElement = document.querySelector('.box-container');
        this.init();
    }

    init() {
        this.loadProperties();
    }

    async loadProperties() {
        try {
            console.log('Fetching properties from:', this.apiUrl); // Debug log
            
            // Show loading state
            this.containerElement.innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Loading properties...</p>
                </div>
            `;
            
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})  // Empty search to get all properties
            });

            const data = await response.json();

            if (response.ok) {
                this.displayProperties(data.properties);
            } else {
                this.showError('Failed to load properties');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Failed to load properties');
        }
    }

    displayProperties(properties) {
        if (!properties || properties.length === 0) {
            this.containerElement.innerHTML = `
                <div class="no-result">
                    <p>No properties found</p>
                </div>
            `;
            return;
        }

        this.containerElement.innerHTML = properties.map(property => this.createPropertyCard(property)).join('');
    }

    formatImagePath(imagePath) {
        if (!imagePath) return 'images/properties/default-property.jpg';
        if (imagePath.startsWith('http') || imagePath.startsWith('/')) return imagePath;
        return `images/properties/${imagePath}`;
    }

    createPropertyCard(property) {
        return `
            <div class="box">
                <div class="admin">
                    <h3>
                        ${property.owner_image 
                            ? `<img src="${this.formatImagePath(property.owner_image)}" alt="${property.owner_name}">`
                            : property.owner_name ? property.owner_name.charAt(0).toUpperCase() : 'O'
                        }
                    </h3>
                    <div>
                        <p>${property.owner_name || 'Owner'}</p>
                        <span>${new Date(property.created_at).toLocaleDateString()}</span>
                    </div>
                </div>
                <div class="thumb">
                    <p class="total-images"><i class="far fa-image"></i><span>${property.total_images || 1}</span></p>
                    <p class="type"><span>${property.room_type}</span><span>${property.status}</span></p>
                    <form action="" method="post" class="save">
                        <button type="submit" name="save" class="far fa-heart"></button>
                    </form>
                    <img src="${this.formatImagePath(property.main_image)}" alt="${property.title}"
                         onerror="this.src='images/properties/default-property.jpg'">
                <h3 class="name">${property.title}</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i><span>${property.address}, ${property.city}</span></p>
                <div class="flex">
                    <p><i class="fas fa-bed"></i><span>${property.beds || 'N/A'}</span></p>
                    <p><i class="fas fa-bath"></i><span>${property.baths || 'N/A'}</span></p>
                    <p><i class="fas fa-user"></i><span>Capacity: ${property.capacity}</span></p>
                </div>
                <p class="price"><i class="fas fa-peso-sign"></i><span>${parseFloat(property.price).toLocaleString()}</span></p>
                <a href="view_property.html?id=${property.id}" class="btn">view property</a>
            </div>
        `;
    }

    showError(message) {
        console.error('Error:', message); // Debug log
        this.containerElement.innerHTML = `
            <div class="error-message" style="text-align: center; padding: 3rem;">
                <i class="fas fa-exclamation-circle" style="font-size: 3rem; color: #dc3545; margin-bottom: 1rem;"></i>
                <p style="font-size: 1.8rem; color: var(--light-color);">${message}</p>
                <button onclick="window.location.reload()" class="btn" style="margin-top: 1rem;">Try Again</button>
                <div style="margin-top: 1rem; font-size: 1.4rem; color: var(--light-color);">
                    <p>If the error persists, please ensure:</p>
                    <ul style="list-style: none; margin-top: 0.5rem;">
                        <li>1. XAMPP is running (Apache and MySQL)</li>
                        <li>2. You're accessing through: http://localhost/boarding house finder/design/listings.html</li>
                    </ul>
                </div>
            </div>
        `;
    }
}

// Initialize when the document is ready
document.addEventListener('DOMContentLoaded', () => {
    new PropertyListings();
});
</script>

</body>
</html>