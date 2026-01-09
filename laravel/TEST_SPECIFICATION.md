# API Test Specification Document
## Raid Management System

**Version:** 1.0.0
**Date:** 2026-01-09
**Project:** Raid Management API
**Test Type:** API Integration Testing

---

## 1. Introduction

### 1.1 Purpose
This document describes the test specifications for the Raid Management API. It covers functional testing of all API endpoints including authentication, CRUD operations, and business logic validation.

### 1.2 Scope
The testing scope includes:
- Authentication and authorization endpoints
- Raid management API endpoints
- Race management API endpoints
- Team management API endpoints
- Club management API endpoints
- User profile management API endpoints

### 1.3 Test Objectives
- Verify all API endpoints respond correctly to valid requests
- Validate authentication and authorization mechanisms
- Ensure proper error handling and validation
- Confirm data integrity and business rules enforcement
- Test pagination and filtering functionality

---

## 2. Test Environment

### 2.1 Prerequisites
- PHP 8.3.6 or higher
- Composer installed
- SQLite database (default for testing)
- All dependencies installed (`composer install`)
- Environment configured for testing (`.env.testing`)

### 2.2 Database Configuration
- **Engine:** SQLite (in-memory for tests)
- **Migration:** Automatic via `RefreshDatabase` trait
- **Seeding:** Test factories for data generation

### 2.3 Authentication
- **Method:** Laravel Sanctum token-based authentication
- **Token Generation:** Via `/api/v1/login` endpoint
- **Protected Routes:** Most write operations (POST, PUT, DELETE)

---

## 3. Test Coverage Overview

### 3.1 Module Coverage

| Module | Endpoints | Test Count | Coverage |
|--------|-----------|------------|----------|
| Authentication | 3 | 13 | Login, Register, Logout |
| Raids | 5 | 11 | CRUD + List with pagination |
| Races | 5 | 12 | CRUD + List with pagination |
| Teams | 6 | 11 | CRUD + Member management |
| Clubs | 7 | 17 | CRUD + Member management |
| **Total** | **26** | **64** | **Complete API coverage** |

### 3.2 Test Categories

1. **Happy Path Tests:** Valid requests with expected successful responses
2. **Authentication Tests:** Verify protected endpoints require authentication
3. **Validation Tests:** Invalid data handling and error messages
4. **Error Handling Tests:** 404s, conflicts, and constraint violations
5. **Business Logic Tests:** Date constraints, capacity limits, payment tracking

---

## 4. Detailed Test Scenarios

### 4.1 Authentication Module

#### Test Suite: Authentication API

**Base URL:** `/api/v1/`

---

#### TC-AUTH-001: User Registration - Success
**Objective:** Verify successful user registration with valid data

**Preconditions:**
- Email address not already registered
- All required fields provided

**Test Steps:**
1. Send POST request to `/api/v1/register`
2. Include valid registration data:
   ```json
   {
     "user_last_name": "Doe",
     "user_first_name": "John",
     "user_email": "john.doe@example.com",
     "user_password": "SecurePassword123",
     "user_password_confirmation": "SecurePassword123"
   }
   ```

**Expected Results:**
- HTTP Status: 201 Created
- Response contains: `user` object and `token`
- User created in database
- Token is valid for authentication

**Pass Criteria:** Response matches expected format and user can authenticate with token

---

#### TC-AUTH-002: User Registration - Missing Required Fields
**Objective:** Verify validation errors for incomplete registration data

**Preconditions:** None

**Test Steps:**
1. Send POST request to `/api/v1/register`
2. Omit required fields (e.g., email, password)

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Response contains validation errors
- Error messages specify missing fields

**Pass Criteria:** Appropriate validation errors returned, no user created

---

#### TC-AUTH-003: User Registration - Duplicate Email
**Objective:** Verify duplicate email detection

**Preconditions:**
- User with email already exists in database

**Test Steps:**
1. Create existing user with email `existing@example.com`
2. Attempt to register new user with same email

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Validation error for email field
- Error message indicates email already taken

**Pass Criteria:** Registration rejected, validation error returned

---

#### TC-AUTH-004: User Login - Valid Credentials
**Objective:** Verify successful authentication with valid credentials

**Preconditions:**
- User account exists with known credentials

**Test Steps:**
1. Send POST request to `/api/v1/login`
2. Include valid credentials:
   ```json
   {
     "user_email": "user@example.com",
     "user_password": "password123"
   }
   ```

**Expected Results:**
- HTTP Status: 200 OK
- Response contains: `user` object and `token`
- Token is valid for subsequent requests

**Pass Criteria:** Authentication successful, valid token returned

---

#### TC-AUTH-005: User Login - Invalid Credentials
**Objective:** Verify authentication rejection with wrong password

**Preconditions:**
- User account exists

**Test Steps:**
1. Send POST request to `/api/v1/login`
2. Include incorrect password

**Expected Results:**
- HTTP Status: 401 Unauthorized
- Error message indicates invalid credentials
- No token returned

**Pass Criteria:** Authentication rejected, appropriate error returned

---

#### TC-AUTH-006: User Login - Nonexistent User
**Objective:** Verify handling of login attempt for nonexistent user

**Preconditions:**
- Email not registered in system

**Test Steps:**
1. Send POST request to `/api/v1/login`
2. Use email that doesn't exist

**Expected Results:**
- HTTP Status: 401 Unauthorized
- Generic authentication error message
- No token returned

**Pass Criteria:** Login rejected without revealing user existence

---

#### TC-AUTH-007: User Logout - Authenticated
**Objective:** Verify successful logout and token invalidation

**Preconditions:**
- User authenticated with valid token

**Test Steps:**
1. Authenticate and obtain token
2. Send POST request to `/api/v1/logout` with token

**Expected Results:**
- HTTP Status: 200 OK
- Success message returned
- Token invalidated (subsequent requests fail)

**Pass Criteria:** Logout successful, token no longer valid

---

#### TC-AUTH-008: User Logout - Unauthenticated
**Objective:** Verify logout endpoint requires authentication

**Preconditions:** None

**Test Steps:**
1. Send POST request to `/api/v1/logout` without token

**Expected Results:**
- HTTP Status: 401 Unauthorized
- Authentication required error

**Pass Criteria:** Unauthenticated request rejected

---

### 4.2 Raids Module

#### Test Suite: Raids API

**Base URL:** `/api/v1/raids`

---

#### TC-RAID-001: List Raids - With Pagination
**Objective:** Verify raid listing with pagination support

**Preconditions:**
- Multiple raids exist in database

**Test Steps:**
1. Send GET request to `/api/v1/raids?page=1&per_page=10`

**Expected Results:**
- HTTP Status: 200 OK
- Response contains:
  - `data` array with raids (max 10)
  - `current_page`: 1
  - `per_page`: 10
  - `total`, `last_page` fields
- Each raid has all required fields

**Pass Criteria:** Pagination works correctly, data structure valid

---

#### TC-RAID-002: Show Raid - Valid ID
**Objective:** Verify retrieval of specific raid details

**Preconditions:**
- Raid exists with known ID

**Test Steps:**
1. Create raid with ID `RAI001`
2. Send GET request to `/api/v1/raids/RAI001`

**Expected Results:**
- HTTP Status: 200 OK
- Response contains complete raid data:
  - raid_id, raid_name, raid_description
  - raid_start_date, raid_end_date
  - raid_address, raid_town, raid_zip_code
  - raid_num_max_teams
  - Associated user (organizer) data

**Pass Criteria:** Correct raid data returned with all fields

---

#### TC-RAID-003: Show Raid - Nonexistent ID
**Objective:** Verify 404 error for invalid raid ID

**Preconditions:** None

**Test Steps:**
1. Send GET request to `/api/v1/raids/INVALID_ID`

**Expected Results:**
- HTTP Status: 404 Not Found
- Error message: "Raid not found"

**Pass Criteria:** Appropriate 404 error returned

---

#### TC-RAID-004: Create Raid - Authenticated Valid Data
**Objective:** Verify raid creation with valid data

**Preconditions:**
- User authenticated with valid token

**Test Steps:**
1. Authenticate as user
2. Send POST request to `/api/v1/raids` with:
   ```json
   {
     "raid_id": "RAI999",
     "raid_name": "Test Raid 2026",
     "raid_description": "Test description",
     "raid_start_date": "2026-06-01",
     "raid_end_date": "2026-06-03",
     "raid_address": "123 Test St",
     "raid_town": "Test City",
     "raid_zip_code": "12345",
     "raid_num_max_teams": 50
   }
   ```

**Expected Results:**
- HTTP Status: 201 Created
- Response contains newly created raid
- Raid exists in database
- raid_id_utilisateur matches authenticated user

**Pass Criteria:** Raid created successfully with correct data

---

#### TC-RAID-005: Create Raid - Unauthenticated
**Objective:** Verify raid creation requires authentication

**Preconditions:** None

**Test Steps:**
1. Send POST request to `/api/v1/raids` without token
2. Include valid raid data

**Expected Results:**
- HTTP Status: 401 Unauthorized
- Authentication required error

**Pass Criteria:** Request rejected, no raid created

---

#### TC-RAID-006: Create Raid - Missing Required Fields
**Objective:** Verify validation of required fields

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request with incomplete data (missing raid_name)

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Validation errors for missing fields

**Pass Criteria:** Validation errors returned, no raid created

---

#### TC-RAID-007: Create Raid - Invalid Date Range
**Objective:** Verify business rule: end date must be after start date

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request with:
   - raid_start_date: "2026-06-10"
   - raid_end_date: "2026-06-05"

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Validation error for date constraint

**Pass Criteria:** Invalid date range rejected

---

#### TC-RAID-008: Update Raid - Authenticated Valid Data
**Objective:** Verify raid update with valid data

**Preconditions:**
- Raid exists
- User authenticated

**Test Steps:**
1. Create raid
2. Send PUT request to `/api/v1/raids/{id}` with updated data

**Expected Results:**
- HTTP Status: 200 OK
- Response contains updated raid data
- Changes persisted in database

**Pass Criteria:** Raid updated successfully

---

#### TC-RAID-009: Update Raid - Unauthenticated
**Objective:** Verify update requires authentication

**Preconditions:**
- Raid exists

**Test Steps:**
1. Send PUT request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected, no changes made

---

#### TC-RAID-010: Delete Raid - Authenticated
**Objective:** Verify raid deletion

**Preconditions:**
- Raid exists
- User authenticated

**Test Steps:**
1. Create raid
2. Send DELETE request to `/api/v1/raids/{id}`

**Expected Results:**
- HTTP Status: 200 OK
- Success message returned
- Raid removed from database

**Pass Criteria:** Raid deleted successfully

---

#### TC-RAID-011: Delete Raid - Unauthenticated
**Objective:** Verify deletion requires authentication

**Preconditions:**
- Raid exists

**Test Steps:**
1. Send DELETE request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected, raid not deleted

---

### 4.3 Races Module

#### Test Suite: Races API

**Base URL:** `/api/v1/races`

---

#### TC-RACE-001: List Races - With Pagination
**Objective:** Verify race listing with pagination

**Preconditions:**
- Multiple races exist

**Test Steps:**
1. Send GET request to `/api/v1/races?page=1&per_page=15`

**Expected Results:**
- HTTP Status: 200 OK
- Paginated response with race data
- Each race includes associated raid data

**Pass Criteria:** Pagination works, data structure valid

---

#### TC-RACE-002: Show Race - Valid ID
**Objective:** Verify retrieval of specific race

**Preconditions:**
- Race exists

**Test Steps:**
1. Create race
2. Send GET request to `/api/v1/races/{id}`

**Expected Results:**
- HTTP Status: 200 OK
- Complete race data including:
  - All race fields (40+ fields)
  - Associated raid data
  - Pricing information
  - Constraints (age, team size, etc.)

**Pass Criteria:** Complete race data returned

---

#### TC-RACE-003: Show Race - Nonexistent ID
**Objective:** Verify 404 for invalid race ID

**Preconditions:** None

**Test Steps:**
1. Send GET request with nonexistent ID

**Expected Results:**
- HTTP Status: 404 Not Found
- Error message: "Race not found"

**Pass Criteria:** Appropriate error returned

---

#### TC-RACE-004: Create Race - Authenticated Valid Data
**Objective:** Verify race creation with all required fields

**Preconditions:**
- User authenticated
- Parent raid exists

**Test Steps:**
1. Send POST request with valid race data (all required fields)

**Expected Results:**
- HTTP Status: 201 Created
- Race created in database
- All fields properly set

**Pass Criteria:** Race created successfully

---

#### TC-RACE-005: Create Race - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Valid race data prepared

**Test Steps:**
1. Send POST request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-RACE-006: Create Race - Missing Required Fields
**Objective:** Verify validation of mandatory fields

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request with missing fields (e.g., race_name, race_id_raid)

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Validation errors listing missing fields

**Pass Criteria:** Validation enforced correctly

---

#### TC-RACE-007: Create Race - Invalid Team Size Constraints
**Objective:** Verify business rule: min team size ≤ max team size

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request with:
   - race_num_min_benevol: 10
   - race_num_max_benevol: 5

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Validation error for constraint violation

**Pass Criteria:** Invalid constraint rejected

---

#### TC-RACE-008: Update Race - Authenticated
**Objective:** Verify race update functionality

**Preconditions:**
- Race exists
- User authenticated

**Test Steps:**
1. Send PUT request with updated data

**Expected Results:**
- HTTP Status: 200 OK
- Race updated in database

**Pass Criteria:** Update successful

---

#### TC-RACE-009: Update Race - Unauthenticated
**Objective:** Verify authentication requirement for updates

**Preconditions:**
- Race exists

**Test Steps:**
1. Send PUT request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-RACE-010: Delete Race - Authenticated
**Objective:** Verify race deletion

**Preconditions:**
- Race exists
- User authenticated

**Test Steps:**
1. Send DELETE request to `/api/v1/races/{id}`

**Expected Results:**
- HTTP Status: 200 OK
- Race removed from database

**Pass Criteria:** Deletion successful

---

#### TC-RACE-011: Delete Race - Unauthenticated
**Objective:** Verify authentication requirement for deletion

**Preconditions:**
- Race exists

**Test Steps:**
1. Send DELETE request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-RACE-012: Validate Pricing Fields
**Objective:** Verify all pricing fields are properly stored

**Preconditions:**
- User authenticated

**Test Steps:**
1. Create race with all pricing fields:
   - race_price_licensee_adult
   - race_price_licensee_minor
   - race_price_unlicensee_adult
   - race_price_unlicensee_minor

**Expected Results:**
- HTTP Status: 201 Created
- All pricing fields stored correctly
- Decimal precision maintained

**Pass Criteria:** Pricing data stored and retrieved accurately

---

### 4.4 Teams Module

#### Test Suite: Teams API

**Base URL:** `/api/v1/teams`

---

#### TC-TEAM-001: List Teams - With Pagination
**Objective:** Verify team listing with pagination

**Preconditions:**
- Multiple teams exist

**Test Steps:**
1. Send GET request to `/api/v1/teams?page=1&per_page=15`

**Expected Results:**
- HTTP Status: 200 OK
- Paginated response with teams
- Each team includes associated race and participants

**Pass Criteria:** Pagination works correctly

---

#### TC-TEAM-002: Show Team - Valid ID
**Objective:** Verify retrieval of team details

**Preconditions:**
- Team exists

**Test Steps:**
1. Create team
2. Send GET request to `/api/v1/teams/{id}`

**Expected Results:**
- HTTP Status: 200 OK
- Complete team data including:
  - Team details
  - Associated race
  - Team members (participants)
  - Payment status

**Pass Criteria:** Complete team data returned

---

#### TC-TEAM-003: Show Team - Nonexistent ID
**Objective:** Verify 404 for invalid team ID

**Preconditions:** None

**Test Steps:**
1. Send GET request with nonexistent ID

**Expected Results:**
- HTTP Status: 404 Not Found
- Error message: "Team not found"

**Pass Criteria:** Appropriate error returned

---

#### TC-TEAM-004: Create Team - Authenticated
**Objective:** Verify team creation

**Preconditions:**
- User authenticated
- Race exists

**Test Steps:**
1. Send POST request with:
   ```json
   {
     "team_name": "Test Team",
     "team_id_course": "COU001",
     "team_has_paid": 0
   }
   ```

**Expected Results:**
- HTTP Status: 201 Created
- Team created in database
- Team captain (team_id_capitaine) set to authenticated user

**Pass Criteria:** Team created successfully

---

#### TC-TEAM-005: Create Team - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:** None

**Test Steps:**
1. Send POST request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-TEAM-006: Create Team - Missing Required Fields
**Objective:** Verify validation of required fields

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request without team_name

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity
- Validation error for team_name

**Pass Criteria:** Validation enforced

---

#### TC-TEAM-007: Update Team - Authenticated
**Objective:** Verify team update

**Preconditions:**
- Team exists
- User authenticated

**Test Steps:**
1. Send PUT request with updated data

**Expected Results:**
- HTTP Status: 200 OK
- Team updated in database

**Pass Criteria:** Update successful

---

#### TC-TEAM-008: Update Team - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Team exists

**Test Steps:**
1. Send PUT request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-TEAM-009: Delete Team - Authenticated
**Objective:** Verify team deletion

**Preconditions:**
- Team exists
- User authenticated

**Test Steps:**
1. Send DELETE request to `/api/v1/teams/{id}`

**Expected Results:**
- HTTP Status: 200 OK
- Team removed from database

**Pass Criteria:** Deletion successful

---

#### TC-TEAM-010: Delete Team - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Team exists

**Test Steps:**
1. Send DELETE request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-TEAM-011: Add Member to Team
**Objective:** Verify adding participant to team

**Preconditions:**
- Team exists
- User to add exists
- User authenticated

**Test Steps:**
1. Send POST request to `/api/v1/teams/{id}/members`
2. Include user_id of participant

**Expected Results:**
- HTTP Status: 200 OK
- Member added to team
- Association created in vik_participe table

**Pass Criteria:** Member successfully added

---

### 4.5 Clubs Module

#### Test Suite: Clubs API

**Base URL:** `/api/v1/clubs`

---

#### TC-CLUB-001: List Clubs - With Pagination
**Objective:** Verify club listing with pagination

**Preconditions:**
- Multiple clubs exist

**Test Steps:**
1. Send GET request to `/api/v1/clubs?page=1&per_page=15`

**Expected Results:**
- HTTP Status: 200 OK
- Paginated response with clubs

**Pass Criteria:** Pagination works correctly

---

#### TC-CLUB-002: Show Club - Valid ID
**Objective:** Verify retrieval of club details

**Preconditions:**
- Club exists

**Test Steps:**
1. Create club
2. Send GET request to `/api/v1/clubs/{id}`

**Expected Results:**
- HTTP Status: 200 OK
- Complete club data

**Pass Criteria:** Club data returned correctly

---

#### TC-CLUB-003: Show Club - Nonexistent ID
**Objective:** Verify 404 for invalid club ID

**Preconditions:** None

**Test Steps:**
1. Send GET request with nonexistent ID

**Expected Results:**
- HTTP Status: 404 Not Found

**Pass Criteria:** Appropriate error returned

---

#### TC-CLUB-004: Create Club - Authenticated
**Objective:** Verify club creation

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request with:
   ```json
   {
     "club_id": "CLU999",
     "club_name": "Test Club",
     "club_address": "123 Club St",
     "club_town": "Paris",
     "club_zip_code": "75001"
   }
   ```

**Expected Results:**
- HTTP Status: 201 Created
- Club created in database

**Pass Criteria:** Club created successfully

---

#### TC-CLUB-005: Create Club - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:** None

**Test Steps:**
1. Send POST request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-CLUB-006: Create Club - Missing Required Fields
**Objective:** Verify validation

**Preconditions:**
- User authenticated

**Test Steps:**
1. Send POST request without club_name

**Expected Results:**
- HTTP Status: 422 Unprocessable Entity

**Pass Criteria:** Validation enforced

---

#### TC-CLUB-007: Update Club - Authenticated
**Objective:** Verify club update

**Preconditions:**
- Club exists
- User authenticated

**Test Steps:**
1. Send PUT request with updated data

**Expected Results:**
- HTTP Status: 200 OK
- Club updated

**Pass Criteria:** Update successful

---

#### TC-CLUB-008: Update Club - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Club exists

**Test Steps:**
1. Send PUT request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-CLUB-009: Delete Club - Authenticated
**Objective:** Verify club deletion

**Preconditions:**
- Club exists
- User authenticated

**Test Steps:**
1. Send DELETE request

**Expected Results:**
- HTTP Status: 200 OK
- Club deleted

**Pass Criteria:** Deletion successful

---

#### TC-CLUB-010: Delete Club - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Club exists

**Test Steps:**
1. Send DELETE request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-CLUB-011: List Club Members
**Objective:** Verify retrieval of club members

**Preconditions:**
- Club exists with members

**Test Steps:**
1. Create club with associated members
2. Send GET request to `/api/v1/clubs/{id}/members`

**Expected Results:**
- HTTP Status: 200 OK
- Array of member users returned

**Pass Criteria:** Members list returned correctly

---

#### TC-CLUB-012: Add Member to Club - Valid User
**Objective:** Verify adding member to club

**Preconditions:**
- Club exists
- User to add exists
- Authenticated

**Test Steps:**
1. Send POST request to `/api/v1/clubs/{id}/members`
2. Include user_id

**Expected Results:**
- HTTP Status: 200 OK
- Member added to club
- Success message returned

**Pass Criteria:** Member added successfully

---

#### TC-CLUB-013: Add Member to Club - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Club exists

**Test Steps:**
1. Send POST request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-CLUB-014: Add Member to Club - Nonexistent User
**Objective:** Verify validation of user existence

**Preconditions:**
- Club exists
- Authenticated

**Test Steps:**
1. Send POST request with invalid user_id

**Expected Results:**
- HTTP Status: 404 Not Found
- Error message: "User not found"

**Pass Criteria:** Invalid user rejected

---

#### TC-CLUB-015: Remove Member from Club - Valid
**Objective:** Verify removing member from club

**Preconditions:**
- Club exists with member
- Authenticated

**Test Steps:**
1. Add member to club
2. Send DELETE request to `/api/v1/clubs/{clubId}/members/{userId}`

**Expected Results:**
- HTTP Status: 200 OK
- Member removed from club
- Success message returned

**Pass Criteria:** Member removed successfully

---

#### TC-CLUB-016: Remove Member from Club - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:**
- Club with member exists

**Test Steps:**
1. Send DELETE request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-CLUB-017: Remove Member from Club - Not a Member
**Objective:** Verify error when removing non-member

**Preconditions:**
- Club exists
- User exists but is not member
- Authenticated

**Test Steps:**
1. Send DELETE request for user not in club

**Expected Results:**
- HTTP Status: 404 Not Found
- Error message: "User is not a member of this club"

**Pass Criteria:** Appropriate error returned

---

### 4.6 User Profile Module

#### Test Suite: User Profile API

---

#### TC-PROFILE-001: Get Authenticated User Profile
**Objective:** Verify retrieval of current user's profile

**Preconditions:**
- User authenticated

**Test Steps:**
1. Authenticate user
2. Send GET request to `/api/v1/user/profile`

**Expected Results:**
- HTTP Status: 200 OK
- Complete user profile data returned

**Pass Criteria:** Profile data matches authenticated user

---

#### TC-PROFILE-002: Get Profile - Unauthenticated
**Objective:** Verify authentication requirement

**Preconditions:** None

**Test Steps:**
1. Send GET request without token

**Expected Results:**
- HTTP Status: 401 Unauthorized

**Pass Criteria:** Request rejected

---

#### TC-PROFILE-003: Search Users - Autocomplete
**Objective:** Verify user search functionality

**Preconditions:**
- Multiple users exist

**Test Steps:**
1. Send GET request to `/api/v1/users/search?q=john`

**Expected Results:**
- HTTP Status: 200 OK
- Array of users matching query
- Filtered by first name or last name

**Pass Criteria:** Relevant users returned

---

---

## 5. Test Execution Procedures

### 5.1 Running All Tests

To execute the complete test suite:

```bash
php artisan test
```

**Expected Output:**
- Total tests executed: 64
- Tests should pass or provide clear failure messages
- Execution time: ~5-15 seconds

### 5.2 Running Specific Test Suites

To run tests for a specific module:

```bash
# Authentication tests only
php artisan test --filter=AuthApiTest

# Raid tests only
php artisan test --filter=RaidApiTest

# Race tests only
php artisan test --filter=RaceApiTest

# Team tests only
php artisan test --filter=TeamApiTest

# Club tests only
php artisan test --filter=ClubApiTest
```

### 5.3 Running Individual Tests

To run a single test:

```bash
php artisan test --filter=test_can_list_raids
```

### 5.4 Test Execution with Coverage

To generate code coverage report:

```bash
php artisan test --coverage
```

### 5.5 Database State

**Important:** All tests use the `RefreshDatabase` trait, which:
- Creates a fresh database before each test
- Rolls back all changes after each test
- Ensures test isolation and repeatability
- Does NOT affect production or development databases

---

## 6. Test Data Management

### 6.1 Factories Used

The test suite uses Laravel factories for data generation:

| Factory | Purpose | Key Fields |
|---------|---------|------------|
| UserFactory | Create test users | user_id, user_email, user_password |
| ClubFactory | Create test clubs | club_id, club_name |
| RaidFactory | Create test raids | raid_id, raid_name, dates |
| RaceFactory | Create test races | race_id, race_name, pricing |
| TeamFactory | Create test teams | team_id, team_name |
| MemberFactory | Create test members | user_id, club_id |

### 6.2 Test Data Characteristics

- **Realistic:** Uses Faker for realistic names, emails, addresses
- **Consistent:** Follows actual database constraints
- **Isolated:** Each test creates its own data
- **Clean:** Automatically cleaned up after each test

---

## 7. Expected Results Summary

### 7.1 Success Criteria

For the test suite to be considered successful:

1. **All 64 tests must pass**
2. **No PHP warnings or errors**
3. **Database integrity maintained** (no orphaned records in test DB)
4. **Authentication properly enforced** (protected routes reject unauthenticated requests)
5. **Validation rules enforced** (invalid data rejected with 422 status)
6. **Error handling consistent** (404s for not found, 401 for unauthorized)

### 7.2 Pass/Fail Criteria

| Test Category | Pass Criteria |
|---------------|---------------|
| Authentication | Valid credentials → 200/201, Invalid → 401/422 |
| Authorization | Protected routes → 401 without token |
| CRUD Operations | Create → 201, Read → 200, Update → 200, Delete → 200 |
| Validation | Invalid data → 422 with error messages |
| Not Found | Nonexistent resources → 404 |
| Pagination | Correct page, per_page, total calculations |
| Business Logic | Date constraints, team limits enforced |

---

## 8. Known Limitations

### 8.1 Test Environment Limitations

1. **Authentication Middleware:** Tests may require adjustment of authentication guards (web vs sanctum)
2. **File Uploads:** File upload endpoints not covered in this test suite
3. **Email Notifications:** Email sending not tested (requires mocking)
4. **External APIs:** No external API integrations tested

### 8.2 Out of Scope

The following are NOT covered in this test specification:

- Frontend UI testing
- Performance/load testing
- Security penetration testing
- Browser compatibility testing
- Mobile responsive testing

---

## 9. Test Maintenance

### 9.1 Adding New Tests

When adding new API endpoints:

1. Create test methods following naming convention: `test_can_{action}_{resource}`
2. Include happy path, error cases, and validation tests
3. Use factories for data generation
4. Ensure proper cleanup with RefreshDatabase
5. Update this specification document

### 9.2 Updating Existing Tests

When modifying API endpoints:

1. Update corresponding test assertions
2. Adjust expected status codes if changed
3. Update request/response examples
4. Re-run affected tests to verify

---

## 10. Conclusion

This test specification provides comprehensive coverage of the Raid Management API. All 64 test cases cover the critical functionality including authentication, CRUD operations, validation, and business logic enforcement.

The automated PHPUnit tests ensure:
- ✅ API endpoints function correctly
- ✅ Authentication is properly enforced
- ✅ Data validation works as expected
- ✅ Error handling is consistent
- ✅ Business rules are respected

**Test Suite Statistics:**
- **Total Test Cases:** 64
- **Modules Covered:** 6 (Auth, Raids, Races, Teams, Clubs, Profile)
- **Endpoints Tested:** 26+
- **HTTP Methods:** GET, POST, PUT, DELETE
- **Authentication:** Token-based (Laravel Sanctum)

---

**Document Version:** 1.0.0
**Last Updated:** 2026-01-09
**Status:** Ready for Submission
