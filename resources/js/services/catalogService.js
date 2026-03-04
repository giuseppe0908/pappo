const { apiClient } = require('./apiClient');

const unwrapCollection = (response) => {
    if (response && response.data && Array.isArray(response.data.data)) {
        return response.data.data;
    }

    return [];
};

const fetchCategories = () => apiClient.get('/categories').then(unwrapCollection);

const fetchRestaurants = () => apiClient.get('/restaurants').then(unwrapCollection);

const fetchRestaurantsByCategory = (categoryId) =>
    apiClient.get(`/restaurants/${categoryId}`).then(unwrapCollection);

module.exports = {
    fetchCategories,
    fetchRestaurants,
    fetchRestaurantsByCategory,
};
