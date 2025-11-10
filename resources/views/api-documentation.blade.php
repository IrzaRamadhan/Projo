<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arise Digital App API Documentation</title>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/swagger-ui-dist@3.25.0/swagger-ui.css" />
    <style>
        html {
            box-sizing: border-box;
            overflow: -moz-scrollbars-vertical;
            overflow-y: scroll;
        }

        *,
        *:before,
        *:after {
            box-sizing: inherit;
        }

        body {
            margin: 0;
            background: #fafafa;
        }

        .header {
            background: #1f2937;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 2em;
        }

        .header p {
            margin: 10px 0 0 0;
            opacity: 0.8;
        }

        .info-section {
            background: white;
            padding: 20px;
            margin: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .info-section h2 {
            color: #1f2937;
            margin-top: 0;
        }

        .code-block {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
        }

        .endpoint-list {
            list-style: none;
            padding: 0;
        }

        .endpoint-list li {
            background: #f8f9fa;
            margin: 8px 0;
            padding: 12px;
            border-radius: 4px;
            border-left: 4px solid #007bff;
        }

        .method {
            font-weight: bold;
            color: #007bff;
        }

        .method.post { color: #28a745; }
        .method.put { color: #ffc107; }
        .method.delete { color: #dc3545; }

        #swagger-ui {
            margin: 20px;
        }

        .swagger-link {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px;
            transition: background 0.3s;
        }

        .swagger-link:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚀 Arise Digital App API Documentation</h1>
        <p>Comprehensive API documentation for Account Management and FAQ System</p>
        <a href="{{ url('/api/documentation') }}" class="swagger-link">📖 Open Interactive Swagger UI</a>
    </div>

    <div class="info-section">
        <h2>🔗 Base URL</h2>
        <div class="code-block">
            {{ url('/api') }}
        </div>
    </div>

    <div class="info-section">
        <h2>🔐 Authentication</h2>
        <p>All protected endpoints require JWT token in Authorization header:</p>
        <div class="code-block">
Authorization: Bearer {jwt_token}
        </div>
    </div>

    <div class="info-section">
        <h2>📋 Quick Start</h2>
        <h3>🔑 Available Test Accounts (from UserSeeder):</h3>
        <ul class="endpoint-list">
            <li><strong>Diskominfo (Admin Kota):</strong> diskominfo@example.com | password: <code>password</code> | Role ID: 1 | Dinas: -</li>
            <li><strong>OPD Dinas Kominfo:</strong> opd@dinkominfo.go.id | password: <code>password</code> | Role ID: 2 | Dinas ID: 7</li>
            <li><strong>OPD Dinas Kesehatan:</strong> opd@dinkes.go.id | password: <code>password</code> | Role ID: 2 | Dinas ID: 1</li>
            <li><strong>Verifikator Dinas Kominfo:</strong> verifikator@dinkominfo.go.id | password: <code>password</code> | Role ID: 3 | Dinas ID: 7</li>
            <li><strong>Verifikator Dinas Kesehatan:</strong> verifikator@dinkes.go.id | password: <code>password</code> | Role ID: 3 | Dinas ID: 1</li>
            <li><strong>Auditor:</strong> auditor@example.com | password: <code>password</code> | Role ID: 4 | Dinas: -</li>
            <li><strong>Admin Dinas Kominfo:</strong> admin@dinkominfo.go.id | password: <code>password</code> | Role ID: 5 | Dinas ID: 7</li>
            <li><strong>Admin Dinas Kesehatan:</strong> admin@dinkes.go.id | password: <code>password</code> | Role ID: 5 | Dinas ID: 1</li>
            <li><strong>Teknisi Dinas Kominfo:</strong> teknisi@dinkominfo.go.id | password: <code>password</code> | Role ID: 6 | Dinas ID: 7</li>
            <li><strong>Bidang Dinas Kesehatan:</strong> bidang@dinkes.go.id | password: <code>password</code> | Role ID: 7 | Dinas ID: 1</li>
            <li><strong>Seksi Dinas Kominfo:</strong> seksi@dinkominfo.go.id | password: <code>password</code> | Role ID: 8 | Dinas ID: 7</li>
        </ul>
        
        <h3>1. Login to get JWT token:</h3>
        <div class="code-block">
POST {{ url('/api/login') }}
Content-Type: application/json

{
    "login": "diskominfo@example.com",
    "password": "password"
}

// Or login with username:
{
    "login": "diskominfo",
    "password": "password"
}

// Other test accounts:
{
    "login": "opd@dinkominfo.go.id",
    "password": "password"
}
        </div>

        <h3>2. Use token in subsequent requests:</h3>
        <div class="code-block">
GET {{ url('/api/dashboard') }}
Authorization: Bearer {your_jwt_token}
        </div>
    </div>

    <div class="info-section">
        <h2>📊 Seeder Data Reference</h2>
        <h3>🔒 Available Roles (from RoleSeeder):</h3>
        <ul class="endpoint-list">
            <li><strong>ID 1 - diskominfo:</strong> Admin Kota - Full administrative access (tidak terikat dinas)</li>
            <li><strong>ID 2 - opd:</strong> User Dinas - Organisasi Perangkat Daerah access (terikat ke dinas tertentu)</li>
            <li><strong>ID 3 - verifikator:</strong> Verifikator Dinas - Verification permissions (terikat ke dinas tertentu)</li>
            <li><strong>ID 4 - auditor:</strong> Auditor - Audit and review access (bisa audit semua dinas)</li>
            <li><strong>ID 5 - admin dinas:</strong> Admin Dinas - Administrative access untuk dinas tertentu</li>
            <li><strong>ID 6 - teknisi:</strong> Teknisi - Read-only access untuk Asset & Dashboard</li>
            <li><strong>ID 7 - bidang:</strong> Bidang - Read-only access untuk Asset & Dashboard</li>
            <li><strong>ID 8 - seksi:</strong> Seksi - Read-only access untuk Asset & Dashboard</li>
        </ul>
        
        <h3>👥 Users Created (from UserSeeder):</h3>
        <ul>
            <li><strong>Total Users:</strong> 11 test users</li>
            <li><strong>Diskominfo:</strong> 1 user (admin kota)</li>
            <li><strong>OPD:</strong> 2 users (Dinas Kominfo & Kesehatan)</li>
            <li><strong>Verifikator:</strong> 2 users (Dinas Kominfo & Kesehatan)</li>
            <li><strong>Auditor:</strong> 1 user (tidak terikat dinas)</li>
            <li><strong>Admin Dinas:</strong> 2 users (Dinas Kominfo & Kesehatan)</li>
            <li><strong>Teknisi:</strong> 1 user (Dinas Kominfo)</li>
            <li><strong>Bidang:</strong> 1 user (Dinas Kesehatan)</li>
            <li><strong>Seksi:</strong> 1 user (Dinas Kominfo)</li>
        </ul>
        
        <h3>📈 Database Content (from Seeders):</h3>
        <ul>
            <li><strong>Roles:</strong> 8 predefined roles</li>
            <li><strong>Users:</strong> 11 test users with different roles and dinas assignments</li>
            <li><strong>FAQ Entries:</strong> 10 sample entries (faker generated data)</li>
            <li><strong>FAQ Data Structure:</strong> Each FAQ has judul (title), jawaban (answer), and role_id (1-4)</li>
        </ul>

        <h3>🏢 Dinas Reference:</h3>
        <ul>
            <li><strong>Dinas ID 1:</strong> Dinas Kesehatan</li>
            <li><strong>Dinas ID 7:</strong> Dinas Komunikasi dan Informatika</li>
        </ul>
    </div>

    <div class="info-section">
        <h2>�🛠️ Available Endpoints</h2>

        <h3>Authentication</h3>
        <ul class="endpoint-list">
            <li><span class="method post">POST</span> /api/login - User login</li>
            <li><span class="method post">POST</span> /api/logout - User logout</li>
            <li><span class="method get">GET</span> /api/me - Get current user</li>
            <li><span class="method post">POST</span> /api/refresh - Refresh JWT token</li>
        </ul>

        <h3>Dashboard</h3>
        <ul class="endpoint-list">
            <li><span class="method get">GET</span> /api/dashboard - Get dashboard data</li>
            <li><span class="method get">GET</span> /api/dashboard/stats - Get dashboard statistics</li>
        </ul>

        <h3>Account Management</h3>
        <ul class="endpoint-list">
            <li><span class="method get">GET</span> /api/account-management - Get all users</li>
            <li><span class="method get">GET</span> /api/account-management/{id} - Get user by ID</li>
            <li><span class="method post">POST</span> /api/account-management - Create new user</li>
            <li><span class="method put">PUT</span> /api/account-management/{id} - Update user</li>
            <li><span class="method delete">DELETE</span> /api/account-management/{id} - Delete user</li>
            <li><span class="method get">GET</span> /api/account-management/roles - Get all roles</li>
        </ul>

        <h3>FAQ Bantuan</h3>
        <ul class="endpoint-list">
            <li><span class="method get">GET</span> /api/faq-bantuan - Get all FAQ entries</li>
            <li><span class="method get">GET</span> /api/faq-bantuan/{id} - Get FAQ by ID</li>
            <li><span class="method post">POST</span> /api/faq-bantuan - Create new FAQ</li>
            <li><span class="method put">PUT</span> /api/faq-bantuan/{id} - Update FAQ</li>
            <li><span class="method delete">DELETE</span> /api/faq-bantuan/{id} - Delete FAQ</li>
            <li><span class="method get">GET</span> /api/faq-bantuan/roles - Get all roles</li>
        </ul>
    </div>

    <div class="info-section">
        <h2>📊 Response Format</h2>
        <h3>Success Response:</h3>
        <div class="code-block">
{
    "status": "success",
    "message": "Operation completed successfully",
    "data": {
        // Response data here
    }
}
        </div>

        <h3>Error Response:</h3>
        <div class="code-block">
{
    "status": "error",
    "message": "Error description",
    "error": "Detailed error message",
    "errors": {
        "field_name": ["Error message"]
    }
}
        </div>
    </div>

    <div class="info-section">
        <h2>🎯 HTTP Status Codes</h2>
        <ul>
            <li><strong>200 OK</strong> - Success</li>
            <li><strong>201 Created</strong> - Resource created successfully</li>
            <li><strong>401 Unauthorized</strong> - Authentication required</li>
            <li><strong>403 Forbidden</strong> - Access denied</li>
            <li><strong>404 Not Found</strong> - Resource not found</li>
            <li><strong>422 Unprocessable Entity</strong> - Validation errors</li>
            <li><strong>500 Internal Server Error</strong> - Server error</li>
        </ul>
    </div>

    <div class="info-section">
        <h2>🔧 Testing Tools</h2>
        <p>You can test the API using:</p>
        <ul>
            <li><strong>Swagger UI:</strong> <a href="{{ url('/api/documentation') }}">Interactive API documentation</a></li>
            <li><strong>Postman:</strong> Import the API collection</li>
            <li><strong>curl:</strong> Command line testing</li>
            <li><strong>JavaScript fetch/axios:</strong> Frontend integration</li>
        </ul>
    </div>

    <div class="info-section">
        <h2>💡 Tips</h2>
        <ul>
            <li>Always include the <code>Authorization: Bearer {token}</code> header for protected endpoints</li>
            <li>Use <code>Content-Type: application/json</code> for POST/PUT requests</li>
            <li>Check the response status code to handle errors appropriately</li>
            <li>JWT tokens expire after 60 minutes by default - use refresh endpoint to get new token</li>
            <li>Role-based access control is implemented - ensure user has proper permissions</li>
        </ul>
    </div>

    <div style="text-align: center; padding: 40px; color: #666;">
        <p>Generated on {{ date('Y-m-d H:i:s') }} | Version 1.0.0</p>
        <p>Arise Digital App API Documentation</p>
    </div>
</body>
</html>