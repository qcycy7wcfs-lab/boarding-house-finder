class PropertyListings {
    constructor() {
        this.apiUrl = 'api/properties/search.php';
        this.containerElement = document.querySelector('.box-container');
        this.init();
    }

    init() {
        this.loadProperties();
    }

    async loadProperties() {
        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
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

    createPropertyCard(property) {
        const amenities = JSON.parse(property.amenities || '[]');
        return `
            <div class="box">
                <div class="admin">
                    <h3>${property.owner_name || 'Owner'}</h3>
                    <div>
                        <p>${property.title}</p>
                        <span>${new Date(property.created_at).toLocaleDateString()}</span>
                    </div>
                </div>
                <div class="thumb">
                    <p class="total-images"><i class="far fa-image"></i><span>${property.total_images || 1}</span></p>
                    <p class="type"><span>${property.room_type}</span><span>${property.status}</span></p>
                    <form action="" method="post" class="save">
                        <button type="submit" name="save" class="far fa-heart"></button>
                    </form>
                    <img src="images/properties/${property.main_image || 'default.jpg'}" alt="">
                </div>
                <h3 class="name">${property.title}</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i><span>${property.address}, ${property.city}</span></p>
                <div class="flex">
                    <p><i class="fas fa-bed"></i><span>${property.beds || 'N/A'}</span></p>
                    <p><i class="fas fa-bath"></i><span>${property.baths || 'N/A'}</span></p>
                    <p><i class="fas fa-user"></i><span>Capacity: ${property.capacity}</span></p>
                </div>
                <p class="price"><i class="fas fa-peso-sign"></i><span>${parseFloat(property.price).toLocaleString()}</span></p>
                <a href="view_property.php?id=${property.id}" class="btn">view property</a>
            </div>
        `;
    }

    showError(message) {
        this.containerElement.innerHTML = `
            <div class="error-message">
                <p>${message}</p>
            </div>
        `;
    }
}

// Initialize when the document is ready
document.addEventListener('DOMContentLoaded', () => {
    new PropertyListings();
});