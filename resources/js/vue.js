const {
    fetchCategories,
    fetchRestaurants,
    fetchRestaurantsByCategory,
} = require('./services/catalogService');

Vue.config.devtools = true;

if (document.getElementById('root')) {
    new Vue({
        el: '#root',
        data: {
            categories: [],
            restaurants: [],
            categoryIndex: '',
            quantity: 1,
            carrello: [],
            customer_name: '',
            customer_surname: '',
            customer_address: '',
            customer_phone_number: '',
            customer_email: '',
            total: 0,
            scompari: true,
            loadingCatalog: false,
            loadingRestaurants: false,
            catalogError: null,
        },
        computed: {
            carrelloTotale() {
                const somma = this.carrello.reduce((accumulator, item) => {
                    return accumulator + (Number(item.price) * Number(item.quantity));
                }, 0);

                this.total = Number(somma.toFixed(2));
                return this.total.toFixed(2);
            },
        },
        mounted() {
            this.restoreCart();
            this.loadCatalog();
        },
        methods: {
            restoreCart() {
                const cartFromStorage = localStorage.getItem('carrello');

                if (!cartFromStorage) {
                    this.carrello = [];
                    return;
                }

                try {
                    const parsedCart = JSON.parse(cartFromStorage);
                    this.carrello = Array.isArray(parsedCart) ? parsedCart : [];
                } catch (error) {
                    this.carrello = [];
                }
            },
            persistCart() {
                if (this.carrello.length === 0) {
                    localStorage.removeItem('carrello');
                    return;
                }

                localStorage.setItem('carrello', JSON.stringify(this.carrello));
            },
            async loadCatalog() {
                this.loadingCatalog = true;
                this.catalogError = null;

                try {
                    const [categories, restaurants] = await Promise.all([
                        fetchCategories(),
                        fetchRestaurants(),
                    ]);

                    this.categories = categories;
                    this.restaurants = restaurants;
                } catch (error) {
                    this.catalogError = error.message || 'Impossibile caricare il catalogo.';
                } finally {
                    this.loadingCatalog = false;
                }
            },
            async restaurantByCategory(categoryId) {
                this.categoryIndex = categoryId;
                this.loadingRestaurants = true;
                this.catalogError = null;

                try {
                    this.restaurants = await fetchRestaurantsByCategory(categoryId);
                } catch (error) {
                    this.catalogError = error.message || 'Impossibile filtrare i ristoranti.';
                } finally {
                    this.loadingRestaurants = false;
                }
            },
            async allRestaurants() {
                this.categoryIndex = '';
                this.loadingRestaurants = true;
                this.catalogError = null;

                try {
                    this.restaurants = await fetchRestaurants();
                } catch (error) {
                    this.catalogError = error.message || 'Impossibile caricare i ristoranti.';
                } finally {
                    this.loadingRestaurants = false;
                }
            },
            addCart(food, quantity = 1) {
                const foundItem = this.carrello.find((item) => item.id === food.id);

                if (foundItem) {
                    foundItem.quantity += 1;
                    this.persistCart();
                    return;
                }

                this.carrello.push({
                    ...food,
                    quantity,
                });
                this.persistCart();
            },
            aggiungi(foodId) {
                const foundItem = this.carrello.find((item) => item.id === foodId);
                if (!foundItem) {
                    return;
                }

                foundItem.quantity += 1;
                this.persistCart();
            },
            meno(foodId) {
                const foundIndex = this.carrello.findIndex((item) => item.id === foodId);

                if (foundIndex < 0) {
                    return;
                }

                const item = this.carrello[foundIndex];
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    this.carrello.splice(foundIndex, 1);
                }

                this.persistCart();
            },
            svuota() {
                this.carrello = [];
                this.persistCart();
            },
            cancellaItem(foodId) {
                this.carrello = this.carrello.filter((item) => item.id !== foodId);
                this.persistCart();
            },
            salvataggio() {
                this.scompari = false;
            },
        },
    });
}
