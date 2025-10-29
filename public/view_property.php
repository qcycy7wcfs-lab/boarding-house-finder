<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>View Property</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      .view-property .details {
         background-color: var(--white);
         box-shadow: var(--box-shadow);
         border-radius: 1rem;
         overflow: hidden;
         margin: 2rem auto;
         max-width: 1200px;
      }

      .view-property .thumb {
         background-color: var(--black);
         padding: 2rem;
         position: relative;
      }

      .view-property .thumb .big-image {
         height: 500px;
         overflow: hidden;
         border-radius: 1rem;
         margin-bottom: 2rem;
      }

      .view-property .thumb .big-image img {
         width: 100%;
         height: 100%;
         object-fit: cover;
      }

      .view-property .thumb .small-images {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
         gap: 1rem;
      }

      .view-property .thumb .small-images img {
         height: 80px;
         width: 100%;
         object-fit: cover;
         cursor: pointer;
         border-radius: 0.5rem;
         transition: transform 0.2s ease;
      }

      .view-property .thumb .small-images img:hover {
         transform: scale(1.05);
      }

      .view-property .details .name {
         font-size: 2.5rem;
         color: var(--black);
         padding: 2rem;
         margin: 0;
      }

      .view-property .details .location {
         padding: 0 2rem;
         font-size: 1.8rem;
         color: var(--light-color);
      }

      .view-property .details .location i {
         color: var(--main-color);
         margin-right: 1rem;
      }

      .view-property .details .info {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         gap: 1.5rem;
         background-color: var(--light-bg);
         padding: 2rem;
         margin: 2rem;
         border-radius: 1rem;
      }

      .view-property .details .info p {
         display: flex;
         align-items: center;
         gap: 1rem;
         font-size: 1.6rem;
      }

      .view-property .details .info p i {
         color: var(--main-color);
         font-size: 2rem;
      }

      .view-property .details .info p span,
      .view-property .details .info p a {
         color: var(--light-color);
      }

      .view-property .details .info p a:hover {
         color: var(--main-color);
      }

      .view-property .details .title {
         font-size: 2.2rem;
         color: var(--black);
         padding: 2rem;
         margin: 0;
         border-top: 1px solid var(--light-bg);
      }

      .view-property .details .flex {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
         gap: 1.5rem;
         padding: 0 2rem 2rem 2rem;
      }

      .view-property .details .flex .box p {
         display: flex;
         align-items: center;
         gap: 1rem;
         margin-bottom: 1rem;
         font-size: 1.6rem;
      }

      .view-property .details .flex .box p i {
         color: var(--main-color);
      }

      .view-property .details .flex .box p span {
         color: var(--light-color);
      }

      .view-property .details .description {
         padding: 0 2rem 2rem 2rem;
         font-size: 1.6rem;
         color: var(--light-color);
         line-height: 1.8;
      }

      .reviews-section {
         max-width: 1200px;
         margin: 2rem auto;
         padding: 2rem;
      }

      .reviews-container {
         margin-top: 2rem;
      }

      .review-card {
         background: var(--white);
         padding: 2rem;
         border-radius: 8px;
         margin-bottom: 1.5rem;
         box-shadow: var(--box-shadow);
      }

      .review-header {
         display: flex;
         align-items: center;
         margin-bottom: 1.5rem;
      }

      .reviewer-avatar {
         width: 4rem;
         height: 4rem;
         background: var(--main-color);
         border-radius: 50%;
         display: flex;
         align-items: center;
         justify-content: center;
         color: var(--white);
         font-size: 1.8rem;
         margin-right: 1.5rem;
      }

      .reviewer-info h4 {
         font-size: 1.8rem;
         color: var(--black);
         margin-bottom: 0.5rem;
      }

      .review-date {
         font-size: 1.4rem;
         color: var(--light-color);
      }

      .star-rating {
         display: flex;
         gap: 0.5rem;
         font-size: 1.6rem;
         color: var(--main-color);
         margin-bottom: 1rem;
      }

      .review-comment {
         font-size: 1.6rem;
         color: var(--light-color);
         line-height: 1.6;
      }

      .write-review {
         background: var(--white);
         padding: 2rem;
         border-radius: 8px;
         margin-bottom: 2rem;
         box-shadow: var(--box-shadow);
      }

      .write-review h3 {
         font-size: 2rem;
         color: var(--black);
         margin-bottom: 1.5rem;
      }

      .rating-input {
         margin-bottom: 1.5rem;
      }

      .star-input {
         display: none;
      }

      .star-label {
         font-size: 2.5rem;
         color: #ddd;
         cursor: pointer;
         transition: color 0.2s;
      }

      .star-label:hover,
      .star-label:hover ~ .star-label,
      .star-input:checked ~ .star-label {
         color: var(--main-color);
      }

      .review-textarea {
         width: 100%;
         padding: 1.5rem;
         border: var(--border);
         border-radius: 8px;
         font-size: 1.6rem;
         margin-bottom: 1.5rem;
         resize: vertical;
         min-height: 100px;
      }

      .review-textarea:focus {
         border-color: var(--main-color);
         outline: none;
      }

      .submit-review {
         background: var(--main-color);
         color: var(--white);
         padding: 1.2rem 2.5rem;
         border-radius: 8px;
         font-size: 1.6rem;
         cursor: pointer;
         transition: all 0.3s ease;
      }

      .submit-review:hover {
         background: var(--black);
      }

      .loading {
         display: none;
         text-align: center;
         padding: 2rem;
      }

      .loading i {
         font-size: 3rem;
         color: var(--main-color);
      }

      .no-reviews {
         text-align: center;
         padding: 3rem;
         font-size: 1.8rem;
         color: var(--light-color);
      }
   </style>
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
            <li><a href="register.html"><i class="fas fa-user"></i> register</a></li>
                  <li><a href="login.html">login</a></li>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->

<!-- view property section starts  -->

<section class="view-property">

   <div class="details">
      <div class="thumb">
         <div class="big-image">
            <img src="images/properties/default-property.jpg" alt="Property Main Image" onerror="this.src='images/properties/default-property.jpg'">
         </div>
         <div class="small-images">
            <!-- Images will be dynamically loaded -->
         </div>
      </div>
      <h3 class="name">NAME OF THE BOARDING HOUSE</h3>
      <p class="location"><i class="fas fa-map-marker-alt"></i><span>GOLDEN HARVEST ADDRESS</span></p>
      <div class="info">
         <p><i class="fas fa-tag"></i><span>address of the boarding house</span></p>
         <p><i class="fas fa-user"></i><span>owner name</span></p>
         <p><i class="fas fa-phone"></i><a href="tel:1234567890">cp no. of owner</a></p>
         <p><i class="fas fa-house"></i><span>Bed Spacer/Studio Type</span></p>
         <p><i class="fas fa-calendar"></i><span>Date posted</span></p>
      </div>
      <h3 class="title">details</h3>
      <div class="flex">
         <div class="box">
            <p><i>capacity :</i><span>4 person</span></p>
            <p><i>status :</i><span>2 slots</span></p>
            <p><i>bed :</i><span>double deck</span></p>
            <p><i>bathroom :</i><span>2</span></p>
         </div>
         <div class="box">
            <p><i>Curfew :</i><span>n/a</span></p>  
         </div>
      </div>
      <h3 class="title">Amenities</h3>
      <div class="amenities-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; padding: 0 2rem 2rem 2rem;">
         <div class="box">
            <p><i class="fas fa-wifi"></i><span>WiFi</span></p>
            <p><i class="fas fa-car"></i><span>Parking</span></p>
            <p><i class="fas fa-video"></i><span>CCTV</span></p>
            <p><i class="fas fa-kitchen-set"></i><span>Kitchen</span></p>
            <p><i class="fas fa-washing-machine"></i><span>Laundry</span></p>
            <p><i class="fas fa-snowflake"></i><span>Air Conditioning</span></p>
         </div>
      </div>
      <h3 class="title">Description & Features</h3>
      <div class="description-section">
         <div class="property-description">
            <p class="description"></p>
         </div>
         
         <div class="features-section" style="margin-top: 2rem;">
            <h4 style="font-size: 1.8rem; margin-bottom: 1rem; color: var(--black);">Amenities & Features</h4>
            <div class="amenities-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
               <!-- Amenities will be dynamically populated -->
            </div>
         </div>
         
         <div class="rules-section" style="margin-top: 2rem;">
            <h4 style="font-size: 1.8rem; margin-bottom: 1rem; color: var(--black);">House Rules</h4>
            <div class="rules-list">
               <!-- Rules will be dynamically populated -->
            </div>
         </div>
      </div>
   </div>

</section>

<!-- view property section ends -->

<!-- reviews section starts -->
<section class="reviews-section">
   <div class="write-review">
      <h3>Write a Review</h3>
      <form id="reviewForm">
         <div class="rating-input">
            <input type="radio" name="rating" value="5" id="star5" class="star-input">
            <label for="star5" class="star-label">★</label>
            <input type="radio" name="rating" value="4" id="star4" class="star-input">
            <label for="star4" class="star-label">★</label>
            <input type="radio" name="rating" value="3" id="star3" class="star-input">
            <label for="star3" class="star-label">★</label>
            <input type="radio" name="rating" value="2" id="star2" class="star-input">
            <label for="star2" class="star-label">★</label>
            <input type="radio" name="rating" value="1" id="star1" class="star-input">
            <label for="star1" class="star-label">★</label>
         </div>
         <textarea class="review-textarea" name="comment" placeholder="Share your experience about this property..." required></textarea>
         <button type="submit" class="submit-review">Submit Review</button>
      </form>
   </div>

   <div class="reviews-container">
      <div class="loading">
         <i class="fas fa-spinner fa-spin"></i>
         <p>Loading reviews...</p>
      </div>
      <!-- Reviews will be loaded here -->
   </div>
</section>
<!-- reviews section ends -->








<!-- footer section starts  -->

<footer class="footer">

   <section class="flex">

      <div class="box">
         <a href="tel:1234567890"><i class="fas fa-phone"></i><span>09912412441</span></a>
          <a href="contact.html"><span>contact</span></a>
      </div>

      <div class="box">
          <a href="mailto:shaikhanas@gmail.com"><i class="fas fa-envelope"></i><span>GHboardinghouse@gmail.com</span></a>
         <a href="listings.html"><span>all listings</span></a>
      </div>

      <div class="box">
         <a href="#"><i class="fas fa-map-marker-alt"></i><span>address</span></a>
         <a href="about.html"><span>about</span></a>

      </div>

   </section>
   <div class="credit">Design and Developed by <span>CPE-3B</span></div>

</footer>

<!-- footer section ends -->


<!-- custom js file link  -->
<script src="js/script.js"></script>
<script>
// Property Details Handler Class
class PropertyDetails {
    constructor() {
        this.propertyId = new URLSearchParams(window.location.search).get('id');
        this.apiUrl = '/boarding house finder/design/api/properties/details.php';
        this.init();
    }

    init() {
        if (!this.propertyId) {
            this.showError('Property ID is missing');
            return;
        }
        this.loadPropertyDetails();
    }

    async loadPropertyDetails() {
        try {
            // Show loading state
            document.querySelector('.view-property').innerHTML = `
                <div class="details">
                    <div style="text-align: center; padding: 4rem;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: var(--main-color);"></i>
                        <p style="margin-top: 1rem; font-size: 1.6rem;">Loading property details...</p>
                    </div>
                </div>
            `;
            
            const url = `${this.apiUrl}?id=${this.propertyId}`;
            const response = await fetch(url);
            const responseText = await response.text();
            
            // Try to extract JSON from response (handling PHP warnings)
            const jsonStart = responseText.indexOf('{');
            const jsonEnd = responseText.lastIndexOf('}');
            
            if (jsonStart >= 0 && jsonEnd >= 0) {
                const jsonString = responseText.substring(jsonStart, jsonEnd + 1);
                const data = JSON.parse(jsonString);
                
                if (!data || Object.keys(data).length === 0) {
                    this.showError('No property data found');
                    return;
                }
                
                this.displayPropertyDetails(data);
            } else {
                throw new Error('Invalid server response');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError(error.message || 'Failed to load property details');
        }
    }

    displayPropertyDetails(property) {
        // Helper function to format image paths
        const formatImagePath = (imagePath) => {
            if (!imagePath) return 'images/properties/default-property.jpg';
            if (imagePath.startsWith('http') || imagePath.startsWith('/')) return imagePath;
            return `images/properties/${imagePath}`;
        };

        // Get or create the details container
        let detailsContainer = document.querySelector('.view-property .details');
        if (!detailsContainer) {
            document.querySelector('.view-property').innerHTML = '<div class="details"></div>';
            detailsContainer = document.querySelector('.view-property .details');
        }

        // Build the details HTML
        const detailsHtml = `
            <div class="thumb">
                <div class="big-image">
                    <img src="${formatImagePath(property.images?.[0])}" alt="${property.title}" onerror="this.src='images/properties/default-property.jpg'">
                </div>
                <div class="small-images">
                    ${property.images?.map(image => `
                        <img src="${formatImagePath(image)}" alt="Property Image" onclick="showImage(this.src)" onerror="this.src='images/properties/default-property.jpg'">
                    `).join('') || ''}
                </div>
            </div>
            <h3 class="name">${property.title || 'Property Details'}</h3>
            <p class="location"><i class="fas fa-map-marker-alt"></i><span>${property.address}, ${property.city || 'Golden Harvest'}</span></p>
            <div class="info">
                <p><i class="fas fa-building"></i><span>Property Type: ${property.room_type || 'Not specified'}</span></p>
                <p><i class="fas fa-tag"></i><span>Monthly Rent: ₱${parseFloat(property.price || 0).toLocaleString()}</span></p>
                <p><i class="fas fa-users"></i><span>Maximum Capacity: ${property.capacity || 'Not specified'} boarders</span></p>
                <p><i class="fas fa-door-open"></i><span>Availability: ${property.status || 'Not specified'}</span></p>
                <p><i class="fas fa-calendar"></i><span>Posted: ${new Date(property.created_at).toLocaleDateString()}</span></p>
                <p><i class="fas fa-user"></i><span>Owner: ${property.owner?.name || 'Contact for details'}</span></p>
                ${property.owner?.phone ? `<p><i class="fas fa-phone"></i><a href="tel:${property.owner.phone}">Contact: ${property.owner.phone}</a></p>` : ''}
                ${property.owner?.email ? `<p><i class="fas fa-envelope"></i><a href="mailto:${property.owner.email}">Email: ${property.owner.email}</a></p>` : ''}
            </div>
            <h3 class="title">Details</h3>
            <div class="flex">
                <div class="box">
                    <p><i class="fas fa-bed"></i><span>Beds Available: ${property.beds || 'Not specified'}</span></p>
                    <p><i class="fas fa-bath"></i><span>Bathrooms: ${property.baths || 'Not specified'}</span></p>
                    <p><i class="fas fa-users"></i><span>Maximum Occupancy: ${property.capacity || 'Not specified'}</span></p>
                    <p><i class="fas fa-door-open"></i><span>Current Status: ${property.status || 'Not specified'}</span></p>
                    <p><i class="fas fa-star"></i><span>Rating: ${property.reviews?.average_rating?.toFixed(1) || '0.0'} (${property.reviews?.total_reviews || 0} reviews)</span></p>
                </div>
            </div>
            <h3 class="title">Amenities</h3>
            <div class="flex">
                <div class="box">
                    ${Array.isArray(property.amenities) && property.amenities.length > 0 ? 
                        property.amenities.map(amenity => `
                            <p><i class="fas fa-${this.getAmenityIcon(amenity.toLowerCase())}"></i><span>${amenity}</span></p>
                        `).join('') : 
                        '<p><i class="fas fa-info-circle"></i><span>No amenities listed</span></p>'
                    }
                </div>
            </div>
            <h3 class="title">Description</h3>
            <p class="description">${property.description || 'No description available.'}</p>
        `;

        // Update the container
        detailsContainer.innerHTML = detailsHtml;

        // Reload reviews if the section exists
        const reviewsSection = document.querySelector('.reviews-section');
        if (reviewsSection && window.loadReviews) {
            window.loadReviews();
        }
    }

    getAmenityIcon(amenity) {
        const amenityIcons = {
            'wifi': 'wifi',
            'parking': 'car',
            'cctv': 'video',
            'kitchen': 'kitchen-set',
            'laundry': 'washing-machine',
            'aircon': 'snowflake',
            'air conditioning': 'snowflake',
            'bathroom': 'bath',
            'electric': 'bolt',
            'electricity': 'bolt',
            'security': 'shield-alt'
        };
        
        // Try to match the amenity to an icon, falling back to a check mark
        const key = Object.keys(amenityIcons).find(k => amenity.includes(k)) || 'default';
        return amenityIcons[key] || 'check';
    }

    showError(message) {
        const errorHtml = `<div class="details">
            <div class="error-message" style="text-align:center; padding:4rem 2rem; background:var(--white); border-radius:1rem; box-shadow:var(--box-shadow); margin:2rem auto; max-width:600px;">
                <i class="fas fa-exclamation-circle" style="font-size:4rem; color:#dc3545; margin-bottom:2rem;"></i>
                <h3 style="font-size:2.2rem; color:var(--black); margin-bottom:1rem;">Failed to load property details</h3>
                <p style="color:var(--light-color); margin-bottom:1rem; font-size:1.6rem;">${message}</p>
                <div style="margin-top:2rem;">
                    <button onclick="window.location.reload()" class="btn" style="display:inline-block; margin-right:1rem; padding:1rem 2rem; border-radius:0.5rem; background:var(--main-color); color:var(--white); border:none; cursor:pointer;">Try Again</button>
                    <a href="listings.html" class="btn" style="display:inline-block; padding:1rem 2rem; border-radius:0.5rem; background:var(--black); color:var(--white); text-decoration:none;">Back to Listings</a>
                </div>
            </div>
        </div>`;

        document.querySelector('.view-property').innerHTML = errorHtml;
    }
}

// Image gallery functionality
window.showImage = function(src) {
    document.querySelector('.big-image img').src = src;
};

// Initialize when the document is ready
document.addEventListener('DOMContentLoaded', () => {
    new PropertyDetails();
});
</script>

<script>
// Get property ID from URL
const urlParams = new URLSearchParams(window.location.search);
const propertyId = urlParams.get('id');

// Load reviews
function loadReviews() {
    const reviewsContainer = document.querySelector('.reviews-container');
    const loading = document.querySelector('.loading');
    
    loading.style.display = 'block';
    
    fetch(`http://localhost/boarding%20house%20finder/design/api/properties/reviews.php?property_id=${propertyId}`)
        .then(response => response.json())
        .then(data => {
            loading.style.display = 'none';
            
            if (data.success && data.reviews.length > 0) {
                reviewsContainer.innerHTML = data.reviews.map(review => `
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-avatar">
                                ${review.user_name.charAt(0).toUpperCase()}
                            </div>
                            <div class="reviewer-info">
                                <h4>${review.user_name}</h4>
                                <span class="review-date">${new Date(review.created_at).toLocaleDateString()}</span>
                            </div>
                        </div>
                        <div class="star-rating">
                            ${'★'.repeat(review.rating)}${'☆'.repeat(5-review.rating)}
                        </div>
                        <p class="review-comment">${review.comment}</p>
                    </div>
                `).join('');
            } else {
                reviewsContainer.innerHTML = `
                    <div class="no-reviews">
                        <i class="fas fa-comment-alt"></i>
                        <p>No reviews yet. Be the first to review this property!</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            loading.style.display = 'none';
            reviewsContainer.innerHTML = `
                <div class="no-reviews">
                    <p>Error loading reviews. Please try again later.</p>
                </div>
            `;
        });
}

// Handle review submission
document.getElementById('reviewForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const rating = document.querySelector('input[name="rating"]:checked');
    if (!rating) {
        alert('Please select a rating');
        return;
    }
    
    const submitBtn = this.querySelector('.submit-review');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Submitting...';
    submitBtn.disabled = true;
    
    const data = {
        property_id: propertyId,
        rating: parseInt(rating.value),
        comment: this.comment.value
    };
    
    fetch('http://localhost/boarding%20house%20finder/design/api/properties/reviews.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Thank you for your review!');
            this.reset();
            loadReviews(); // Reload reviews
        } else {
            alert(data.message || 'Error submitting review. Please try again.');
        }
    })
    .catch(error => {
        alert('Error submitting review. Please try again.');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
});

// Load reviews when page loads
document.addEventListener('DOMContentLoaded', loadReviews);

// Reverse star rating hover effect
document.querySelectorAll('.star-label').forEach((star, index) => {
    star.addEventListener('mouseover', () => {
        document.querySelectorAll('.star-label').forEach((s, i) => {
            if (i <= index) s.style.color = 'var(--main-color)';
        });
    });
    
    star.addEventListener('mouseout', () => {
        document.querySelectorAll('.star-label').forEach(s => {
            if (!s.previousElementSibling.checked) {
                s.style.color = '#ddd';
            }
        });
    });
});
</script>

</body>
</html>