class PropertySearch {
    constructor() {
        // Use the relative path from the current domain
        this.apiUrl = window.location.origin + '/boarding house finder/design/temp_deploy/api/properties/search.php';
        this.currentFilters = {
            keyword: '',
            min_price: '',
            max_price: '',
            room_type: '',
            city: '',
            capacity: ''
        };
        this.init();
        console.log('Search API URL:', this.apiUrl); // Debug log
    }

    init() {
        this.setupSearchForm();
        this.setupFilterListeners();
        this.performSearch(); // Initial search
    }

    setupSearchForm() {
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.performSearch();
            });
        }
    }

    setupFilterListeners() {
        // Price range inputs
        const priceInputs = document.querySelectorAll('input[type="range"]');
        priceInputs.forEach(input => {
            input.addEventListener('input', () => {
                this.updatePriceLabels();
                this.debounceSearch();
            });
        });

        // Other filters
        const filters = document.querySelectorAll('.filter-input');
        filters.forEach(filter => {
            filter.addEventListener('change', () => this.debounceSearch());
        });

        // Search input
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', () => this.debounceSearch());
        }
    }

    debounceSearch() {
        if (this.debounceTimer) {
            clearTimeout(this.debounceTimer);
        }
        this.debounceTimer = setTimeout(() => this.performSearch(), 500);
    }

    updatePriceLabels() {
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        const minLabel = document.getElementById('minPriceLabel');
        const maxLabel = document.getElementById('maxPriceLabel');

        if (minPrice && minLabel) {
            minLabel.textContent = `₱${parseInt(minPrice.value).toLocaleString()}`;
        }
        if (maxPrice && maxLabel) {
            maxLabel.textContent = `₱${parseInt(maxPrice.value).toLocaleString()}`;
        }
    }

    async performSearch() {
        const searchInput = document.getElementById('searchInput');
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        const roomType = document.getElementById('roomType');
        const city = document.getElementById('city');
        const capacity = document.getElementById('capacity');

        this.currentFilters = {
            location: searchInput ? searchInput.value : '',
            min_price: minPrice ? minPrice.value : '',
            max_price: maxPrice ? maxPrice.value : '',
            room_type: roomType ? roomType.value : '',
            city: city ? city.value : '',
            capacity: capacity ? capacity.value : ''
        };

        console.log('Sending search request with filters:', this.currentFilters); // Debug log

        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(this.currentFilters)
            });
            
            const responseText = await response.text();
            console.log('Raw API response:', responseText); // Debug log
            
            let data;
            try {
                data = JSON.parse(responseText);
            } catch (e) {
                console.error('Failed to parse JSON response:', e);
                throw new Error('Invalid JSON response from server');
            }

            if (data.message && data.message.includes('successfully')) {
                this.updateResults(data);
            } else {
                throw new Error(data.message || 'Search failed');
            }
        } catch (error) {
            console.error('Error performing search:', error);
            const resultsContainer = document.querySelector('.properties-container');
            if (resultsContainer) {
                resultsContainer.innerHTML = `
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <h3>Search Error</h3>
                        <p>${error.message}</p>
                    </div>
                `;
            }
        }
    }

    updateResults(data) {
        const resultsContainer = document.querySelector('.properties-container');
        const totalResults = document.getElementById('totalResults');

        if (totalResults) {
            totalResults.textContent = `${data.count} properties found`;
        }

        if (resultsContainer) {
            if (!data.properties || data.properties.length === 0) {
                resultsContainer.innerHTML = `
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h3>No properties found</h3>
                        <p>Try adjusting your search criteria</p>
                    </div>
                `;
                return;
            }

            console.log('Rendering properties:', data.properties); // Debug log
            resultsContainer.innerHTML = data.properties.map(property => this.createPropertyCard(property)).join('');
        }
    }

    createPropertyCard(property) {
        const initials = property.title
            .split(' ')
            .map(word => word[0])
            .join('')
            .substring(0, 2)
            .toUpperCase();

        const images = property.images && property.images.length > 0 
            ? property.images[0] 
            : '../images/house-img-1.webp';

        // Safely get the image path
        const mainImage = property.main_image 
            ? window.location.origin + '/boarding house finder/design/temp_deploy/uploads/properties/' + property.main_image
            : window.location.origin + '/boarding house finder/design/temp_deploy/assets/images/house-img-1.png';

        console.log('Property data:', property); // Debug log
        console.log('Image path:', mainImage); // Debug log

        return `
            <div class="box">
                <div class="admin">
                    <h3>${initials}</h3>
                    <div>
                        <p>${property.owner_name || 'Unknown Owner'}</p>
                        <span>${new Date(property.created_at).toLocaleDateString()}</span>
                    </div>
                </div>
                <div class="thumb">
                    <p class="type">
                        <span>${property.room_type}</span>
                        <span>${property.status}</span>
                    </p>
                    <form class="save">
                        <button type="submit" name="save" class="far fa-heart"></button>
                    </form>
                    <img src="${mainImage}" alt="${property.title}">
                </div>
                <h3 class="name">${property.title}</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i><span>${property.address}${property.city ? ', ' + property.city : ''}</span></p>
                <div class="flex">
                    <p><i class="fas fa-person"></i><span>Capacity: ${property.capacity}</span></p>
                    <p><i class="fas fa-peso-sign"></i><span>${parseFloat(property.price).toLocaleString()}</span></p>
                </div>
                <a href="view_property.php?id=${property.id}" class="btn">view property</a>
            </div>
        `;
    }

    updateFilterOptions(filters) {
        // Update room type options
        const roomTypeSelect = document.getElementById('roomType');
        if (roomTypeSelect && filters.room_types) {
            const currentValue = roomTypeSelect.value;
            roomTypeSelect.innerHTML = `
                <option value="">All Room Types</option>
                ${filters.room_types.map(type => `
                    <option value="${type}" ${type === currentValue ? 'selected' : ''}>
                        ${type}
                    </option>
                `).join('')}
            `;
        }

        // Update city options
        const citySelect = document.getElementById('city');
        if (citySelect && filters.cities) {
            const currentValue = citySelect.value;
            citySelect.innerHTML = `
                <option value="">All Cities</option>
                ${filters.cities.map(city => `
                    <option value="${city}" ${city === currentValue ? 'selected' : ''}>
                        ${city}
                    </option>
                `).join('')}
            `;
        }

        // Update price range
        if (filters.price_range) {
            const minPrice = document.getElementById('minPrice');
            const maxPrice = document.getElementById('maxPrice');
            if (minPrice && maxPrice) {
                minPrice.min = filters.price_range.min;
                minPrice.max = filters.price_range.max;
                maxPrice.min = filters.price_range.min;
                maxPrice.max = filters.price_range.max;

                if (!minPrice.value) minPrice.value = filters.price_range.min;
                if (!maxPrice.value) maxPrice.value = filters.price_range.max;
                
                this.updatePriceLabels();
            }
        }

        // Update capacity options
        const capacitySelect = document.getElementById('capacity');
        if (capacitySelect && filters.max_capacity) {
            const currentValue = capacitySelect.value;
            capacitySelect.innerHTML = `
                <option value="">Any Capacity</option>
                ${Array.from({length: filters.max_capacity}, (_, i) => i + 1).map(num => `
                    <option value="${num}" ${num.toString() === currentValue ? 'selected' : ''}>
                        ${num}+ People
                    </option>
                `).join('')}
            `;
        }
    }
}

// Initialize when the document is ready
document.addEventListener('DOMContentLoaded', () => {
    new PropertySearch();
});