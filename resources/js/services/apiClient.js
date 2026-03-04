const axiosClient = window.axios || require('axios');

const apiClient = axiosClient.create({
    baseURL: '/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        Accept: 'application/json',
    },
    timeout: 10000,
});

const normalizeApiError = (error) => {
    const fallbackMessage = 'Errore di rete, riprova tra qualche istante.';
    const responseData = error && error.response ? error.response.data : null;

    return {
        message: responseData && responseData.message ? responseData.message : fallbackMessage,
        status: error && error.response ? error.response.status : null,
        errors: responseData && responseData.errors ? responseData.errors : {},
    };
};

apiClient.interceptors.response.use(
    (response) => response,
    (error) => Promise.reject(normalizeApiError(error))
);

module.exports = {
    apiClient,
    normalizeApiError,
};
