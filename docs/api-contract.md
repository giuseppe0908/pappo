# API Contract (Backend <-> Frontend)

Base path: `/api`

## Response envelope

Per gli endpoint catalogo:

```json
{
  "data": [],
  "success": true
}
```

Per gli endpoint ordine/pagamento:

```json
{
  "data": {},
  "message": "string",
  "success": true
}
```

In caso di errore:

```json
{
  "message": "string",
  "success": false,
  "errors": {}
}
```

## GET /categories

- `200 OK`
- `data`: array di categorie

Categoria:

```json
{
  "id": 1,
  "name": "Pizza",
  "img": "./img/categories/pizza.png"
}
```

## GET /restaurants

- `200 OK`
- `data`: array di ristoranti

Ristorante:

```json
{
  "id": 1,
  "name": "Pizzeria Vesuvio",
  "description": "string",
  "slug": "pizzeria-vesuvio",
  "address": "string",
  "telephone_number": "string",
  "photo": "string",
  "categories": []
}
```

## GET /restaurants/{categoryId}

- `200 OK`
- `404 Not Found` se categoria assente
- `data`: array di ristoranti filtrati per categoria

## POST /orders

Crea ordine applicativo (usato da frontend checkout).

Request body:

```json
{
  "customer_name": "Mario",
  "customer_surname": "Rossi",
  "customer_address": "Via Roma 1",
  "customer_phone_number": "3331234567",
  "customer_email": "mario@example.com",
  "total": 29.9,
  "restaurant_id": 1,
  "food_ids": [3, 3, 7]
}
```

Note:

- `food_ids` puo contenere duplicati per rappresentare la quantita.
- tutti i `food_ids` devono appartenere allo stesso ristorante.

Response:

- `201 Created` con `data` ordine
- `422 Unprocessable Entity` su validazione/coerenza payload

## POST /orders/make/payment

Esegue il pagamento Braintree.

Request body:

```json
{
  "amount": 29.9,
  "payment_method_nonce": "nonce_from_client"
}
```

In alternativa a `payment_method_nonce` puo essere passato `token`.

Response:

- `200 OK` pagamento riuscito
- `422 Unprocessable Entity` pagamento rifiutato o input non valido
