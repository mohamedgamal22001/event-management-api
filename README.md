# 🎯 Event Management API

A RESTful API built with Laravel 11 for managing events, attendees, and automated reminders.

This project focuses on backend API development including authentication, scheduling, notifications, and rate limiting.

---

## 🚀 Project Overview

This API allows users to:

- Register & Login using Sanctum authentication
- Create, update, and delete events
- Join events as attendees
- Receive automated event reminders
- Handle background tasks using Laravel Scheduler
- Protect API using Rate Limiting (Throttling)

---

## 🛠 Tech Stack

- Laravel 11
- MySQL
- Laravel Sanctum (Authentication)
- Laravel Scheduler (Task Scheduling)
- Laravel Notifications (Email / System alerts)
- Rate Limiting (Throttle API Requests)

---

## 🔐 Authentication

This project uses **Laravel Sanctum** for API authentication.

### Flow:

1. User registers
2. User logs in
3. API returns token
4. Token is used in all protected requests

### Example:

```http
Authorization: Bearer YOUR_TOKEN
```

---

## 📡 API Endpoints

### Auth

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/register | Register user |
| POST | /api/login | Login user |
| POST | /api/logout | Logout user |

---

### Events

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/events | Get all events |
| GET | /api/events/{id} | Get single event |
| POST | /api/events | Create event |
| PUT | /api/events/{id} | Update event |
| DELETE | /api/events/{id} | Delete event |

---

## 👥 Attendees System

- Each event can have multiple attendees
- Each attendee belongs to a user
- Relationship: User → Attendee → Event

---

## ⏰ Scheduling System

The system automatically runs scheduled tasks:

- Send reminders before event start
- Notify attendees about upcoming events

Run scheduler locally:

```bash
php artisan schedule:work
```

---

## 📬 Notifications

Laravel Notifications are used to:

- Send event reminders
- Notify users about updates
- Send emails via Mail driver

---

## 🚦 Rate Limiting (Throttle)

To protect the API from abuse:

- Limit requests per minute per user/IP
- Applied on sensitive endpoints like:
  - Create Event
  - Delete Event

Example limit:
```
5 requests per minute
```

---

## 📦 Installation

```bash
git clone https://github.com/USERNAME/event-management-api.git

cd event-management-api

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan serve
```

---

## ⚙️ Environment Setup

Update `.env` file:

```
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🧪 Testing API

Use Postman or any API client:

- Import endpoints
- Add Authorization Bearer Token
- Test CRUD operations

---

## 📁 Project Structure

```
User
 ↓
Event
 ↓
Attendee
 ↓
Notification
 ↓
Scheduler
```

---

## 📌 Key Features Summary

✔ RESTful API Design  
✔ Secure Authentication (Sanctum)  
✔ Event Management System  
✔ Attendee Tracking  
✔ Automated Reminders  
✔ Background Scheduling  
✔ API Rate Limiting  

---

## 🚀 Future Improvements

- Queue system (Redis)
- Real-time notifications (WebSockets)
- Admin dashboard
- Event analytics
- Email templates upgrade

---

## 👨‍💻 Developer

Built with Laravel 11 for learning and real-world backend API practice.
