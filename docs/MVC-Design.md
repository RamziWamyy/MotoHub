# MotoHub Malta - Initial MVC design Document

    **Author:** Ramzi Ammosh Libjan
    **Version:** 1.0
    **Date:** 30/12/2026
    **Framework:** Laravel
    **Project:** Motorcycle Dealership Managment System

--

## 1. Project Overview

    MotoHub Malta is a web-based motorcycle dealeraship application designed to allow custoomsers to browse motorcycles, view detailed specifications,
    compared motorcycles, submit purchase enquires, and request test rides.

    The application will also provide a dealeship managment interface for maintaing motorcycle inventory, manufacturers, categories, customer enqurieies and test ride bookings.

    The app will be delveoped using Laravel, following the MVC architectural pattern. Bootstrap and Blade will be used to develop a responsive and reusable frontend interface.

## 2. Project objectives 

    - Develop an original and responive motorcycle dealership website.
    
    - Implement the MVC architectural pattern using Laravel.

    - Develop reusable frontend layouts and Blade components.

    - Implement a relational DB using Eloquent ORM.

    - Provide CRUD functionality for dealership inventory.

    - Implement motorcycle filtering and sorting.

    - Allow customers to submit purchase enquries and test ride requests.

    - Implement appropratie validation and security mechanisms.

    - Develop an advanceed motorcycle comprasion feature.

    - Maintain a public Github repo with meaningful commits and approrpatite features branches.

    - Follow good coding principles and maintable software arthciturre.

## 3. Functional Requiremnts 

### 3.1 Customer Features

    - View the Dealership homepage.
    - Browse available motorcycles.
    - View motorcycle specifications and photographs.
    - Browse motorcycles by manufacturer.
    - Filter motorcycles by manufacturer.
    - Filter motorcycles by category.
    - Filter motorcycles by price.
    - Filter motorcycles by engine capacity.
    - Filter motorcycles by license comptatiblity.
    - Sort motorcycles by price and engine capacity.
    - Compare multiple motorcycles.
    - Submit purchase enquries.
    - Request test rides.
    - View delarship contact Info.

### 3.2 Dealrship Managment Features

    - View the managment dashboard.
    - Create, view, update and delete motorcycles.
    - Create, view, update and delete manufacturers.
    - Create, view, update and delete categories.
    - Upload and manage motorcycles images.
    - Manage motorcycle stock quantities.
    - Manage motorcycle avaiaibliity.
    - Select featured motorcycles.
    - View and manage purchase enquries.
    - View and manage test ride requests.

## 4. Non-Functional Requriemnts


### 4.1 Usability

    The app shall provide a user-friendly and consistent interface using Bootstrap.

### 4.2 Responsivness 

    The app shall support desktop, tablet and mobile devices.

### 4.3 Maintainbility 

    The app shall follow Laravel conventions and use reusable components, layouts and well-organised code.

### 4.4 Security

    The app shall implement server-side validation, CSRF protection, safe DB queries and escaped user-generated content.


### 4.5 Data Integrity

    The DB shall use PKS, FKS and approropatie constraints to maintain consitsent and valid data.

### 4.6 Performance 

    The app shall use efficent Eloquent Queries, pagination and appropraite loading of relationships.

### 4.7 Search Engine Optimisation

    Public pages shall use decribtive URLs, meaningful page titles and semantic HTML.

### 4.8 Version Control

    The project shall use GIT and GitHub to maintain a progressive development history.


## 5. MVC Architecture

    The app will follow the MVC architectural pattern to achieve seperation of concers and maintainable code.

### 5.1 Model

    The Model layer will represent app data and handle db interactions using Laravel's Eloquent ORM.

    Models will also define relatioships between DB entities.

### 5.2 View

    The View layer will be responsible for presetnting info to the user.

    Laravel Blade and Bootsrap will be used to develop responsive pages, resuable layouts and compoennts.

    Views wil not directly perform DB quries or contain complexc business logic.

### 5.3 Controller

    The Controller layer will handle incoming reqeusts, coordinate interfactions with models and return
    appropratie views or responses.

    Controllers will seperate request-handling logic from the user interface and data persistence.

### 5.4 Architecture Diagram

```mermaid
flowchart TD
    A[User / Browser] -->|HTTP Request| B[Laravel Routes]
    B --> C[Controller]
    C -->|Query| D[Model - Eloquent ORM]
    D <-->|SQL| E[(Database)]
    D -->|Return Data| C
    C -->|Pass Data| F[Blade View]
    G[Master Layout and Components] --> F
    F -->|HTML Response| A
```

## 6. Controller Responsibilities and Actions

Controllers will be separated according to their
responsibilities. Public-facing controllers will
handle customer requests, while management controllers
will handle dealership administration.

### 6.1 Public Controllers

| Controller | Responsibility | Actions |
| --- | --- | --- |
| HomeController | Display homepage and featured motorcycles | index |
| MotorcycleController | Display and browse motorcycles | index, show |
| ManufacturerController | Display motorcycle manufacturers | index, show |
| PageController | Display static pages | about, contact |
| ComparisonController | Compare motorcycles | index |
| EnquiryController | Handle purchase enquiries | create, store |
| TestRideController | Handle test ride requests | create, store |

### 6.2 Management Controllers

| Controller | Responsibility | Actions |
| --- | --- | --- |
| DashboardController | Display management statistics | index |
| MotorcycleController | Manage motorcycle inventory | index, show, create, store, edit, update, destroy |
| ManufacturerController | Manage manufacturers | index, show, create, store, edit, update, destroy |
| CategoryController | Manage motorcycle categories | index, show, create, store, edit, update, destroy |
| EnquiryController | Manage purchase enquiries | index, show, update |
| TestRideController | Manage test ride requests | index, show, update |

Management controllers will be placed within a
dedicated Management namespace to separate public
functionality from administrative functionality.

This separation follows the Single Responsibility
Principle and improves maintainability.

## 7. Route Design

The application will use descriptive and SEO-friendly
URLs. Named routes will be used to generate internal
links and redirects.

### 7.1 Public Routes

| HTTP Method | URL | Controller Action |
| --- | --- | --- |
| GET | / | HomeController@index |
| GET | /motorcycles | MotorcycleController@index |
| GET | /motorcycles/{slug} | MotorcycleController@show |
| GET | /manufacturers | ManufacturerController@index |
| GET | /manufacturers/{slug} | ManufacturerController@show |
| GET | /compare | ComparisonController@index |
| GET | /about | PageController@about |
| GET | /contact | PageController@contact |
| GET | /motorcycles/{slug}/enquiry | EnquiryController@create |
| POST | /motorcycles/{slug}/enquiry | EnquiryController@store |
| GET | /motorcycles/{slug}/test-ride | TestRideController@create |
| POST | /motorcycles/{slug}/test-ride | TestRideController@store |

### 7.2 Management Motorcycle Routes

| HTTP Method | URL | Controller Action |
| --- | --- | --- |
| GET | /management/motorcycles | index |
| GET | /management/motorcycles/create | create |
| POST | /management/motorcycles | store |
| GET | /management/motorcycles/{id} | show |
| GET | /management/motorcycles/{id}/edit | edit |
| PUT/PATCH | /management/motorcycles/{id} | update |
| DELETE | /management/motorcycles/{id} | destroy |

The same resource routing conventions will be used
for manufacturer and category management.

### 7.3 URL Design Decisions

Motorcycle detail pages will use descriptive slugs
instead of numerical identifiers.

Example:

/motorcycles/honda-cbr500r

This improves URL readability and search engine
optimisation.

Filtering and sorting will use query parameters.

Example:

/motorcycles?manufacturer=honda&sort=price_asc

## 8. Initial View Mockups

### 8.1 Homepage

```text
+------------------------------------------------------+
| MotoHub | Home | Motorcycles | Brands | Contact      |
+------------------------------------------------------+
|                                                      |
|             FIND YOUR NEXT RIDE                      |
|              [Motorcycle Image]                      |
|             [Browse Motorcycles]                     |
|                                                      |
+------------------------------------------------------+
|                 Explore Categories                   |
|      Sport        Naked        Adventure             |
+------------------------------------------------------+
|                 Featured Motorcycles                 |
|   [Motorcycle]    [Motorcycle]    [Motorcycle]        |
|   [Details]       [Details]       [Details]           |
+------------------------------------------------------+
|                       Footer                         |
+------------------------------------------------------+
```

### 8.2 Motorcycle Catalogue

```text
+------------------------------------------------------+
|                     Navigation                       |
+------------------------------------------------------+
| Filters          | Motorcycles          [Sort By]     |
|                  |                                   |
| Manufacturer     | [Motorcycle]    [Motorcycle]      |
| Category         | [Price]         [Price]           |
| Licence          | [Details]       [Details]         |
| Price            |                                   |
| Engine Capacity  | [Motorcycle]    [Motorcycle]      |
|                  | [Price]         [Price]           |
| [Apply Filters]  | [Details]       [Details]         |
+------------------------------------------------------+
|                      Pagination                      |
+------------------------------------------------------+
|                        Footer                        |
+------------------------------------------------------+
```

### 8.3 Motorcycle Details

```text
+------------------------------------------------------+
|                     Navigation                       |
+------------------------------------------------------+
|                       Motorcycle Name                |
| [Motorcycle Image]    Manufacturer                   |
|                       Price                          |
| [Additional Images]   Stock Availability             |
|                       [Purchase Enquiry]             |
|                       [Request Test Ride]            |
+------------------------------------------------------+
|                   Specifications                     |
| Engine Capacity | Power | Weight | Licence           |
+------------------------------------------------------+
|                     Description                      |
+------------------------------------------------------+
|                        Footer                        |
+------------------------------------------------------+
```

### 8.4 Management Interface

```text
+------------------------------------------------------+
| MotoHub Management               [View Website]      |
+------------------------------------------------------+
| Dashboard      | Motorcycle Inventory                |
| Motorcycles    |                      [Add New]      |
| Manufacturers  |-------------------------------------|
| Categories     | Name | Brand | Price | Actions      |
| Enquiries      | CBR  | Honda | 7000  | Edit Delete  |
| Test Rides     | RS   | Aprilia| 6500 | Edit Delete  |
+------------------------------------------------------+
```

### 8.5 Mockup to Blade View Mapping

| Mockup | Blade View |
| --- | --- |
| Homepage | home.blade.php |
| Motorcycle Catalogue | motorcycles/index.blade.php |
| Motorcycle Details | motorcycles/show.blade.php |
| Management Interface | management/motorcycles/index.blade.php |

## 9. Blade Layouts and Reusable Components

The application will use Blade template inheritance
to maintain a consistent interface and reduce
code duplication.

### 9.1 Master Layouts

| Layout | Responsibility |
| --- | --- |
| layouts/app.blade.php | Public website master layout |
| layouts/management.blade.php | Management master layout |

The master layouts will use @yield to define
content placeholders.

Individual views will use @extends and @section
to inherit and populate the master layout.

### 9.2 Reusable Components

| Component | Responsibility |
| --- | --- |
| navbar.blade.php | Public navigation |
| footer.blade.php | Shared footer |
| motorcycle-card.blade.php | Display motorcycle summaries |
| category-card.blade.php | Display motorcycle categories |
| alert.blade.php | Display success and error messages |

Reusable partial views will also be used for
motorcycle forms and catalogue filtering to
avoid unnecessary code duplication.


## 10. Preliminary Database Design

The application will use a relational database
managed through Laravel's Eloquent ORM.

### 10.1 Proposed Database Tables

| Table | Responsibility |
| --- | --- |
| manufacturers | Store motorcycle manufacturers |
| categories | Store motorcycle categories |
| motorcycles | Store motorcycle details and inventory |
| motorcycle_images | Store motorcycle image paths |
| licence_categories | Store motorcycle licence classifications |
| licence_category_motorcycle | Store licence compatibility relationships |
| enquiries | Store customer purchase enquiries |
| test_ride_bookings | Store test ride requests |

### 10.2 Preliminary Relationship Diagram

```mermaid
erDiagram
    MANUFACTURERS ||--o{ MOTORCYCLES : supplies
    CATEGORIES ||--o{ MOTORCYCLES : classifies
    MOTORCYCLES ||--o{ MOTORCYCLE_IMAGES : contains
    MOTORCYCLES ||--o{ ENQUIRIES : receives
    MOTORCYCLES ||--o{ TEST_RIDE_BOOKINGS : receives
    MOTORCYCLES ||--o{ LICENCE_CATEGORY_MOTORCYCLE : has
    LICENCE_CATEGORIES ||--o{ LICENCE_CATEGORY_MOTORCYCLE : contains
```

Detailed database fields, primary keys, foreign keys
and constraints will be defined during Task 2.

## 11. Architectural Decisions

### Laravel

Laravel was selected because it provides built-in
routing, MVC architecture, validation, security
features and database integration.

### Blade

Blade was selected to support server-rendered views,
template inheritance and reusable frontend components.

### Bootstrap

Bootstrap was selected to provide a responsive and
consistent frontend interface.

### Eloquent ORM

Eloquent will simplify database interactions and
provide object-oriented relationship management.

### MySQL

MySQL will be used to store relational application
data and maintain referential integrity.

### Separation of Concerns

Models, views and controllers will have distinct
responsibilities. Public and management controllers
will also be separated to improve code organisation.

### Authentication

Authentication will not be implemented because it
is excluded from the assessment requirements.
The management interface will be used for local
demonstration purposes.


## 12. Git and Branching Strategy

The application will be maintained in a public
GitHub repository.

Meaningful commits will be created throughout
development to document the implementation process.

Feature branches will be used to develop
individual areas of functionality.

| Branch | Purpose |
| --- | --- |
| main | Stable application |
| feature/blade-layout | Bootstrap and Blade layouts |
| feature/public-interface | Public-facing website |
| feature/database | Migrations and Eloquent models |
| feature/crud | CRUD functionality |
| feature/validation | Validation and security |
| feature/comparison | Motorcycle comparison feature |

Changes will be merged into the main branch after
implementation and testing.

Sensitive configuration files, credentials and
unnecessary dependencies will not be committed.