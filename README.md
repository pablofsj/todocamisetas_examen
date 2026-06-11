# TodoCamisetas API

## Descripción

TodoCamisetas es una API RESTful desarrollada para gestionar el inventario y la relación con clientes B2B de una empresa mayorista especializada en camisetas de fútbol nacionales e internacionales.

La aplicación permite administrar camisetas, clientes y tallas, además de calcular dinámicamente el precio final de una camiseta según las condiciones comerciales del cliente consultante.

---

## Tecnologías Utilizadas

* PHP 8.4
* Laravel 12
* MySQL 8
* Docker
* Nginx
* Swagger (L5-Swagger)
* Postman

---

## Arquitectura del Proyecto

```txt
todocamisetas/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── ClienteController.php
│   │       ├── CamisetaController.php
│   │       ├── TallaController.php
│   │       └── SwaggerController.php
│   │
│   └── Models/
│       ├── Cliente.php
│       ├── Camiseta.php
│       └── Talla.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── docker/
│   ├── nginx/
│   └── php/
│
└── public/
```

---

## Modelo de Datos

### Clientes

* id
* nombre_comercial
* rut_comercial
* direccion
* categoria
* contacto_nombre
* contacto_correo
* porcentaje_oferta

### Camisetas

* id
* titulo
* club
* pais
* tipo
* color
* precio
* precio_oferta
* detalles
* sku

### Tallas

* id
* nombre

### Relaciones

#### cliente_camiseta

* cliente_id
* camiseta_id

#### camiseta_talla

* camiseta_id
* talla_id

---

## Relaciones

* Cliente N:M Camiseta
* Camiseta N:M Talla

---

## Instalación

### Clonar repositorio

```bash
git clone https://github.com/pablofsj/todocamisetas_examen.git
cd todocamisetas
```

### Configurar variables de entorno

```bash
cp .env.example .env
```

### Levantar contenedores

```bash
docker compose up -d --build
```

### Instalar dependencias

```bash
docker exec -it todocamisetas_app composer install
```

### Generar APP_KEY

```bash
docker exec -it todocamisetas_app php artisan key:generate
```

### Ejecutar migraciones y seeders

```bash
docker exec -it todocamisetas_app php artisan migrate:fresh --seed
```

---

## Acceso

### Aplicación

```txt
http://localhost:8000
```

### Swagger

```txt
http://localhost:8000/api/documentation
```

---

## Seeders Incluidos

### Clientes

* 90minutos (Preferencial)
* tdeportes (Regular)

### Tallas

* S
* M
* L
* XL

### Camisetas

* Camiseta Local 2025 – Selección Chilena
* Camiseta Visita 2025 – Colo Colo

---

## Endpoints Principales

### Clientes

| Método | Endpoint                     |
| ------ | ---------------------------- |
| GET    | /api/clientes                |
| POST   | /api/clientes                |
| GET    | /api/clientes/{id}           |
| PUT    | /api/clientes/{id}           |
| DELETE | /api/clientes/{id}           |
| GET    | /api/clientes/{id}/camisetas |
| POST   | /api/clientes/{id}/camisetas |

### Camisetas

| Método | Endpoint                         |
| ------ | -------------------------------- |
| GET    | /api/camisetas                   |
| POST   | /api/camisetas                   |
| GET    | /api/camisetas/{id}              |
| PUT    | /api/camisetas/{id}              |
| DELETE | /api/camisetas/{id}              |
| GET    | /api/camisetas/{id}/precio-final |
| POST   | /api/camisetas/{id}/tallas       |

### Tallas

| Método | Endpoint         |
| ------ | ---------------- |
| GET    | /api/tallas      |
| POST   | /api/tallas      |
| GET    | /api/tallas/{id} |
| PUT    | /api/tallas/{id} |
| DELETE | /api/tallas/{id} |

---

## Regla de Negocio: Precio Final

La API calcula dinámicamente el precio final de una camiseta según la categoría del cliente.

### Cliente Preferencial

Si el cliente pertenece a la categoría:

```txt
Preferencial
```

y la camiseta posee:

```txt
precio_oferta
```

entonces:

```txt
precio_final = precio_oferta
```

### Cliente Regular

Si el cliente pertenece a la categoría:

```txt
Regular
```

o la camiseta no posee oferta:

```txt
precio_final = precio
```

---

## Ejemplo

### Request de camiseta cliente preferencial

```http
GET /api/camisetas/1/precio-final?cliente_id=1
```

### Response

```json
{
    "camiseta_id": 1,
    "titulo": "Camiseta Local 2025 - Selección Chilena",
    "cliente_id": 1,
    "cliente": "90minutos",
    "categoria_cliente": "Preferencial",
    "precio_base": 94990,
    "precio_oferta": 39990,
    "precio_final": 39990
}
```

---

## Colección Postman

Se incluye el archivo `TodoCamisetas.postman_collection.json` con todos los endpoints listos para importar y probar.

Los datos de prueba de la colección son distintos a los seeders para evitar colisiones:

| Recurso   | Seeders                                       | Colección Postman                                    |
| --------- | --------------------------------------------- | ---------------------------------------------------- |
| Clientes  | 90minutos (Preferencial), tdeportes (Regular) | casadelhincha (Preferencial), lamanodedios (Regular) |
| Camisetas | Selección Chilena, Colo Colo                  | PSG (id 3 tras ejecutar seeders)             |
| Tallas    | S, M, L, XL                                   | XXL (id 5), XS (id 6)                               |
---

### Capturas de Postman con la estructura de endpoints y muestras de algunas peticiones GET con sus respuestas respectivas

#### {{base_url}} = http://localhost:8000/api

<img width="1362" height="681" alt="Captura de pantalla 2026-06-11 144355" src="https://github.com/user-attachments/assets/0d6130d9-9a98-49e4-8d13-fc653419e7c7" />
<img width="1349" height="831" alt="Captura de pantalla 2026-06-11 144605" src="https://github.com/user-attachments/assets/b8b7c433-e99d-4bae-8431-f1f4dcc73c4f" />
<img width="1359" height="786" alt="Captura de pantalla 2026-06-11 144506" src="https://github.com/user-attachments/assets/ff6e0fef-64c9-45e2-b0a1-7497c87a8c2f" />
<img width="1364" height="809" alt="Captura de pantalla 2026-06-11 144433" src="https://github.com/user-attachments/assets/b62befdc-67c9-4b80-8c1a-c8c3ee955e57" />






