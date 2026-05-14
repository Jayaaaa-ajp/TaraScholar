# Quick Start Guide - Davao Scholarship System

## About the System

The public-facing site lets students browse available scholarships and apply online. Once registered, students can log in to a personal dashboard to check the status of their applications in real time. Staff can review submitted applications and update their status directly through the admin interface.

- Student applications are stored in the database and linked to scholarship programs using Laravel Eloquent relationships.
- Form validation ensures required contact fields and application data are validated before submission.
- Application tracking shows whether a submission is pending, approved, rejected, or withdrawn.

## Getting Started

### 1. Start the Development Server
```bash
cd c:\Users\itsjeaaany\Desktop\laravel\Scholarship
php artisan serve
```
The application will be available at: **http://localhost:8000**

### 2. In Another Terminal, Start the Frontend Build
```bash
npm run dev
```

### 3. Login to the System

#### For Students:
- Go to http://localhost:8000/login
- Email: `juan@example.com` or `maria@example.com`
- Password: `password`
- You can now browse scholarships and apply

#### For Admin:
- Go to http://localhost:8000/login
- Email: `admin@davao-scholarship.local`
- Password: `password`
- Access admin dashboard at http://localhost:8000/admin/scholarships

### 4. Features Overview

#### Student Dashboard
1. **Browse Scholarships** (http://localhost:8000/scholarships)
   - View all active scholarships
   - Click "View Details & Apply" to see full information
   - Click the amount and slots available

2. **Scholarship Detail Page**
   - Read full description and requirements
   - Submit optional application letter
   - Click "Submit Application"

3. **My Applications** (http://localhost:8000/my-applications)
   - Track all your applications
   - View status: pending, approved, rejected, or withdrawn
   - Withdraw pending applications

#### Admin Dashboard
1. **Manage Scholarships** (http://localhost:8000/admin/scholarships)
   - View all scholarships
   - Create new scholarship
   - Edit existing scholarship
   - Delete scholarship
   - Click "Add New Scholarship" button

2. **Review Applications** (http://localhost:8000/admin/applications)
   - View statistics: total, pending, approved, rejected
   - See all student applications
   - Click "Review" to view details
   - Approve or Reject applications

### 5. Sample Data

The system comes with:
- **5 Sample Scholarships** from various Davao organizations
- **2 Student Accounts** ready to use
- **1 Admin Account** for management

### 6. Explore the Sky Blue Theme

The entire system uses a professional sky blue color scheme:
- Primary accent: #0EA5E9 (Sky Blue)
- Responsive design
- Modern card-based layout
- Smooth transitions and hover effects

### 7. Common Tasks

#### Create a New Scholarship (Admin)
1. Login as admin
2. Go to "Manage Scholarships"
3. Click "Add New Scholarship"
4. Fill in all fields:
   - Title
   - Provider/Organization
   - Amount
   - Description
   - Requirements
   - Application Deadline
   - Number of Slots
   - Status (Active/Closed/Archived)
5. Click "Create Scholarship"

#### Apply for a Scholarship (Student)
1. Login as student
2. Go to "Scholarships"
3. Browse available scholarships
4. Click "View Details & Apply"
5. Read requirements
6. Enter optional application letter
7. Click "Submit Application"
8. Go to "My Applications" to track status

#### Review an Application (Admin)
1. Login as admin
2. Go to "Review Applications"
3. Click "Review" on an application
4. See student info and application details
5. Click "✓ Approve Application" or "✗ Reject Application"

### 8. Database Commands

Reset the database:
```bash
php artisan migrate:refresh --seed
```

This will recreate all tables and reseed sample data.

### 9. Troubleshooting

**Port 8000 is already in use:**
```bash
php artisan serve --port=8001
```

**Database connection error:**
- Check your .env file
- Ensure DATABASE_* variables are correct
- Run: `php artisan migrate`

**Assets not loading:**
- Run: `npm install`
- Run: `npm run dev`

### 10. Next Steps

After exploring the system:
- Create more test scholarships
- Practice approving/rejecting applications
- Register new student accounts
- Test the complete application workflow

Enjoy using the Davao Scholarship System!
