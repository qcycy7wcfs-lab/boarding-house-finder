<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Landlord Dashboard</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="../css/style.css">
   <style>
      .properties-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
         gap: 2.5rem;
         margin-bottom: 3rem;
      }

      .property-card {
         background: var(--white);
         box-shadow: var(--box-shodow);
         border-radius: 1rem;
         overflow: hidden;
         display: flex;
         flex-direction: column;
         height: 100%;
         transition: all 0.3s ease;
      }

      .property-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      }

      .property-header {
         padding: 2rem;
         display: flex;
         align-items: center;
         gap: 1.5rem;
         border-bottom: 1px solid var(--light-bg);
      }

      .property-avatar {
         width: 50px;
         height: 50px;
         background: var(--main-color);
         color: var(--white);
         border-radius: 50%;
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 1.8rem;
         font-weight: 600;
      }

      .property-info p {
         font-size: 1.7rem;
         color: var(--black);
         font-weight: 600;
         margin-bottom: 0.3rem;
      }

      .property-info span {
         font-size: 1.4rem;
         color: var(--light-color);
      }

      .property-image {
         position: relative;
         height: 200px;
         overflow: hidden;
      }

      .property-image img {
         width: 100%;
         height: 100%;
         object-fit: cover;
      }

      .property-badges {
         position: absolute;
         top: 1rem;
         left: 1rem;
         display: flex;
         gap: 0.5rem;
         flex-wrap: wrap;
      }

      .badge {
         padding: 0.5rem 1rem;
         border-radius: 0.3rem;
         font-size: 1.2rem;
         font-weight: 600;
      }

      .badge.type {
         background: var(--main-color);
         color: var(--white);
      }

      .badge.status {
         background: var(--black);
         color: var(--white);
      }

      .property-details {
         padding: 2rem;
         flex-grow: 1;
      }

      .property-details h3 {
         font-size: 2rem;
         color: var(--black);
         margin-bottom: 1rem;
      }

      .location {
         font-size: 1.5rem;
         color: var(--light-color);
         margin-bottom: 1.5rem;
         display: flex;
         align-items: center;
         gap: 0.5rem;
      }

      .property-stats {
         display: flex;
         gap: 2rem;
         margin-bottom: 1rem;
      }

      .stat {
         display: flex;
         align-items: center;
         gap: 0.5rem;
         font-size: 1.4rem;
         color: var(--light-color);
      }

      .property-actions {
         padding: 0 2rem 2rem 2rem;
         display: flex;
         gap: 1rem;
      }

      .property-actions .btn {
         flex: 1;
         padding: 1rem 1.5rem;
         text-align: center;
         border-radius: 0.5rem;
         font-size: 1.4rem;
         text-decoration: none;
         transition: all 0.3s ease;
         border: none;
         cursor: pointer;
      }

      .property-actions .btn.primary {
         background: var(--main-color);
         color: var(--white);
      }

      .property-actions .btn.secondary {
         background: var(--light-bg);
         color: var(--black);
      }

      .property-actions .btn:hover {
         transform: translateY(-2px);
      }

      .property-actions .btn.primary:hover {
         background: var(--black);
      }

      .property-actions .btn.secondary:hover {
         background: var(--light-color);
         color: var(--white);
      }

      .view-all-container {
         text-align: center;
      }

      .view-all-btn {
         display: inline-block;
         padding: 1.2rem 3rem;
         background: var(--main-color);
         color: var(--white);
         border-radius: 0.5rem;
         font-size: 1.6rem;
         text-decoration: none;
         transition: all 0.3s ease;
      }

      .view-all-btn:hover {
         background: var(--black);
         color: var(--white);
      }
   </style>
</head>
<body>
   
<header class="header">
   <nav class="navbar nav-1">
      <section class="flex">
         <a href="dashboard.php" class="logo"><i class="fas fa-house"></i>MyHome </a>
      </section>
   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div class="menu">
            <ul>
               <li><a href="dashboard.php">Dashboard</a></li>
            </ul>
         </div>
         <ul>
            <li><a href="profile.php"><i class="fas fa-user"></i> <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?></a></li>
           <li><a href="../auth/logout.php"><i class="fas fa-sign-out"></i> Logout</a></li>
         </ul>
      </section>
   </nav>
</header>

<section class="dashboard">
   <h1 class="heading">Dashboard Overview</h1>
   
   <div class="stats-container">
      <div class="stat-card">
         <div class="stat-icon">
            <i class="fas fa-home"></i>
         </div>
         <div class="stat-content">
            <h3 id="totalPropertiesCount">0</h3>
            <p>Total Properties</p>
            <a href="properties.php" class="stat-btn">View All</a>
         </div>
      </div>
   </div>
</section>

<section class="quick-actions">
   <h1 class="heading">Quick Actions</h1>
   <div class="actions-container">
      <div class="action-card">
         <div class="action-icon">
            <i class="fas fa-plus-circle"></i>
         </div>
         <div class="action-content">
            <h3>Add New Property</h3>
            <p>List a new boarding house</p>
            <a href="add-property.html" class="action-btn">Add now</a>
         </div>
      </div>
      
      <div class="action-card">
         <div class="action-icon">
            <i class="fas fa-edit"></i>
         </div>
         <div class="action-content">
            <h3>Manage Properties</h3>
            <p>Edit existing listings</p>
            <a href="properties.php" class="action-btn">Manage</a>
         </div>
      </div>
   </div>
</section>

<section class="recent-properties">
   <h1 class="heading">Recent Properties</h1>
   <div class="properties-container" id="recentPropertiesContainer">
      <!-- Properties will be loaded here via JavaScript -->
      <p style="text-align: center; padding: 2rem; color: var(--light-color);">Loading your properties...</p>
   </div>
   <div class="view-all-container">
      <a href="properties.php" class="view-all-btn">View All Properties</a>
   </div>
</section>

<script src="../js/script.js"></script>
<script>
// Load property count and recent properties from API
function loadPropertyStats() {
    fetch('../api/properties/my_properties.php')
        .then(response => response.json())
        .then(data => {
            if (data.count !== undefined) {
                document.getElementById('totalPropertiesCount').textContent = data.count;
            }
            
            // Load recent properties
            if (data.properties && data.properties.length > 0) {
                loadRecentProperties(data.properties);
            } else {
                document.getElementById('recentPropertiesContainer').innerHTML = 
                    '<p style="text-align: center; padding: 2rem; color: var(--light-color);">No properties yet. Add your first property!</p>';
            }
        })
        .catch(error => {
            console.error('Error loading property stats:', error);
        });
}

function loadRecentProperties(properties) {
    const container = document.getElementById('recentPropertiesContainer');
    container.innerHTML = '';
    
    // Show only the 2 most recent properties
    const recentProperties = properties.slice(0, 2);
    
    recentProperties.forEach(property => {
        const initials = property.title ? property.title.split(' ').map(word => word[0]).join('').substring(0, 2).toUpperCase() : 'P';
        const statusColor = property.status === 'Available' ? '#28a745' : '#dc3545';
        const createdDate = property.created_at ? new Date(property.created_at).toLocaleDateString() : 'N/A';
        
        const propertyCard = `
            <div class="property-card">
               <div class="property-header">
                  <div class="property-avatar">${initials}</div>
                  <div class="property-info">
                     <p>${property.title || 'Untitled'}</p>
                     <span>Listed: ${createdDate}</span>
                  </div>
               </div>
               <div class="property-image">
                  <div class="property-badges">
                     <span class="badge type">${property.room_type || 'N/A'}</span>
                     <span class="badge status" style="background-color: ${statusColor};">${property.status || 'N/A'}</span>
                  </div>
                  <img src="../images/house-img-1.webp" alt="${property.title || 'Property'}">
               </div>
               <div class="property-details">
                  <h3>${property.title || 'Untitled Property'}</h3>
                  <p class="location"><i class="fas fa-map-marker-alt"></i> ${property.address || 'Address not provided'}</p>
                  <div class="property-stats">
                     <div class="stat">
                        <i class="fas fa-peso-sign"></i>
                        <span>₱${property.price || '0'}/month</span>
                     </div>
                     <div class="stat">
                        <i class="fas fa-user"></i>
                        <span>Capacity: ${property.capacity || 'N/A'}</span>
                     </div>
                  </div>
               </div>
               <div class="property-actions">
                  <a href="edit-property.php?id=${property.id}" class="btn secondary">Edit</a>
                  <a href="properties.php" class="btn primary">View All</a>
               </div>
            </div>
        `;
        container.innerHTML += propertyCard;
    });
}

// Load stats when page loads
document.addEventListener('DOMContentLoaded', loadPropertyStats);
</script>
</body>
</html>

