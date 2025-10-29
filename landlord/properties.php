<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Properties</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="../css/style.css">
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
            <li><a href="profile.php"><i class="fas fa-user"></i> <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Landlord'; ?></a></li>
            <li><a href="../auth/logout.php"><i class="fas fa-sign-out"></i> Logout</a></li>
         </ul>
      </section>
   </nav>
</header>

<!-- listings section starts  -->
<section class="listings">
   <h1 class="heading">My Properties</h1>
   <div style="text-align: center; margin-bottom: 2rem;">
      <a href="add-property.html" class="inline-btn">Add New Property</a>
   </div>

   <div id="myProperties" class="box-container">
      <!-- Properties will be loaded here -->
      <div class="loading">Loading your properties...</div>
   </div>
</section>

<script>
// Load landlord's properties
document.addEventListener('DOMContentLoaded', function() {
    fetch('../api/properties/my_properties.php')
        .then(response => response.json())
        .then(data => {
            console.log('API Response:', data); // Debug line
            if (data.properties) {
                displayProperties(data.properties);
            } else if (data.message) {
                document.getElementById('myProperties').innerHTML = '<p>Error: ' + data.message + '</p>';
            } else {
                document.getElementById('myProperties').innerHTML = '<p>No properties found</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('myProperties').innerHTML = '<p>Failed to load properties. Please check console for details.</p>';
        });
});

function displayProperties(properties) {
    const container = document.getElementById('myProperties');
    
    if (!properties || properties.length === 0) {
        container.innerHTML = `
            <div class="no-properties" style="text-align: center; padding: 3rem;">
                <p style="font-size: 1.8rem; color: var(--light-color); margin-bottom: 2rem;">You haven't added any properties yet.</p>
                <a href="add-property.html" class="inline-btn">Add Your First Property</a>
            </div>
        `;
        return;
    }
    
    container.innerHTML = '';
    
    properties.forEach(property => {
        const statusColor = property.status === 'Available' ? '#28a745' : '#dc3545';
        const createdAt = property.created_at ? new Date(property.created_at).toLocaleDateString() : 'N/A';
        
        const propertyCard = `
            <div class="box">
                <div class="admin">
                    <h3>${property.title ? property.title.charAt(0).toUpperCase() : 'P'}</h3>
                    <div>
                        <p>${property.title || 'Untitled'}</p>
                        <span>${createdAt}</span>
                    </div>
                </div>
                <div class="thumb">
                    <p class="type">
                        <span>${property.room_type || 'N/A'}</span>
                        <span style="background-color: ${statusColor}">
                            ${property.status || 'N/A'}
                        </span>
                    </p>
                    <img src="../images/house-img-1.webp" alt="${property.title || 'Property'}">
                </div>
                <h3 class="name">${property.title || 'Untitled Property'}</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i><span>${property.address || 'Address not provided'}</span></p>
                <div class="flex">
                    <p><i class="fas fa-peso-sign"></i><span>₱${property.price || '0'}/month</span></p>
                    <p><i class="fas fa-user"></i><span>${property.capacity || 'N/A'}</span></p>
                </div>
                <div class="flex">
                    <a href="edit-property.php?id=${property.id}" class="btn">Edit</a>
                    <a href="../view_property.html?id=${property.id}" class="btn">View</a>
                    <button onclick="deleteProperty(${property.id})" class="btn" style="background-color: #dc3545;">Delete</button>
                </div>
            </div>
        `;
        container.innerHTML += propertyCard;
    });
}

function deleteProperty(propertyId) {
    if (confirm('Are you sure you want to delete this property?')) {
        fetch('../api/properties/delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({property_id: propertyId})
        })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                alert(data.message);
                if (data.message.includes('successfully')) {
                    location.reload();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to delete property');
        });
    }
}
</script>

<script src="../js/script.js"></script>
</body>
</html>

