# SSO Callback Documentation

## Overview
Endpoint untuk menangani callback dari sistem SSO (Single Sign-On) eksternal. Endpoint ini akan memvalidasi token SSO, mencari user berdasarkan email, dan mengarahkan ke dashboard sesuai dengan role user.

## Endpoint Details

**URL:** `/api/sso/callback`  
**Method:** `GET`  
**Authentication:** None (public endpoint)

## Request Parameters

| Parameter | Type   | Required | Description                    |
|-----------|--------|----------|--------------------------------|
| email     | string | Yes      | Email address of the user      |
| token     | string | Yes      | JWT token from SSO system      |

## Example Request

```bash
curl -X GET "http://127.0.0.1:8000/api/sso/callback?email=diskominfo@example.com&token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL2FyaXNlLWFwcC5teS5pZC9hcGkvbG9naW4iLCJpYXQiOjE3NjQ1MTg0MzAsImV4cCI6MTc2NTEyMzIzMCwibmJmIjoxNzY0NTE4NDMwLCJqdGkiOiJOdW9rTnY2YlBYOVQ5YTd2Iiwic3ViIjoiMSIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.SfUjW8Blxnn_yWpo_fJn7EkPRQel-H1fPK0Ow2tT3LQ" \
  -H "Accept: application/json"
```

## Response Format

### Success Response (200 OK)

```json
{
  "status": "success",
  "message": "SSO authentication successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Diskominfo User",
      "email": "diskominfo@example.com",
      "username": "diskominfo",
      "role": {
        "id": 1,
        "name": "diskominfo"
      },
      "unit_kerja": {
        "id": 1,
        "name": "Dinas Komunikasi dan Informatika"
      },
      "status": "active"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600,
    "dashboard_url": "/api/diskominfo/dashboard"
  }
}
```

### Error Responses

#### 400 Bad Request - Invalid Parameters
```json
{
  "status": "error",
  "message": "Invalid SSO parameters",
  "errors": {
    "email": ["The email field is required."],
    "token": ["The token field is required."]
  }
}
```

#### 401 Unauthorized - Invalid Token
```json
{
  "status": "error",
  "message": "Invalid SSO token",
  "error": "Token Signature could not be verified."
}
```

#### 401 Unauthorized - Expired Token
```json
{
  "status": "error",
  "message": "SSO token has expired"
}
```

#### 404 Not Found - User Not Found
```json
{
  "status": "error",
  "message": "User not found in system",
  "email": "unknown@example.com"
}
```

#### 403 Forbidden - Inactive User
```json
{
  "status": "error",
  "message": "User account is not active",
  "user_status": "inactive"
}
```

#### 500 Internal Server Error
```json
{
  "status": "error",
  "message": "An error occurred during SSO authentication",
  "error": "Error details..."
}
```

## Dashboard URL Mapping by Role

| Role Name    | Dashboard URL                  |
|--------------|--------------------------------|
| opd          | /api/opd/dashboard             |
| verificator  | /api/verificator/dashboard     |
| verifikator  | /api/verificator/dashboard     |
| diskominfo   | /api/diskominfo/dashboard      |
| auditor      | /api/auditor/dashboard         |
| admin        | /api/dashboard                 |
| (default)    | /api/dashboard                 |

## Implementation Details

### Flow Process

1. **Validate Parameters**: Check if email and token are provided
2. **Validate JWT Token**: 
   - Parse the JWT token
   - Check if token is expired
   - Validate token signature
3. **Find User**: Search for user in database by email
4. **Check User Status**: Verify user is active
5. **Generate New Token**: Create a new JWT token for this application
6. **Load User Data**: Load user relationships (role, unit_kerja)
7. **Determine Dashboard**: Map user role to appropriate dashboard URL
8. **Return Response**: Send success response with user data and token

### Security Features

- **Token Validation**: Validates incoming SSO token using JWT
- **Token Expiration Check**: Ensures token hasn't expired
- **User Status Check**: Only allows active users to login
- **Logging**: Logs all SSO attempts and errors for audit trail
- **New Token Generation**: Creates a fresh token for this application instead of reusing SSO token

### Usage in Frontend

After receiving successful response:

```javascript
// Parse the response
const response = await fetch('/api/sso/callback?email=...&token=...');
const data = await response.json();

if (data.status === 'success') {
  // Store the token
  localStorage.setItem('token', data.data.token);
  
  // Store user data
  localStorage.setItem('user', JSON.stringify(data.data.user));
  
  // Redirect to dashboard
  window.location.href = data.data.dashboard_url;
  
  // Or make API calls with the token
  fetch('/api/dashboard', {
    headers: {
      'Authorization': `Bearer ${data.data.token}`,
      'Accept': 'application/json'
    }
  });
}
```

### Testing

To test the endpoint, you need:

1. A valid user email in the database
2. A valid JWT token from the SSO system
3. The Laravel server running

```bash
# Start the server
php artisan serve

# Test the endpoint
curl -X GET "http://127.0.0.1:8000/api/sso/callback?email=diskominfo@example.com&token=YOUR_SSO_TOKEN" \
  -H "Accept: application/json"
```

### Available Test Accounts

Based on the seeder data, you can test with these emails:

- `diskominfo@example.com` - Role: diskominfo → Dashboard: `/api/diskominfo/dashboard`
- `opd@dinkominfo.go.id` - Role: opd → Dashboard: `/api/opd/dashboard`
- `verifikator@dinkominfo.go.id` - Role: verificator → Dashboard: `/api/verificator/dashboard`
- `auditor@example.com` - Role: auditor → Dashboard: `/api/auditor/dashboard`

## Notes

- The SSO token must be a valid JWT token with proper signature
- The JWT secret in your `.env` file must match the secret used to sign the SSO token
- Token expiration is checked automatically
- User must exist in the local database
- User status must be 'active'
- A new application-specific token is generated for each successful SSO login

## Logs

Check the Laravel logs for SSO activity:

```bash
tail -f storage/logs/laravel.log
```

Log entries include:
- SSO callback attempts
- Token validation failures
- Successful logins with user details
- Error traces for debugging
