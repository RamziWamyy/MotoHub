# MotoHub Malta - Initial Database Design

**Author:** Ramzi Ammosh

**Version:** 1.0

**Framework:** Laravel 10

**Database:** MySQL

---

## 1. Database Overview

The MotoHub Malta application will use a relational
database to store and manage motorcycle inventory,
manufacturers, categories, motorcycle images,
licence compatibility, customer enquiries and
test ride bookings.

Laravel's Eloquent ORM will be used to interact
with the database and establish relationships
between application models.

The database will be designed to reduce data
duplication, maintain referential integrity and
support future application functionality.

Authentication is excluded from the assessment
requirements.

## 2. Database Entities

### 2.1 Manufacturers

Stores information about motorcycle manufacturers.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| name | VARCHAR(100) | Required, Unique |
| slug | VARCHAR(150) | Required, Unique |
| description | TEXT | Nullable |
| logo_path | VARCHAR(255) | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 2.2 Categories

Stores motorcycle classifications.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| name | VARCHAR(100) | Required, Unique |
| slug | VARCHAR(150) | Required, Unique |
| description | TEXT | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 2.3 Motorcycles

Stores motorcycle listings, specifications and stock.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| manufacturer_id | BIGINT UNSIGNED | Foreign Key |
| category_id | BIGINT UNSIGNED | Foreign Key |
| name | VARCHAR(150) | Required |
| slug | VARCHAR(200) | Required, Unique |
| description | TEXT | Required |
| model_year | SMALLINT UNSIGNED | Required |
| price | DECIMAL(10,2) | Required |
| engine_cc | INT UNSIGNED | Required |
| power_kw | DECIMAL(6,2) | Required |
| weight_kg | DECIMAL(6,2) | Required |
| stock_quantity | INT UNSIGNED | Default 0 |
| is_featured | BOOLEAN | Default False |
| is_active | BOOLEAN | Default True |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 2.4 Motorcycle Images

Stores image paths associated with motorcycles.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| motorcycle_id | BIGINT UNSIGNED | Foreign Key |
| path | VARCHAR(255) | Required |
| alt_text | VARCHAR(255) | Nullable |
| sort_order | INT UNSIGNED | Default 0 |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Each motorcycle can contain multiple images.
The combination of motorcycle_id and sort_order
must be unique.

The first image in the display order will be used
as the main motorcycle photograph.

### 2.5 Licence Categories

Stores motorcycle driving licence classifications.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| code | VARCHAR(10) | Required, Unique |
| name | VARCHAR(100) | Required |
| description | TEXT | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 2.6 Licence Category Motorcycle

Pivot table connecting motorcycles and licence
categories.

| Field | Data Type | Constraints |
| --- | --- | --- |
| motorcycle_id | BIGINT UNSIGNED | Foreign Key |
| licence_category_id | BIGINT UNSIGNED | Foreign Key |

The combination of motorcycle_id and
licence_category_id will form a composite
primary key, preventing duplicate relationships.

### 2.7 Enquiries

Stores customer enquiries regarding motorcycles.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| motorcycle_id | BIGINT UNSIGNED | Foreign Key |
| customer_name | VARCHAR(150) | Required |
| email | VARCHAR(254) | Required |
| phone | VARCHAR(30) | Nullable |
| message | TEXT | Required |
| status | VARCHAR(30) | Default Pending |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Available statuses:

- Pending
- Contacted
- Resolved

### 2.8 Test Ride Bookings

Stores customer requests for motorcycle test rides.

| Field | Data Type | Constraints |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Primary Key |
| motorcycle_id | BIGINT UNSIGNED | Foreign Key |
| customer_name | VARCHAR(150) | Required |
| email | VARCHAR(254) | Required |
| phone | VARCHAR(30) | Required |
| requested_at | DATETIME | Required |
| status | VARCHAR(30) | Default Pending |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Available statuses:

- Pending
- Confirmed
- Cancelled
- Completed


## 3. Database Relationships

### 3.1 Manufacturer and Motorcycle

Relationship: One-to-Many

A manufacturer can supply multiple motorcycles.
Each motorcycle belongs to one manufacturer.

### 3.2 Category and Motorcycle

Relationship: One-to-Many

A category can contain multiple motorcycles.
Each motorcycle belongs to one category.

### 3.3 Motorcycle and Motorcycle Image

Relationship: One-to-Many

A motorcycle can have multiple photographs.
Each photograph belongs to one motorcycle.

### 3.4 Motorcycle and Enquiry

Relationship: One-to-Many

A motorcycle can receive multiple enquiries.
Each enquiry belongs to one motorcycle.

### 3.5 Motorcycle and Test Ride Booking

Relationship: One-to-Many

A motorcycle can receive multiple test ride requests.
Each request belongs to one motorcycle.

### 3.6 Motorcycle and Licence Category

Relationship: Many-to-Many

A motorcycle can be compatible with multiple licence
categories. A licence category can be associated
with multiple motorcycles.

This relationship will be implemented using the
licence_category_motorcycle pivot table.

Licence compatibility will initially be maintained
manually by the dealership.


## 4. Entity Relationship Diagram

```mermaid
erDiagram
    MANUFACTURERS {
        bigint id PK
        varchar name UK
        varchar slug UK
        text description
        varchar logo_path
    }

    CATEGORIES {
        bigint id PK
        varchar name UK
        varchar slug UK
        text description
    }

    MOTORCYCLES {
        bigint id PK
        bigint manufacturer_id FK
        bigint category_id FK
        varchar name
        varchar slug UK
        text description
        smallint model_year
        decimal price
        int engine_cc
        decimal power_kw
        decimal weight_kg
        int stock_quantity
        boolean is_featured
        boolean is_active
    }

    MOTORCYCLE_IMAGES {
        bigint id PK
        bigint motorcycle_id FK
        varchar path
        varchar alt_text
        int sort_order
    }

    LICENCE_CATEGORIES {
        bigint id PK
        varchar code UK
        varchar name
        text description
    }

    LICENCE_CATEGORY_MOTORCYCLE {
        bigint motorcycle_id PK, FK
        bigint licence_category_id PK, FK
    }

    ENQUIRIES {
        bigint id PK
        bigint motorcycle_id FK
        varchar customer_name
        varchar email
        varchar phone
        text message
        varchar status
    }

    TEST_RIDE_BOOKINGS {
        bigint id PK
        bigint motorcycle_id FK
        varchar customer_name
        varchar email
        varchar phone
        datetime requested_at
        varchar status
    }

    MANUFACTURERS ||--o{ MOTORCYCLES : supplies
    CATEGORIES ||--o{ MOTORCYCLES : classifies
    MOTORCYCLES ||--o{ MOTORCYCLE_IMAGES : contains
    MOTORCYCLES ||--o{ ENQUIRIES : receives
    MOTORCYCLES ||--o{ TEST_RIDE_BOOKINGS : receives
    MOTORCYCLES ||--o{ LICENCE_CATEGORY_MOTORCYCLE : has
    LICENCE_CATEGORIES ||--o{ LICENCE_CATEGORY_MOTORCYCLE : maps
```

Standard created_at and updated_at timestamps have
been omitted from the diagram for readability.


## 5. Eloquent Models

| Model | Table | Relationship Methods |
| --- | --- | --- |
| Manufacturer | manufacturers | motorcycles() |
| Category | categories | motorcycles() |
| Motorcycle | motorcycles | manufacturer(), category(), images(), licenceCategories(), enquiries(), testRideBookings() |
| MotorcycleImage | motorcycle_images | motorcycle() |
| LicenceCategory | licence_categories | motorcycles() |
| Enquiry | enquiries | motorcycle() |
| TestRideBooking | test_ride_bookings | motorcycle() |

The pivot table does not require a separate model.

The application will use the following Eloquent
relationship methods:

- hasMany()
- belongsTo()
- belongsToMany()

Eager loading will be used where appropriate to
reduce unnecessary database queries.

## 6. Technical Justification

### 6.1 Normalisation

Manufacturers and categories are stored in separate
tables to reduce data duplication.

Foreign keys will connect motorcycles to their
corresponding manufacturer and category.

### 6.2 Referential Integrity

Foreign key constraints will prevent records from
referencing nonexistent entities.

### 6.3 Deletion Rules

Manufacturers and categories associated with
motorcycles cannot be deleted until their
motorcycles are reassigned or removed.

Deleting a motorcycle will cascade to its image
records and licence compatibility pivot records.

Motorcycles with existing enquiries or test ride
bookings will be protected against permanent
deletion to preserve historical information.
They can instead be marked as inactive.

### 6.4 Monetary Values

Motorcycle prices will be stored using DECIMAL
instead of FLOAT to maintain monetary precision.

### 6.5 Image Storage

Motorcycle photographs will be stored on the
filesystem rather than as binary database data.

The database will store their relative file paths.

### 6.6 URL Slugs

Unique slugs will be used to generate descriptive
and SEO-friendly URLs.

### 6.7 Data Validation and Indexing

Foreign keys and unique fields will be indexed.

Application validation will enforce non-negative
prices and stock quantities, positive specifications,
valid request statuses and other business rules.

### 6.8 Scalability

The database structure supports future functionality
such as inventory management, advanced filtering,
motorcycle comparisons and customer requests.

### 6.9 Database Seeding

Laravel database seeders will populate the database
with demonstration manufacturers, categories,
motorcycles, images and licence categories.

No real customer personal information will be
included in the public repository.