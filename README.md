# Laravel Event Management System

A Laravel 12 application for managing Events, Speakers, and Sessions with both REST API and Blade UI.

## Features

- Event management with speakers and sessions
- Speaker-Session assignment with validation
- REST API with JSON responses
- Blade UI with server-side validation
- Proper relationship constraints

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js & NPM (for assets)

### Setup Instructions

1. **Clone the repository**
```bash
git clone <repository-url>
cd event-management
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database in .env**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gpca_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations and database seeder**
```bash
php artisan migrate
php artisan db:seed
```

6. **Build assets**
```bash
npm run build
```

7. **Start the server**
```bash
php artisan serve
```

Access the application at: `http://localhost:8000`

## Database Schema

### Events
- id
- name
- description
- start_date
- end_date
- location

### Speakers
- id
- event_id (foreign key)
- name
- bio
- email

### Sessions
- id
- event_id (foreign key)
- title
- description
- start_time
- end_time

### Pivot: session_speaker
- session_id
- speaker_id

## Web Routes (Blade UI)

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Homepage (Events list) |
| GET | `/events` | List all events |
| GET | `/events/create` | Show create event form |
| POST | `/events` | Store new event |
| GET | `/events/{event}` | Show event details |
| GET | `/events/{event}/speakers/create` | Add speaker form |
| POST | `/events/{event}/speakers` | Store new speaker |
| GET | `/events/{event}/sessions/create` | Add session form |
| POST | `/events/{event}/sessions` | Store new session |
| GET | `/sessions/{session}/assign-speakers` | Assign speakers form |
| POST | `/sessions/{session}/assign-speakers` | Store speaker assignments |

## API Endpoints

### Events

**List all events**
```http
GET /api/events
```

**Get single event**
```http
GET /api/events/{id}
```

**Create event**
```http
POST /api/events
Content-Type: application/json

{
  "name": "Tech Conference 2024",
  "description": "Annual tech conference",
  "start_date": "2024-12-01",
  "end_date": "2024-12-03",
  "location": "San Francisco"
}
```

**Update event**
```http
PUT /api/events/{id}
Content-Type: application/json

{
  "name": "Updated Event Name"
}
```

**Delete event**
```http
DELETE /api/events/{id}
```

### Speakers

**List all speakers**
```http
GET /api/speakers
```

**Get speakers for an event**
```http
GET /api/events/{event_id}/speakers
```

**Create speaker**
```http
POST /api/events/{event_id}/speakers
Content-Type: application/json

{
  "name": "John Doe",
  "bio": "Software engineer with 10 years experience",
  "email": "john@example.com"
}
```

**Update speaker**
```http
PUT /api/speakers/{id}
Content-Type: application/json

{
  "name": "Jane Doe",
  "email": "jane@example.com"
}
```

**Delete speaker**
```http
DELETE /api/speakers/{id}
```

### Sessions

**List all sessions**
```http
GET /api/sessions
```

**Get sessions for an event**
```http
GET /api/events/{event_id}/sessions
```

**Create session**
```http
POST /api/events/{event_id}/sessions
Content-Type: application/json

{
  "title": "Introduction to Laravel",
  "description": "Learn Laravel basics",
  "start_time": "2024-12-01 10:00:00",
  "end_time": "2024-12-01 11:30:00"
}
```

**Update session**
```http
PUT /api/sessions/{id}
Content-Type: application/json

{
  "title": "Advanced Laravel Techniques"
}
```

**Delete session**
```http
DELETE /api/sessions/{id}
```

**Assign speakers to session**
```http
POST /api/sessions/{id}/assign-speakers
Content-Type: application/json

{
  "speaker_ids": [1, 2, 3]
}
```

**Remove speaker from session**
```http
DELETE /api/sessions/{session_id}/speakers/{speaker_id}
```

## Response Format

### Success Response
```json
{
  "success": true,
  "data": { },
  "message": "Operation successful"
}
```

### Validation Error (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "field_name": [
      "Error message here"
    ]
  }
}
```

### General Error
```json
{
  "success": false,
  "message": "Error message"
}
```

## Validation Rules

### Events
- name: required, string, max:255, unique
- description: nullable, string
- start_date: required, date
- end_date: required, date, after_or_equal:start_date
- location: required, string, max:255

### Speakers
- name: required, string, max:255, unique
- bio: nullable, string
- email: required, email, unique:speakers,email

### Sessions
- title: required, string, max:255
- description: nullable, string
- start_time: required, date
- end_time: required, date, after:start_time

### Speaker Assignment
- speaker_ids: required, array
- speaker_ids.*: exists:speakers,id
- Custom validation: All speakers must belong to the same event as the session

## Testing

Run the test suite:
```bash
php artisan test
```