<?php 
session_start();
include_once '../config/database.php';

// Get property ID from URL
$property_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$property_id) {
    header('Location: properties.php');
    exit();
}

// Get property data
$database = new Database();
$db = $database->getConnection();

// Verify property belongs to this landlord
$query = "SELECT * FROM properties WHERE id = ? AND owner_id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $property_id);
$stmt->bindParam(2, $_SESSION['user_id']);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    header('Location: properties.php');
    exit();
}

$property = $stmt->fetch(PDO::FETCH_ASSOC);
$amenities = json_decode($property['amenities'], true) ?: [];

// Get property images
$images_query = "SELECT * FROM property_images WHERE property_id = ?";
$images_stmt = $db->prepare($images_query);
$images_stmt->bindParam(1, $property_id);
$images_stmt->execute();
$existing_images = $images_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Property</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="../css/style.css">
</head>
<body>
   
<header class="header">
   <nav class="navbar nav-1">
      <section class="flex">
         <a href="dashboard.php" class="logo"><i class="fas fa-house"></i>MyHome</a>
      </section>
   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div class="menu">
            <ul>
               <li><a href="dashboard.php">Dashboard</a></li>
               <li><a href="properties.php">My Properties</a></li>
            </ul>
         </div>
         <ul>
            <li><a href="profile.php"><i class="fas fa-user"></i> <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Landlord'; ?></a></li>
            <li><a href="../auth/logout.php"><i class="fas fa-sign-out"></i> Logout</a></li>
         </ul>
      </section>
   </nav>
</header>

<section class="form-container">
   <form id="editPropertyForm" action="" method="post">
      <input type="hidden" id="propertyId" value="<?php echo $property['id']; ?>">
      
      <h3>Edit Property</h3>
      
      <!-- Boarding House Name -->
      <div class="box">
         <p>Boarding House Name <span>*</span></p>
         <input type="text" name="title" required maxlength="50" value="<?php echo htmlspecialchars($property['title']); ?>" class="input">
      </div>

      <!-- Address -->
      <div class="box">
         <p>Address <span>*</span></p>
         <input type="text" name="address" required value="<?php echo htmlspecialchars($property['address']); ?>" class="input">
      </div>

      <!-- Property Type & Price -->
      <div class="flex">
         <div class="box" style="flex: 1;">
            <p>Property Type <span>*</span></p>
            <select name="room_type" class="input" required>
               <option value="Studio Type" <?php echo $property['room_type'] === 'Studio Type' ? 'selected' : ''; ?>>Studio Type</option>
               <option value="Bed Spacer" <?php echo $property['room_type'] === 'Bed Spacer' ? 'selected' : ''; ?>>Bed Spacer</option>
            </select>
         </div>
         <div class="box" style="flex: 1;">
            <p>Price per Month <span>*</span></p>
            <input type="text" name="price" required pattern="[0-9]*" value="<?php echo $property['price']; ?>" class="input" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
         </div>
      </div>

      <!-- Status & Capacity -->
      <div class="flex">
         <div class="box" style="flex: 1;">
            <p>Status <span>*</span></p>
            <select name="status" class="input" required>
               <option value="Available" <?php echo $property['status'] === 'Available' ? 'selected' : ''; ?>>Available</option>
               <option value="Rented" <?php echo $property['status'] === 'Rented' ? 'selected' : ''; ?>>Rented</option>
               <option value="Not Available" <?php echo $property['status'] === 'Not Available' ? 'selected' : ''; ?>>Not Available</option>
            </select>
         </div>
         <div class="box" style="flex: 1;">
            <p>Capacity <span>*</span></p>
            <select name="capacity" class="input" required>
               <option value="1" <?php echo $property['capacity'] === '1' ? 'selected' : ''; ?>>1 person</option>
               <option value="2-4" <?php echo $property['capacity'] === '2-4' ? 'selected' : ''; ?>>2-4 persons</option>
               <option value="4-5" <?php echo $property['capacity'] === '4-5' ? 'selected' : ''; ?>>4-5 persons</option>
               <option value="5+" <?php echo $property['capacity'] === '5+' ? 'selected' : ''; ?>>5+ persons</option>
            </select>
         </div>
      </div>

      <!-- Beds & Contact Phone -->
      <div class="flex">
         <div class="box" style="flex: 1;">
            <p>Number of Beds</p>
            <input type="text" name="beds" pattern="[0-9]*" value="<?php echo $property['beds']; ?>" class="input" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
         </div>
         <div class="box" style="flex: 1;">
            <p>Contact Phone Number <span>*</span></p>
            <input type="tel" name="contact_phone" required pattern="^(09)\d{9}$" value="<?php echo htmlspecialchars($property['contact_phone']); ?>" class="input">
         </div>
      </div>

      <!-- Description -->
      <div class="box">
         <p>Description</p>
         <textarea name="description" class="input" style="height: 10rem;"><?php echo htmlspecialchars($property['description']); ?></textarea>
      </div>

      <!-- Amenities -->
      <div class="box">
         <p>Amenities</p>
         <div class="amenities-grid">
            <label class="amenity-option">
               <input type="checkbox" name="amenities" value="wifi" <?php echo in_array('wifi', $amenities) ? 'checked' : ''; ?>> 
               <span>WiFi</span>
            </label>
            <label class="amenity-option">
               <input type="checkbox" name="amenities" value="parking" <?php echo in_array('parking', $amenities) ? 'checked' : ''; ?>> 
               <span>Parking</span>
            </label>
            <label class="amenity-option">
               <input type="checkbox" name="amenities" value="cctv" <?php echo in_array('cctv', $amenities) ? 'checked' : ''; ?>> 
               <span>CCTV</span>
            </label>
            <label class="amenity-option">
               <input type="checkbox" name="amenities" value="kitchen" <?php echo in_array('kitchen', $amenities) ? 'checked' : ''; ?>> 
               <span>Kitchen</span>
            </label>
            <label class="amenity-option">
               <input type="checkbox" name="amenities" value="laundry" <?php echo in_array('laundry', $amenities) ? 'checked' : ''; ?>> 
               <span>Laundry</span>
            </label>
            <label class="amenity-option">
               <input type="checkbox" name="amenities" value="aircon" <?php echo in_array('aircon', $amenities) ? 'checked' : ''; ?>> 
               <span>Air Conditioning</span>
            </label>
         </div>
      </div>

      <!-- Current Images -->
      <div class="box">
         <p>Current Images</p>
         <div class="current-images" id="currentImages">
            <?php foreach ($existing_images as $img): ?>
            <div class="image-preview">
               <img src="../images/properties/<?php echo $img['image']; ?>" alt="Property Image">
               <button type="button" class="remove-image" data-image-id="<?php echo $img['id']; ?>">Remove</button>
            </div>
            <?php endforeach; ?>
         </div>
      </div>

      <!-- Add New Images -->
      <div class="box">
         <p>Add New Images (Optional)</p>
         <input type="file" name="new_images" accept="image/*" multiple class="input">
         <small style="color: var(--light-color); font-size: 1.4rem;">You can add more images to your property</small>
      </div>

      <!-- Form Actions -->
      <div class="flex" style="gap: 1rem; margin-top: 2rem;">
         <input type="submit" value="Update Property" class="btn" style="flex: 2;">
         <a href="properties.php" class="btn" style="background-color: #6c757d; flex: 1; text-align: center;">Cancel</a>
      </div>
   </form>
</section>

<script>
document.getElementById('editPropertyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const propertyId = document.getElementById('propertyId').value;
    
    // Get amenities
    const amenities = [];
    document.querySelectorAll('input[name="amenities"]:checked').forEach(checkbox => {
        amenities.push(checkbox.value);
    });
    
    // Prepare data for API
    const data = {
        id: propertyId,
        title: formData.get('title'),
        address: formData.get('address'),
        room_type: formData.get('room_type'),
        price: parseFloat(formData.get('price')),
        capacity: formData.get('capacity'),
        beds: formData.get('beds') ? parseInt(formData.get('beds')) : null,
        status: formData.get('status'),
        contact_phone: formData.get('contact_phone'),
        description: formData.get('description'),
        amenities: amenities
    };
    
    // Convert new images to base64
    const newImageFiles = formData.getAll('new_images');
    if (newImageFiles.length > 0 && newImageFiles[0].size > 0) {
        const imagePromises = Array.from(newImageFiles).map(file => {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = e => resolve(e.target.result);
                reader.onerror = () => reject(new Error('Failed to read file'));
                reader.readAsDataURL(file);
            });
        });

        Promise.all(imagePromises)
            .then(images => {
                data.images = images;
                updateProperty(data);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to process images');
            });
    } else {
        updateProperty(data);
    }
});

function updateProperty(data) {
    fetch('../api/properties/update.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.message.includes('successfully')) {
            alert('Property updated successfully!');
            window.location.href = 'properties.php';
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to update property. Please try again.');
    });
}

// Handle image removal (optional - just hide for now)
document.querySelectorAll('.remove-image').forEach(button => {
    button.onclick = (e) => {
        e.preventDefault();
        if(confirm('Are you sure you want to remove this image?')) {
            const imageId = e.target.dataset.imageId;
            // TODO: Add API call to delete image
            e.target.closest('.image-preview').remove();
        }
    };
});
</script>

<script src="../js/script.js"></script>
</body>
</html>

