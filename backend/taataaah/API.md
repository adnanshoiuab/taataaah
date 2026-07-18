# Taataaah API Documentation

**Base URL:** `http://localhost:8000/api`

**Authentication:** Sanctum token-based (Bearer token in `Authorization` header).

**Content-Type:** All request bodies must be `application/json`.

---

## Table of Contents

1. [Ping](#1-ping)
2. [Register](#2-register)
3. [Login](#3-login)
4. [Logout](#4-logout)
5. [Get Current User](#5-get-current-user)
6. [List Children](#6-list-children)
7. [Create Child](#7-create-child)
8. [Get Child](#8-get-child)
9. [Update Child](#9-update-child)
10. [Delete Child](#10-delete-child)
11. [Get Child Skill Stats](#11-get-child-skill-stats)
12. [List Child Sessions](#12-list-child-sessions)
13. [Create Child Session](#13-create-child-session)
14. [Create Exercise Attempt](#14-create-exercise-attempt)
15. [List Story Attempts](#15-list-story-attempts)
16. [Create Story Attempt](#16-create-story-attempt)
17. [List Child Missions](#17-list-child-missions)
18. [Get Today's Missions](#18-get-todays-missions)
19. [Complete Mission](#19-complete-mission)
20. [List Avatars](#20-list-avatars)
21. [List Learning Modules](#21-list-learning-modules)
22. [Get Learning Module](#22-get-learning-module)
23. [List Exercise Categories](#23-list-exercise-categories)
24. [List Exercises](#24-list-exercises)
25. [Get Exercise](#25-get-exercise)
26. [List Letters](#26-list-letters)
27. [List Letter Groups](#27-list-letter-groups)
28. [List Vocabulary Words](#28-list-vocabulary-words)
29. [List Stories](#29-list-stories)
30. [Get Story](#30-get-story)

---

## Error Responses

All errors follow a consistent format:

```json
{
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

Common HTTP status codes:
- `401` — Unauthenticated (missing or invalid token)
- `403` — Forbidden (resource belongs to another user)
- `404` — Not Found
- `409` — Conflict (duplicate action)
- `422` — Unprocessable Entity (validation or business logic error)
- `500` — Server Error

---

## 1. Ping

Health check endpoint.

```
GET /api/ping
```

**Authentication:** No

**Response:**

```json
// Status: 200
{
  "pong": true
}
```

**Example:**

```bash
curl http://localhost:8000/api/ping
```

```json
{
  "pong": true
}
```

---

## 2. Register

Create a new user account and return an auth token.

```
POST /api/register
```

**Authentication:** No

**Request Body:**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `name` | string | Yes | `required`, `string`, `max:255` |
| `email` | string | Yes | `required`, `email`, `unique:users,email` |
| `password` | string | Yes | `required`, `string`, `min:8`, `confirmed` |
| `password_confirmation` | string | Yes | Must match `password` |

**Success Response:**

```json
// Status: 201
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": null,
    "children": [],
    "created_at": "2025-07-15T10:00:00.000000Z"
  },
  "token": "1|abc123..."
}
```

**Error Responses:**

```json
// Status: 422 — Validation failure
{
  "message": "The email has already been taken.",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

```json
// Status: 422 — Password too short
{
  "message": "The password field must be at least 8 characters.",
  "errors": {
    "password": ["The password field must be at least 8 characters."]
  }
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

---

## 3. Login

Authenticate a user and return an auth token.

```
POST /api/login
```

**Authentication:** No

**Request Body:**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `email` | string | Yes | `required`, `email` |
| `password` | string | Yes | `required`, `string` |

**Success Response:**

```json
// Status: 200
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": "2025-07-15T10:00:00.000000Z",
    "children": [],
    "created_at": "2025-07-15T10:00:00.000000Z"
  },
  "token": "2|def456..."
}
```

**Error Responses:**

```json
// Status: 401 — Invalid credentials
{
  "message": "Invalid credentials"
}
```

```json
// Status: 422 — Missing fields
{
  "message": "The email field is required.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

---

## 4. Logout

Revoke the current access token.

```
POST /api/logout
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "message": "Logged out"
}
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 5. Get Current User

Return the authenticated user with their children.

```
GET /api/me
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": null,
    "children": [
      {
        "id": 1,
        "name": "Lily",
        "age": 5,
        "gender": "female",
        "avatar": {
          "id": 2,
          "name": "Bunny",
          "image_url": "https://example.com/bunny.png",
          "is_active": true
        },
        "level": 3,
        "total_points": 150,
        "current_streak": 5,
        "best_streak": 12,
        "created_at": "2025-07-15T11:00:00.000000Z"
      }
    ],
    "created_at": "2025-07-15T10:00:00.000000Z"
  }
}
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/me \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 6. List Children

List all children for the authenticated user.

```
GET /api/children
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "name": "Lily",
    "age": 5,
    "gender": "female",
    "avatar": {
      "id": 2,
      "name": "Bunny",
      "image_url": "https://example.com/bunny.png",
      "is_active": true
    },
    "level": 3,
    "total_points": 150,
    "current_streak": 5,
    "best_streak": 12,
    "created_at": "2025-07-15T11:00:00.000000Z"
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 7. Create Child

Create a new child profile for the authenticated user. Automatically initializes 4 skill stats (Reading, Writing, Listening, PhoneticAwareness) with score 0.

```
POST /api/children
```

**Authentication:** Required (Bearer token)

**Request Body:**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `name` | string | Yes | `required`, `string`, `max:255` |
| `date_of_birth` | date | Yes | `required`, `date`, `before:today` |
| `gender` | string | Yes | `required`, `in:male,female` |
| `avatar_id` | integer | Yes | `required`, `exists:avatars,id` |
| `level` | integer | No | `sometimes`, `integer`, `min:1`, `max:10` (default: 1) |

**Success Response:**

```json
// Status: 201
{
  "id": 1,
  "name": "Lily",
  "age": 5,
  "gender": "female",
  "avatar": {
    "id": 2,
    "name": "Bunny",
    "image_url": "https://example.com/bunny.png",
    "is_active": true
  },
  "level": 3,
  "total_points": 0,
  "current_streak": 0,
  "best_streak": 0,
  "skill_stats": [
    {
      "id": 1,
      "skill_type": "Reading",
      "score": 0,
      "attempts_count": 0,
      "correct_count": 0,
      "accuracy": 0,
      "last_practiced_at": null
    },
    {
      "id": 2,
      "skill_type": "Writing",
      "score": 0,
      "attempts_count": 0,
      "correct_count": 0,
      "accuracy": 0,
      "last_practiced_at": null
    },
    {
      "id": 3,
      "skill_type": "Listening",
      "score": 0,
      "attempts_count": 0,
      "correct_count": 0,
      "accuracy": 0,
      "last_practiced_at": null
    },
    {
      "id": 4,
      "skill_type": "PhoneticAwareness",
      "score": 0,
      "attempts_count": 0,
      "correct_count": 0,
      "accuracy": 0,
      "last_practiced_at": null
    }
  ],
  "created_at": "2025-07-15T11:00:00.000000Z"
}
```

**Error Responses:**

```json
// Status: 422 — Missing required fields
{
  "message": "The name field is required.",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

```json
// Status: 422 — Invalid avatar
{
  "message": "The selected avatar is invalid.",
  "errors": {
    "avatar_id": ["The selected avatar is invalid."]
  }
}
```

```json
// Status: 422 — Invalid gender value
{
  "message": "The selected gender is invalid.",
  "errors": {
    "gender": ["The selected gender must be one of: male, female."]
  }
}
```

```json
// Status: 422 — Date of birth not in the past
{
  "message": "The date of birth must be a date before today.",
  "errors": {
    "date_of_birth": ["The date of birth must be a date before today."]
  }
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/children \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Lily",
    "date_of_birth": "2020-03-15",
    "gender": "female",
    "avatar_id": 2,
    "level": 3
  }'
```

---

## 8. Get Child

Get details of a specific child. Must belong to the authenticated user.

```
GET /api/children/{child}
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "id": 1,
  "name": "Lily",
  "age": 5,
  "gender": "female",
  "avatar": {
    "id": 2,
    "name": "Bunny",
    "image_url": "https://example.com/bunny.png",
    "is_active": true
  },
  "level": 3,
  "total_points": 150,
  "current_streak": 5,
  "best_streak": 12,
  "skill_stats": [
    {
      "id": 1,
      "skill_type": "Reading",
      "score": 75,
      "attempts_count": 20,
      "correct_count": 15,
      "accuracy": 75,
      "last_practiced_at": "2025-07-15T10:00:00.000000Z"
    }
  ],
  "created_at": "2025-07-15T11:00:00.000000Z"
}
```

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 404 — Child not found
{
  "message": "No query results for model [App\\Models\\Child]."
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children/1 \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 9. Update Child

Update a child's profile. Must belong to the authenticated user.

```
PUT /api/children/{child}
```

**Authentication:** Required (Bearer token)

**Request Body (all fields optional):**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `name` | string | No | `sometimes`, `string`, `max:255` |
| `date_of_birth` | date | No | `sometimes`, `date`, `before:today` |
| `gender` | string | No | `sometimes`, `in:male,female` |
| `avatar_id` | integer | No | `sometimes`, `exists:avatars,id` |
| `level` | integer | No | `sometimes`, `integer`, `min:1`, `max:10` |

**Success Response:**

```json
// Status: 200
{
  "id": 1,
  "name": "Lily Updated",
  "age": 5,
  "gender": "female",
  "avatar": {
    "id": 3,
    "name": "Cat",
    "image_url": "https://example.com/cat.png",
    "is_active": true
  },
  "level": 4,
  "total_points": 150,
  "current_streak": 5,
  "best_streak": 12,
  "created_at": "2025-07-15T11:00:00.000000Z"
}
```

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 422 — Validation failure
{
  "message": "The level must be between 1 and 10.",
  "errors": {
    "level": ["The level must be between 1 and 10."]
  }
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X PUT http://localhost:8000/api/children/1 \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "level": 4
  }'
```

---

## 10. Delete Child

Soft-delete a child. Must belong to the authenticated user.

```
DELETE /api/children/{child}
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "message": "Child deleted"
}
```

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X DELETE http://localhost:8000/api/children/1 \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 11. Get Child Skill Stats

List all skill stats for a specific child. Must belong to the authenticated user.

```
GET /api/children/{child}/skill-stats
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "skill_type": "Reading",
    "score": 75,
    "attempts_count": 20,
    "correct_count": 15,
    "accuracy": 75,
    "last_practiced_at": "2025-07-15T10:00:00.000000Z"
  },
  {
    "id": 2,
    "skill_type": "Writing",
    "score": 0,
    "attempts_count": 0,
    "correct_count": 0,
    "accuracy": 0,
    "last_practiced_at": null
  },
  {
    "id": 3,
    "skill_type": "Listening",
    "score": 0,
    "attempts_count": 0,
    "correct_count": 0,
    "accuracy": 0,
    "last_practiced_at": null
  },
  {
    "id": 4,
    "skill_type": "PhoneticAwareness",
    "score": 0,
    "attempts_count": 0,
    "correct_count": 0,
    "accuracy": 0,
    "last_practiced_at": null
  }
]
```

> **Note:** `accuracy` is a computed field: `round((correct_count / attempts_count) * 100, 1)`. Returns `0` when `attempts_count` is `0`.

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 404 — Child not found
{
  "message": "No query results for model [App\\Models\\Child]."
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children/1/skill-stats \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 12. List Child Sessions

List all sessions for a child, paginated (20 per page), ordered by newest first. Must belong to the authenticated user.

```
GET /api/children/{child}/sessions
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 3,
    "started_at": "2025-07-15T14:00:00.000000Z",
    "ended_at": null,
    "duration_seconds": null
  },
  {
    "id": 2,
    "started_at": "2025-07-15T12:00:00.000000Z",
    "ended_at": "2025-07-15T12:30:00.000000Z",
    "duration_seconds": 1800
  }
]
```

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children/1/sessions \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 13. Create Child Session

Create a new learning session for a child. Must belong to the authenticated user.

```
POST /api/children/{child}/sessions
```

**Authentication:** Required (Bearer token)

**Request Body:**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `started_at` | datetime | No | `sometimes`, `date` (default: `now()`) |

**Success Response:**

```json
// Status: 201
{
  "id": 4,
  "started_at": "2025-07-15T14:00:00.000000Z",
  "ended_at": null,
  "duration_seconds": null
}
```

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 422 — Invalid date
{
  "message": "The started at field must be a valid date.",
  "errors": {
    "started_at": ["The started at field must be a valid date."]
  }
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/children/1/sessions \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "started_at": "2025-07-15T14:00:00Z"
  }'
```

---

## 14. Create Exercise Attempt

Submit an exercise answer. Validates that the option belongs to the exercise, and the session belongs to the child. Automatically updates the child's `Reading` skill stats.

```
POST /api/children/{child}/exercise-attempts
```

**Authentication:** Required (Bearer token)

**Request Body:**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `child_session_id` | integer | Yes | `required`, `exists:child_sessions,id` |
| `exercise_id` | integer | Yes | `required`, `exists:exercises,id` |
| `exercise_option_id` | integer | Yes | `required`, `exists:exercise_options,id` |
| `time_taken_seconds` | integer | No | `nullable`, `integer`, `min:0` |

**Success Response:**

```json
// Status: 201
{
  "id": 1,
  "child_session_id": 1,
  "exercise": {
    "id": 5,
    "title": "Letter Recognition",
    "instruction": "Select the correct letter",
    "difficulty": "easy",
    "type": "multiple_choice",
    "content": "{\"image\": \"alif.png\"}",
    "sort_order": 1,
    "exercise_category_id": 1,
    "exercise_category": {
      "id": 1,
      "name": "Letters",
      "description": "Learn Arabic letters",
      "sort_order": 1,
      "created_at": "2025-07-15T10:00:00.000000Z"
    },
    "created_at": "2025-07-15T10:00:00.000000Z"
  },
  "is_correct": true,
  "time_taken_seconds": 12,
  "attempt_number": 1,
  "created_at": "2025-07-15T14:05:00.000000Z"
}
```

**Error Responses:**

```json
// Status: 422 — Session does not belong to this child
{
  "message": "Session not found or does not belong to this child"
}
```

```json
// Status: 422 — Option does not belong to this exercise
{
  "message": "Option does not belong to this exercise"
}
```

```json
// Status: 422 — Missing fields
{
  "message": "The exercise id field is required.",
  "errors": {
    "exercise_id": ["The exercise id field is required."]
  }
}
```

```json
// Status: 422 — Invalid exercise option
{
  "message": "The selected exercise option is invalid.",
  "errors": {
    "exercise_option_id": ["The selected exercise option is invalid."]
  }
}
```

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/children/1/exercise-attempts \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "child_session_id": 1,
    "exercise_id": 5,
    "exercise_option_id": 12,
    "time_taken_seconds": 12
  }'
```

---

## 15. List Story Attempts

List all story attempts for a child, paginated (20 per page), ordered by newest first. Must belong to the authenticated user.

```
GET /api/children/{child}/story-attempts
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 2,
    "child_session_id": 1,
    "story_id": 3,
    "question": "What did the cat find?",
    "selected_answer": {
      "id": 8,
      "text": "A ball of yarn"
    },
    "is_correct": true,
    "time_taken_seconds": 15,
    "attempt_number": 1,
    "created_at": "2025-07-15T14:10:00.000000Z"
  }
]
```

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children/1/story-attempts \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 16. Create Story Attempt

Submit a story answer. Validates that the answer belongs to the question, the question belongs to the story, and the session belongs to the child.

```
POST /api/children/{child}/story-attempts
```

**Authentication:** Required (Bearer token)

**Request Body:**

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `child_session_id` | integer | Yes | `required`, `exists:child_sessions,id` |
| `story_id` | integer | Yes | `required`, `exists:stories,id` |
| `story_question_id` | integer | Yes | `required`, `exists:story_questions,id` |
| `story_answer_id` | integer | Yes | `required`, `exists:story_answers,id` |
| `time_taken_seconds` | integer | No | `nullable`, `integer`, `min:0` |

**Success Response:**

```json
// Status: 201
{
  "id": 1,
  "child_session_id": 1,
  "story_id": 3,
  "question": "What did the cat find?",
  "selected_answer": {
    "id": 8,
    "text": "A ball of yarn"
  },
  "is_correct": true,
  "time_taken_seconds": 15,
  "attempt_number": 1,
  "created_at": "2025-07-15T14:10:00.000000Z"
}
```

**Error Responses:**

```json
// Status: 422 — Answer does not belong to this question
{
  "message": "Answer does not belong to this question"
}
```

```json
// Status: 422 — Question does not belong to this story
{
  "message": "Question does not belong to this story"
}
```

```json
// Status: 422 — Session not found or does not belong to this child
{
  "message": "Session not found or does not belong to this child"
}
```

```json
// Status: 422 — Missing fields
{
  "message": "The story question id field is required.",
  "errors": {
    "story_question_id": ["The story question id field is required."]
  }
}
```

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/children/1/story-attempts \
  -H "Authorization: Bearer 1|abc123..." \
  -H "Content-Type: application/json" \
  -d '{
    "child_session_id": 1,
    "story_id": 3,
    "story_question_id": 5,
    "story_answer_id": 8,
    "time_taken_seconds": 15
  }'
```

---

## 17. List Child Missions

List all missions for a child, paginated (20 per page), ordered by newest first. Must belong to the authenticated user.

```
GET /api/children/{child}/missions
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "daily_mission_id": 3,
    "mission_title": "Practice Letters",
    "mission_description": "Complete 5 letter exercises",
    "mission_type": "exercise",
    "progress": 5,
    "is_completed": true,
    "status": "completed",
    "completed_at": "2025-07-15T14:00:00.000000Z",
    "reward_claimed": true,
    "points_earned": 20,
    "created_at": "2025-07-15T12:00:00.000000Z"
  },
  {
    "id": 2,
    "daily_mission_id": 4,
    "mission_title": "Read a Story",
    "mission_description": "Read and answer questions for 1 story",
    "mission_type": "story",
    "progress": 0,
    "is_completed": false,
    "status": "in_progress",
    "completed_at": null,
    "reward_claimed": false,
    "created_at": "2025-07-15T12:00:00.000000Z"
  }
]
```

> **Note:** `status` is a computed field: `"completed"` if `is_completed` is true, otherwise `"in_progress"`. `points_earned` is only included when `reward_claimed` is true and `dailyMission` is loaded.

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children/1/missions \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 18. Get Today's Missions

Get all active missions valid for today, sorted by priority (highest first). Also returns IDs of missions the child has already completed today. Must belong to the authenticated user.

```
GET /api/children/{child}/missions/today
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "missions": [
    {
      "id": 1,
      "title": "Practice Letters",
      "description": "Complete 5 letter exercises",
      "mission_type": "exercise",
      "target_count": 5,
      "reward_points": 20,
      "priority": 1,
      "valid_from": "2025-07-01",
      "valid_until": "2025-07-31",
      "is_active": true
    },
    {
      "id": 2,
      "title": "Read a Story",
      "description": "Read and answer questions for 1 story",
      "mission_type": "story",
      "target_count": 1,
      "reward_points": 10,
      "priority": 0,
      "valid_from": "2025-07-01",
      "valid_until": null,
      "is_active": true
    }
  ],
  "completed_mission_ids": [1]
}
```

> **Note:** `missions` returns `DailyMission` resources (not `ChildMission`). `completed_mission_ids` contains IDs of daily missions the child completed today.

**Filtering logic:**
- `is_active` must be `true`
- `valid_from` must be <= today
- `valid_until` must be >= today or `null` (no expiry)

**Error Responses:**

```json
// Status: 403 — Child belongs to another user
{
  "message": "Forbidden"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/children/1/missions/today \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 19. Complete Mission

Mark a daily mission as complete for the user's first child. Awards `reward_points` to the child's `total_points`. Cannot be completed twice.

```
POST /api/missions/{mission}/complete
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "id": 1,
  "daily_mission_id": 3,
  "mission_title": "Practice Letters",
  "mission_description": "Complete 5 letter exercises",
  "mission_type": "exercise",
  "progress": 5,
  "is_completed": true,
  "status": "completed",
  "completed_at": "2025-07-15T14:00:00.000000Z",
  "reward_claimed": true,
  "points_earned": 20,
  "created_at": "2025-07-15T12:00:00.000000Z"
}
```

**Error Responses:**

```json
// Status: 409 — Already completed
{
  "message": "Mission already completed"
}
```

```json
// Status: 404 — No children
{
  "message": "No child found"
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl -X POST http://localhost:8000/api/missions/3/complete \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 20. List Avatars

List all active avatars, ordered by name.

```
GET /api/avatars
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "name": "Bear",
    "image_url": "https://example.com/bear.png",
    "is_active": true
  },
  {
    "id": 2,
    "name": "Bunny",
    "image_url": "https://example.com/bunny.png",
    "is_active": true
  },
  {
    "id": 3,
    "name": "Cat",
    "image_url": "https://example.com/cat.png",
    "is_active": true
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/avatars \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 21. List Learning Modules

List all active learning modules, ordered by `sort_order`, with exercise category count.

```
GET /api/learning-modules
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "name": "Arabic Alphabet",
    "description": "Learn the Arabic alphabet",
    "icon": "https://example.com/alpha-icon.png",
    "sort_order": 1,
    "is_active": true,
    "exercise_categories_count": 3,
    "created_at": "2025-07-15T10:00:00.000000Z"
  },
  {
    "id": 2,
    "name": "Basic Words",
    "description": "Common Arabic words",
    "icon": "https://example.com/words-icon.png",
    "sort_order": 2,
    "is_active": true,
    "exercise_categories_count": 2,
    "created_at": "2025-07-15T10:00:00.000000Z"
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/learning-modules \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 22. Get Learning Module

Get a single learning module with its active exercise categories.

```
GET /api/learning-modules/{module}
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "id": 1,
  "name": "Arabic Alphabet",
  "description": "Learn the Arabic alphabet",
  "icon": "https://example.com/alpha-icon.png",
  "sort_order": 1,
  "is_active": true,
  "exercise_categories_count": 3,
  "created_at": "2025-07-15T10:00:00.000000Z",
  "exercise_categories": [
    {
      "id": 1,
      "name": "Letter Recognition",
      "description": "Identify Arabic letters",
      "sort_order": 1,
      "exercises_count": 10,
      "created_at": "2025-07-15T10:00:00.000000Z"
    }
  ]
}
```

**Error Responses:**

```json
// Status: 404 — Module not found
{
  "message": "No query results for model [App\\Models\\LearningModule]."
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/learning-modules/1 \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 23. List Exercise Categories

List all active exercise categories, ordered by `sort_order`, with exercise count.

```
GET /api/exercise-categories
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "name": "Letter Recognition",
    "description": "Identify Arabic letters",
    "sort_order": 1,
    "exercises_count": 10,
    "created_at": "2025-07-15T10:00:00.000000Z"
  },
  {
    "id": 2,
    "name": "Word Building",
    "description": "Construct Arabic words",
    "sort_order": 2,
    "exercises_count": 8,
    "created_at": "2025-07-15T10:00:00.000000Z"
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/exercise-categories \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 24. List Exercises

List all active exercises, paginated (20 per page), ordered by newest first. Supports filtering by category, difficulty, and type.

```
GET /api/exercises
```

**Authentication:** Required (Bearer token)

**Query Parameters (all optional):**

| Parameter | Type | Description |
|-----------|------|-------------|
| `category_id` | integer | Filter by exercise category ID |
| `difficulty` | string | Filter by difficulty (`easy`, `medium`, `hard`) |
| `type` | string | Filter by exercise type (`multiple_choice`, `matching`, etc.) |

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "title": "Identify Alif",
    "instruction": "Select the letter Alif from the options below",
    "difficulty": "easy",
    "type": "multiple_choice",
    "content": "{\"image\": \"alif.png\"}",
    "sort_order": 1,
    "exercise_category_id": 1,
    "exercise_category": {
      "id": 1,
      "name": "Letter Recognition",
      "description": "Identify Arabic letters",
      "sort_order": 1,
      "created_at": "2025-07-15T10:00:00.000000Z"
    },
    "created_at": "2025-07-15T10:00:00.000000Z"
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Examples:**

```bash
# List all exercises
curl http://localhost:8000/api/exercises \
  -H "Authorization: Bearer 1|abc123..."

# Filter by category
curl "http://localhost:8000/api/exercises?category_id=1" \
  -H "Authorization: Bearer 1|abc123..."

# Filter by difficulty
curl "http://localhost:8000/api/exercises?difficulty=easy" \
  -H "Authorization: Bearer 1|abc123..."

# Combine filters
curl "http://localhost:8000/api/exercises?category_id=1&difficulty=easy&type=multiple_choice" \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 25. Get Exercise

Get a single exercise with its category and all options.

```
GET /api/exercises/{exercise}
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "id": 1,
  "title": "Identify Alif",
  "instruction": "Select the letter Alif from the options below",
  "difficulty": "easy",
  "type": "multiple_choice",
  "content": "{\"image\": \"alif.png\"}",
  "sort_order": 1,
  "exercise_category_id": 1,
  "exercise_category": {
    "id": 1,
    "name": "Letter Recognition",
    "description": "Identify Arabic letters",
    "sort_order": 1,
    "created_at": "2025-07-15T10:00:00.000000Z"
  },
  "options": [
    {
      "id": 1,
      "text": "Alif",
      "sort_order": 1
    },
    {
      "id": 2,
      "text": "Ba",
      "sort_order": 2
    },
    {
      "id": 3,
      "text": "Ta",
      "sort_order": 3
    }
  ],
  "created_at": "2025-07-15T10:00:00.000000Z"
}
```

> **Note:** `is_correct` is intentionally NOT included in the response to prevent cheating.

**Error Responses:**

```json
// Status: 404 — Exercise not found
{
  "message": "No query results for model [App\\Models\\Exercise]."
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/exercises/1 \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 26. List Letters

List all active letters, ordered by `sort_order`. Supports optional filtering by group.

```
GET /api/letters
```

**Authentication:** Required (Bearer token)

**Query Parameters (optional):**

| Parameter | Type | Description |
|-----------|------|-------------|
| `group_id` | integer | Filter by letter group ID |

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "name": "Alif",
    "character": "ا",
    "transliteration": "'alif",
    "audio_url": "https://example.com/audio/alif.mp3",
    "image_url": "https://example.com/images/alif.png",
    "sort_order": 1
  },
  {
    "id": 2,
    "name": "Ba",
    "character": "ب",
    "transliteration": "ba",
    "audio_url": "https://example.com/audio/ba.mp3",
    "image_url": "https://example.com/images/ba.png",
    "sort_order": 2
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Examples:**

```bash
# List all letters
curl http://localhost:8000/api/letters \
  -H "Authorization: Bearer 1|abc123..."

# Filter by group
curl "http://localhost:8000/api/letters?group_id=1" \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 27. List Letter Groups

List all active letter groups with their active letters, ordered by name.

```
GET /api/letter-groups
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "name": "Sun Letters",
    "description": "Letters that share similar pronunciation patterns",
    "sort_order": 1,
    "letters": [
      {
        "id": 3,
        "name": "Ta",
        "character": "ت",
        "transliteration": "ta",
        "audio_url": "https://example.com/audio/ta.mp3",
        "image_url": "https://example.com/images/ta.png",
        "sort_order": 3
      }
    ]
  },
  {
    "id": 2,
    "name": "Moon Letters",
    "description": "Letters with distinct pronunciation",
    "sort_order": 2,
    "letters": [
      {
        "id": 1,
        "name": "Alif",
        "character": "ا",
        "transliteration": "'alif",
        "audio_url": "https://example.com/audio/alif.mp3",
        "image_url": "https://example.com/images/alif.png",
        "sort_order": 1
      }
    ]
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/letter-groups \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 28. List Vocabulary Words

List all active vocabulary words, paginated (50 per page), ordered by word. Supports filtering by letter and difficulty.

```
GET /api/vocabulary-words
```

**Authentication:** Required (Bearer token)

**Query Parameters (all optional):**

| Parameter | Type | Description |
|-----------|------|-------------|
| `letter_id` | integer | Filter by letter ID |
| `difficulty` | string | Filter by difficulty (`easy`, `medium`, `hard`) |

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "word": "kitaab",
    "translation": "book",
    "audio_url": "https://example.com/audio/kitaab.mp3",
    "image_url": "https://example.com/images/kitaab.png",
    "difficulty": "easy",
    "letter_id": 7
  },
  {
    "id": 2,
    "word": "bayt",
    "translation": "house",
    "audio_url": "https://example.com/audio/bayt.mp3",
    "image_url": "https://example.com/images/bayt.png",
    "difficulty": "easy",
    "letter_id": 2
  }
]
```

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Examples:**

```bash
# List all words
curl http://localhost:8000/api/vocabulary-words \
  -H "Authorization: Bearer 1|abc123..."

# Filter by letter
curl "http://localhost:8000/api/vocabulary-words?letter_id=7" \
  -H "Authorization: Bearer 1|abc123..."

# Filter by difficulty
curl "http://localhost:8000/api/vocabulary-words?difficulty=easy" \
  -H "Authorization: Bearer 1|abc123..."

# Combine filters
curl "http://localhost:8000/api/vocabulary-words?letter_id=7&difficulty=easy" \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 29. List Stories

List all active stories, paginated (20 per page), ordered by newest first. Content is truncated to 200 characters. Supports filtering by difficulty and reading level.

```
GET /api/stories
```

**Authentication:** Required (Bearer token)

**Query Parameters (all optional):**

| Parameter | Type | Description |
|-----------|------|-------------|
| `difficulty` | string | Filter by difficulty (`easy`, `medium`, `hard`) |
| `reading_level` | string | Filter by reading level |

**Success Response:**

```json
// Status: 200
[
  {
    "id": 1,
    "title": "The Clever Cat",
    "content": "Once upon a time there was a clever cat who lived in a small village. The cat loved to explore and every day would find new adventures in the streets and gardens nearby...",
    "image_url": "https://example.com/stories/clever-cat.png",
    "audio_url": "https://example.com/stories/clever-cat.mp3",
    "difficulty": "easy",
    "reading_level": "beginner",
    "sort_order": 1,
    "questions_count": 3,
    "created_at": "2025-07-15T10:00:00.000000Z"
  }
]
```

> **Note:** `content` is truncated to 200 characters in the list response. Use the show endpoint for full content.

**Error Responses:**

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Examples:**

```bash
# List all stories
curl http://localhost:8000/api/stories \
  -H "Authorization: Bearer 1|abc123..."

# Filter by difficulty
curl "http://localhost:8000/api/stories?difficulty=easy" \
  -H "Authorization: Bearer 1|abc123..."

# Filter by reading level
curl "http://localhost:8000/api/stories?reading_level=beginner" \
  -H "Authorization: Bearer 1|abc123..."

# Combine filters
curl "http://localhost:8000/api/stories?difficulty=easy&reading_level=beginner" \
  -H "Authorization: Bearer 1|abc123..."
```

---

## 30. Get Story

Get a single story with full content and all questions (with answers), ordered by sort order.

```
GET /api/stories/{story}
```

**Authentication:** Required (Bearer token)

**Request Body:** None

**Success Response:**

```json
// Status: 200
{
  "id": 1,
  "title": "The Clever Cat",
  "content": "Once upon a time there was a clever cat who lived in a small village. The cat loved to explore and every day would find new adventures in the streets and gardens nearby. One day, the cat discovered a hidden garden filled with beautiful flowers and a magical fountain...",
  "image_url": "https://example.com/stories/clever-cat.png",
  "audio_url": "https://example.com/stories/clever-cat.mp3",
  "difficulty": "easy",
  "reading_level": "beginner",
  "sort_order": 1,
  "questions_count": 3,
  "created_at": "2025-07-15T10:00:00.000000Z",
  "questions": [
    {
      "id": 1,
      "question": "Where did the cat live?",
      "sort_order": 1,
      "answers": [
        {
          "id": 1,
          "text": "In a small village",
          "sort_order": 1
        },
        {
          "id": 2,
          "text": "In a big city",
          "sort_order": 2
        },
        {
          "id": 3,
          "text": "On a farm",
          "sort_order": 3
        }
      ]
    },
    {
      "id": 2,
      "question": "What did the cat discover?",
      "sort_order": 2,
      "answers": [
        {
          "id": 4,
          "text": "A hidden garden",
          "sort_order": 1
        },
        {
          "id": 5,
          "text": "A treasure chest",
          "sort_order": 2
        },
        {
          "id": 6,
          "text": "A new friend",
          "sort_order": 3
        }
      ]
    }
  ]
}
```

> **Note:** `content` is the full text (not truncated). `is_correct` is intentionally NOT included in answer responses to prevent cheating.

**Error Responses:**

```json
// Status: 404 — Story not found
{
  "message": "No query results for model [App\\Models\\Story]."
}
```

```json
// Status: 401 — Unauthenticated
{
  "message": "Unauthenticated."
}
```

**Example:**

```bash
curl http://localhost:8000/api/stories/1 \
  -H "Authorization: Bearer 1|abc123..."
```

---

## Pagination

Paginated endpoints return data in a wrapper object. To access the paginated items, extract the array from the response. The endpoints that use pagination are:

| Endpoint | Per Page |
|----------|----------|
| `GET /api/children/{child}/sessions` | 20 |
| `GET /api/children/{child}/missions` | 20 |
| `GET /api/children/{child}/story-attempts` | 20 |
| `GET /api/exercises` | 20 |
| `GET /api/vocabulary-words` | 50 |
| `GET /api/stories` | 20 |

All other endpoints return flat arrays or single objects.

---

## Authentication Flow

1. **Register** or **Login** to receive a `token`
2. Include the token in subsequent requests:

```
Authorization: Bearer <token>
```

3. **Logout** to revoke the current token

---

## Data Types Reference

| Type | Description | Example |
|------|-------------|---------|
| `string` | Text value | `"Hello"` |
| `integer` | Whole number | `42` |
| `boolean` | true/false | `true` |
| `date` | ISO 8601 date | `"2025-07-15"` |
| `datetime` | ISO 8601 datetime | `"2025-07-15T10:00:00.000000Z"` |
| `null` | Empty value | `null` |

---

## Enum Values

| Field | Possible Values |
|-------|----------------|
| `gender` | `male`, `female` |
| `skill_type` | `Reading`, `Writing`, `Listening`, `PhoneticAwareness` |
| `difficulty` | `easy`, `medium`, `hard` |
| `type` (exercise) | `multiple_choice`, `matching`, `fill_blank`, `true_false` |
| `mission_type` | `exercise`, `story`, `vocabulary`, `mixed` |
| `priority` | `0` (low), `1` (medium), `2` (high) |
