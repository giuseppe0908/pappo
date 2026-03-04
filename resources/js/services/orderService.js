const { apiClient } = require('./apiClient');

const submitPayment = (payload) => apiClient.post('/orders/make/payment', payload).then((response) => response.data);

module.exports = {
    submitPayment,
};
