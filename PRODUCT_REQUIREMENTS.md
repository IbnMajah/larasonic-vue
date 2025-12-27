# Radio CRM - Product Requirements Document (PRD)

## 1. Executive Summary

This document outlines the product requirements for a Radio CRM (Customer Relationship Management) system built on the Larasonic Vue template. The system serves as an admin dashboard for managing radio station operations, including program schedules, advertisements, social media, listener interactions, and track requests. The CRM integrates with a mobile app where listeners can access radio programs.

## 2. Project Overview

### 2.1 Purpose

A comprehensive CRM system for radio station management that enables staff with different roles to manage radio operations, interact with listeners, and maintain program schedules and content.

### 2.2 Target Users

- **Super Admin**: Full system access and user management
- **Station Manager**: Overall station operations oversight
- **Program Director**: Program schedule and content management
- **DJ/Host**: Program-specific content and interaction management
- **Sales Manager**: Advertisement and banner management
- **Content Manager**: Social media and content curation

### 2.3 Integration Points

- Mobile App API: Provides program schedules, banners, and content to mobile app users
- Radio Streaming Service: Integration for live stream management (future consideration)

## 3. User Roles & Permissions

### 3.1 Role Definitions

#### Super Admin

- Full system access
- User management (create, edit, delete users)
- Role assignment
- System configuration
- All CRUD operations on all modules

#### Station Manager

- View all programs and schedules
- Approve/reject program schedules
- Manage all advertisements
- View analytics and reports
- User management (limited to non-admin roles)
- Social media management

#### Program Director

- Create, edit, delete program schedules
- Manage program-specific content
- View messages and track requests for assigned programs
- Manage program social media links
- View program analytics

#### DJ/Host

- View assigned program schedules
- Manage program-specific content
- View and respond to messages for assigned programs
- View and manage track requests for assigned programs
- Update program status (on-air, off-air)

#### Sales Manager

- Full CRUD on advertisements and banners
- View advertisement analytics
- Manage advertisement scheduling
- Assign advertisements to programs

#### Content Manager

- Manage social media links
- Curate content for programs
- Manage banner content
- View content analytics

### 3.2 Permission Matrix

| Feature                      | Super Admin | Station Manager | Program Director | DJ/Host       | Sales Manager | Content Manager   |
| ---------------------------- | ----------- | --------------- | ---------------- | ------------- | ------------- | ----------------- |
| User Management              | ✅ Full     | ✅ Limited      | ❌               | ❌            | ❌            | ❌                |
| Program Schedule CRUD        | ✅          | ✅              | ✅               | 👁️ View Only  | ❌            | ❌                |
| Advertisement CRUD           | ✅          | ✅              | ❌               | ❌            | ✅            | 👁️ View Only      |
| Banner CRUD                  | ✅          | ✅              | ❌               | ❌            | ✅            | ✅                |
| Social Media Links           | ✅          | ✅              | ✅ (Assigned)    | 👁️ View Only  | ❌            | ✅                |
| Messages (View/Respond)      | ✅          | ✅              | ✅ (Assigned)    | ✅ (Assigned) | ❌            | ❌                |
| Track Requests (View/Manage) | ✅          | ✅              | ✅ (Assigned)    | ✅ (Assigned) | ❌            | ❌                |
| Analytics                    | ✅          | ✅              | ✅ (Assigned)    | 👁️ View Only  | ✅ (Ads Only) | ✅ (Content Only) |

Legend: ✅ Full Access | 👁️ View Only | ❌ No Access

## 4. Core Features

### 4.1 Program Schedule Management

#### 4.1.1 Program Entity

- **Program ID**: Unique identifier
- **Program Name**: Title of the radio program
- **Description**: Program description/details
- **Host/DJ**: Assigned host(s) or DJ(s)
- **Image**: Program Image Uploaded URL
- **Program Type**: Live, Pre-recorded, Automated
- **Status**: Active, Inactive, Archived
- **Created By**: User who created the program
- **Created At / Updated At**: Timestamps

#### 4.1.2 Schedule Entity

- **Schedule ID**: Unique identifier
- **Program ID**: Foreign key to Program
- **Start Time**: Scheduled start date and time
- **End Time**: Scheduled end date and time
- **Timezone**: Timezone for the schedule (supports multiple timezones)
- **Day of Week**: Recurring schedule (Monday-Sunday)
- **Is Recurring**: Boolean flag for recurring schedules
- **Recurrence Pattern**: Daily and Weekly (recurring schedules will repeat daily and weekly)
- **Status**: Scheduled, On-Air, Completed, Cancelled
- **Notes**: Additional schedule notes
- **Created By / Updated By**: User tracking
- **Created At / Updated At**: Timestamps

#### 4.1.3 CRUD Operations

- **Create**: Add new programs and schedules
- **Read**: View program list, schedule calendar, program details
- **Update**: Edit program details and schedule times
- **Delete**: Soft delete programs and schedules (with confirmation)
- **Bulk Operations**: Bulk schedule creation, duplicate schedules

#### 4.1.4 Features

- Calendar view (monthly, weekly, daily) with timezone support
- Schedule conflict detection (across timezones)
- Daily recurring schedule management
- Timezone conversion and display
- Program search and filtering
- Schedule export (PDF, CSV)
- Program status indicators
- Schedule approval workflow (for Program Directors)

### 4.2 Advertisement Banner Management

#### 4.2.1 Advertisement Entity

- **Advertisement ID**: Unique identifier
- **Title**: Advertisement title
- **Description**: Ad content/description
- **Type**: Banner, Audio Ad, Video Ad, Text Ad
- **Media Files**: Image, audio, or video file URLs
- **Target URL**: Click-through URL (if applicable)
- **Status**: Draft, Active, Paused, Expired
- **Start Date**: When ad should start showing
- **End Date**: When ad should stop showing
- **Priority**: High, Medium, Low (for display order)
- **Target Programs**: Programs where ad should appear (program-based targeting only)
- **Impressions**: View count
- **Clicks**: Click count
- **Created By / Updated By**: User tracking
- **Created At / Updated At**: Timestamps

#### 4.2.2 Banner Entity

- **Banner ID**: Unique identifier
- **Title**: Banner title
- **Image URL**: Banner image file
- **Link URL**: Click-through URL
- **Position**: Top, Bottom, Sidebar, In-Stream
- **Status**: Active, Inactive
- **Start Date / End Date**: Display period
- **Target Programs**: Programs where banner appears
- **Display Order**: Order of appearance
- **Created By / Updated By**: User tracking
- **Created At / Updated At**: Timestamps

#### 4.2.3 CRUD Operations

- **Create**: Upload and configure advertisements/banners
- **Read**: View ad list, banner gallery, analytics
- **Update**: Edit ad content, scheduling, targeting
- **Delete**: Remove ads/banners (with archive option)
- **Bulk Operations**: Bulk status updates, bulk deletion

#### 4.2.4 Features

- Media upload and management
- Ad scheduling calendar
- Performance analytics (impressions, clicks, CTR)
- Ad preview functionality
- Program targeting
- Ad rotation management
- Banner position management

### 4.3 Social Media Links Management

#### 4.3.1 Social Media Link Entity

- **Link ID**: Unique identifier
- **Program ID**: Foreign key to Program (nullable for station-wide links)
- **Platform**: Facebook, Twitter, Instagram, YouTube, TikTok, etc.
- **URL**: Social media profile/page URL
- **Display Name**: Custom display name
- **Icon**: Platform icon (platform-specific icons only, auto-assigned based on platform)
- **Order**: Display order
- **Status**: Active, Inactive
- **Created By / Updated By**: User tracking
- **Created At / Updated At**: Timestamps

#### 4.3.2 CRUD Operations

- **Create**: Add social media links (program-specific or station-wide)
- **Read**: View links by program or all links
- **Update**: Edit link URLs, display names, order
- **Delete**: Remove social media links

#### 4.3.3 Features

- Platform validation
- Link preview
- Bulk import/export
- Program-specific vs. station-wide links
- Social media analytics integration (future)

### 4.4 Messages Management

#### 4.4.1 Message Entity

- **Message ID**: Unique identifier
- **Program ID**: Foreign key to Program
- **Sender Name**: Listener name (optional)
- **Sender Email**: Listener email (optional)
- **Sender Phone**: Listener phone (optional)
- **Subject**: Message subject
- **Content**: Message body/text
- **Message Type**: General, Request, Feedback, Complaint
- **Status**: New, Read, Replied, Archived
- **Priority**: Low, Medium, High, Urgent
- **Assigned To**: User assigned to handle message
- **Replies**: Related reply messages
- **Created At / Updated At**: Timestamps
- **Expires At**: Message expiration time
- **Device Id**: Device sent from

#### 4.4.2 Reply Entity

- **Reply ID**: Unique identifier
- **Message ID**: Foreign key to Message
- **Content**: Reply text
- **Replied By**: User who replied
- **Created At**: Timestamp

#### 4.4.3 CRUD Operations

- **Create**: Receive messages from mobile app/API
- **Read**: View messages, filter by program, status, type
- **Update**: Mark as read, change status, assign to user
- **Delete**: Archive or delete messages
- **Reply**: Create replies to messages

#### 4.4.4 Features

- Message inbox with filters
- Unread message count
- Message search
- Push notifications via OneSignal for new messages
- Message assignment
- Reply history
- Export messages

### 4.5 Track Request Management

#### 4.5.1 Track Request Entity

- **Request ID**: Unique identifier
- **Program ID**: Foreign key to Program
- **Track Title**: Song/track title
- **Artist**: Artist name
- **Requester Name**: Listener name (optional)
- **Requester Email**: Listener email (optional)
- **Device ID**: Device identifier for tracking request limits
- **Status**: Pending, Approved, Rejected, Played
- **Priority**: Low, Medium, High
- **Requested At**: When request was made
- **Approved By**: User who approved
- **Approved At**: Approval timestamp
- **Played At**: When track was played (if applicable)
- **Notes**: Internal notes
- **Created At / Updated At**: Timestamps

**Note**: Maximum of 5 track requests per user/device per program (enforced at API level)

#### 4.5.2 CRUD Operations

- **Create**: Receive track requests from mobile app/API
- **Read**: View requests, filter by program, status, date
- **Update**: Approve/reject requests, update status
- **Delete**: Remove requests (with archive option)
- **Bulk Operations**: Bulk approve/reject

#### 4.5.3 Features

- Request queue by program
- Approval workflow
- Duplicate request detection
- Request limit enforcement (5 requests per user/device per program)
- Track search (integration with music library - future)
- Request analytics
- Export requests
- Playlist integration (future)

### 4.6 Program Favorites Management

#### 4.6.1 Program Favorite Entity

- **Favorite ID**: Unique identifier
- **Program ID**: Foreign key to Program
- **Device ID**: Device identifier for the listener
- **User Email**: Listener email (optional, for account-based favorites)
- **Notification Enabled**: Boolean flag for program start notifications
- **Created At / Updated At**: Timestamps

#### 4.6.2 CRUD Operations

- **Create**: Add program to favorites (via mobile app/API)
- **Read**: View user's favorite programs
- **Update**: Toggle notification preferences
- **Delete**: Remove program from favorites

#### 4.6.3 Features

- Favorite/unfavorite programs
- List of favorite programs
- Notification toggle for program start alerts
- Automatic push notifications when favorited program is about to start
- Favorite count per program (for analytics)

## 5. API Requirements (Mobile App Integration)

### 5.1 Authentication

- API token-based authentication (Laravel Sanctum)
- Token generation and management
- Rate limiting per token
- Device ID tracking for request limits

### 5.2 Endpoints

#### 5.2.1 Program Schedules

- `GET /api/programs` - List all active programs
- `GET /api/programs/{id}` - Get program details
- `GET /api/schedules` - Get program schedules (with date filters)
- `GET /api/schedules/upcoming` - Get upcoming schedules
- `GET /api/schedules/current` - Get currently on-air program

#### 5.2.2 Advertisements & Banners

- `GET /api/banners` - Get active banners
- `GET /api/banners/{programId}` - Get banners for specific program
- `GET /api/advertisements` - Get active advertisements
- `GET /api/advertisements/{programId}` - Get ads for specific program

#### 5.2.3 Social Media

- `GET /api/social-links` - Get all active social media links
- `GET /api/social-links/program/{programId}` - Get links for program

#### 5.2.4 Messages

- `POST /api/messages` - Submit a message
- `GET /api/messages/{id}/status` - Check message status (optional)

#### 5.2.5 Track Requests

- `POST /api/track-requests` - Submit a track request (with device_id, enforces 5 request limit per device/program)
- `GET /api/track-requests/{id}/status` - Check request status

#### 5.2.6 Program Favorites

- `GET /api/favorites` - Get all favorite programs for device/user
- `POST /api/favorites` - Add program to favorites (requires program_id and device_id)
- `DELETE /api/favorites/{programId}` - Remove program from favorites
- `PATCH /api/favorites/{programId}` - Update favorite settings (e.g., toggle notifications)
- `GET /api/favorites/{programId}` - Check if program is favorited

### 5.3 Response Format

- JSON format
- Consistent error handling
- Pagination for list endpoints
- Rate limiting headers

### 5.4 Push Notifications (OneSignal)

#### 5.4.1 Integration

- OneSignal SDK integration for push notifications
- Device token management for mobile app users
- Notification delivery tracking

#### 5.4.2 Notification Types

- **New Message**: Notify staff when new message is received
- **Track Request Approved**: Notify listeners when their track request is approved
- **Track Request Played**: Notify listeners when their requested track is played
- **Program Starting**: Notify listeners when a favorited program is about to start (15 minutes before start time)
- **System Announcements**: General station announcements (future)

#### 5.4.3 Implementation Requirements

- OneSignal API key configuration
- Device token storage and management
- Notification template management
- Delivery status tracking
- Error handling and retry logic
- Scheduled job to check upcoming programs (15 minutes before start) and send notifications to users who favorited the program
- Notification preferences management (users can enable/disable program start notifications)

## 6. User Interface Requirements

### 6.1 Dashboard

- Overview statistics (programs, messages, requests, ads, favorite counts) using shadcn/vue Card components
- Recent activity feed with shadcn/vue Table/List components
- Quick actions using shadcn/vue Button components
- Calendar widget for schedules (using shadcn/vue Calendar component or compatible library)
- Unread messages/requests count with badge indicators
- Most favorited programs widget using shadcn/vue Card components

### 6.2 Program Schedule Management

- Calendar view (monthly, weekly, daily) using shadcn/vue Calendar component
- List view with filters using shadcn/vue Table, Input, and Select components
- Program creation/edit form using shadcn/vue Form, Input, Textarea, Select, and Dialog components
- Schedule creation/edit form with date/time pickers
- Drag-and-drop schedule management (using compatible library with shadcn/vue styling)
- Conflict warnings using shadcn/vue Alert components

### 6.3 Advertisement Management

- Ad list with filters using shadcn/vue Table, Input, Select, and Badge components
- Ad creation/edit form with media upload using shadcn/vue Form, Input, File upload components
- Banner gallery using shadcn/vue Card and Grid layout components
- Ad performance dashboard with shadcn/vue Chart components (or compatible library)
- Scheduling calendar using shadcn/vue Calendar component

### 6.4 Social Media Management

- Link list with program grouping using shadcn/vue Table, Accordion, or Tabs components
- Link creation/edit form using shadcn/vue Form, Input, Select components
- Platform icon selection using shadcn/vue Popover or Combobox components
- Link preview using shadcn/vue Card components

### 6.5 Messages Management

- Inbox interface using shadcn/vue Table, Badge, and Avatar components
- Message detail view using shadcn/vue Card, Separator, and ScrollArea components
- Reply interface using shadcn/vue Form, Textarea, and Button components
- Filter and search using shadcn/vue Input, Select, and Command components
- Status indicators using shadcn/vue Badge components

### 6.6 Track Request Management

- Request queue interface using shadcn/vue Table, Badge, and Button components
- Request detail view using shadcn/vue Card and Separator components
- Approval interface using shadcn/vue Dialog, Form, and Button components
- Filter and search using shadcn/vue Input, Select, and Command components
- Status indicators using shadcn/vue Badge components

### 6.7 User Management

- User list using shadcn/vue Table, Avatar, and Badge components
- User creation/edit form using shadcn/vue Form, Input, Select, and Dialog components
- Role assignment using shadcn/vue Select, Checkbox, or Radio Group components
- Permission management using shadcn/vue Table, Checkbox, and Accordion components

### 6.8 Program Favorites Management (Admin View)

- Favorite statistics per program (favorite count) using shadcn/vue Card and Badge components
- List of users who favorited a program using shadcn/vue Table components
- Favorite analytics dashboard (most favorited programs) using shadcn/vue Chart components
- Export favorite data using shadcn/vue Button components

## 7. Technical Requirements

### 7.1 Technology Stack

- **Backend**: Laravel (existing)
- **Frontend**: Vue.js 3 with Inertia.js (existing)
- **UI Components**: shadcn/vue (existing)
- **Styling**: Tailwind CSS (existing)
- **Admin Panel**: FilamentPHP (existing)
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Fortify + Sanctum (existing)
- **File Storage**: Local/S3 for media files
- **API**: RESTful API with Laravel Sanctum
- **Push Notifications**: OneSignal integration for push notifications
- **Timezone Support**: PHP timezone handling for schedule management

### 7.2 Database Schema

- Programs table
- Schedules table
- Advertisements table
- Banners table
- Social Media Links table
- Messages table
- Message Replies table
- Track Requests table
- Program Favorites table
- User roles/permissions (extend existing)

### 7.3 File Storage

- Media upload handling
- Image optimization
- File validation
- Storage quota management (future)

### 7.4 Performance

- Pagination for large datasets
- Lazy loading for calendar views
- Caching for frequently accessed data
- API response optimization
- Scheduled jobs for program start notifications (runs every 5 minutes to check upcoming programs)

### 7.5 Security

- Role-based access control (RBAC)
- API rate limiting
- File upload validation
- XSS and CSRF protection
- SQL injection prevention

### 7.6 UI Component Standards

- All UI components will be built using **shadcn/vue** component library
- Components should follow shadcn/vue design patterns and styling
- Use Tailwind CSS for custom styling when needed
- Maintain consistency with existing shadcn/vue components in the project
- Leverage shadcn/vue composables and utilities for common patterns

## 8. Data Models & Relationships

### 8.1 Entity Relationships

```
User (1) ──< (Many) Programs (created_by)
User (1) ──< (Many) Programs (assigned_host)
Program (1) ──< (Many) Schedules
Program (1) ──< (Many) Social Media Links
Program (1) ──< (Many) Messages
Program (1) ──< (Many) Track Requests
Program (1) ──< (Many) Program Favorites
Program (Many) ──< (Many) Advertisements (pivot: program_advertisement)
Program (Many) ──< (Many) Banners (pivot: program_banner)
Message (1) ──< (Many) Message Replies
User (1) ──< (Many) Messages (assigned_to)
User (1) ──< (Many) Track Requests (approved_by)
Device (1) ──< (Many) Program Favorites (device_id)
```

## 9. Non-Functional Requirements

### 9.1 Usability

- Intuitive navigation
- Responsive design (mobile, tablet, desktop)
- Accessible UI (WCAG 2.1 AA compliance)
- Multi-language support (future)

### 9.2 Reliability

- Error handling and logging
- Data backup and recovery
- System monitoring

### 9.3 Scalability

- Single radio station support (no multi-tenancy required)
- Handle large number of schedules
- Efficient database queries
- Timezone-aware scheduling

### 9.4 Maintainability

- Clean code structure
- Comprehensive documentation
- Unit and feature tests

## 10. Future Enhancements (Out of Scope for MVP)

- Music library integration
- Live stream management
- Analytics and reporting dashboard
- Email marketing integration
- SMS notifications
- Podcast management
- Revenue tracking
- Multi-station support
- Advanced analytics and AI insights
- Mobile app push notifications

## 11. Success Criteria

### 11.1 Functional

- All CRUD operations work correctly
- Role-based permissions enforced
- API endpoints functional and documented
- Mobile app integration successful

### 11.2 Performance

- Page load time < 2 seconds
- API response time < 500ms
- Support 100+ concurrent users

### 11.3 User Experience

- Intuitive interface requiring minimal training
- < 3 clicks to complete common tasks
- Mobile-responsive design

## 12. Assumptions & Dependencies

### 12.1 Assumptions

- Users have basic computer literacy
- Internet connection available
- Mobile app will be developed separately
- Radio streaming service integration handled separately

### 12.2 Dependencies

- Larasonic Vue template (existing)
- Laravel ecosystem packages
- FilamentPHP admin panel
- File storage service (local or cloud)
- OneSignal SDK for push notifications
- PHP timezone extensions for schedule management

## 13. Validation Answers (Confirmed)

1. **Program Scheduling**: ✅ **YES** - Schedules will support time zones (multiple timezones supported)
2. **Recurring Schedules**: ✅ **Daily** - Recurring schedules will use daily pattern only
3. **Advertisement Targeting**: ✅ **Programs only** - Advertisements will target programs only (no demographic targeting for now)
4. **Message Types**: ✅ **No changes needed** - Current message types (General, Request, Feedback, Complaint) are sufficient
5. **Track Requests**: ✅ **YES** - Limit of **5 track requests per user/device per program** will be enforced
6. **Social Media**: ✅ **Platform-specific icons only** - Links will use platform-specific icons (auto-assigned, no custom icons)
7. **Notifications**: ✅ **OneSignal push notifications** - Push notifications will be implemented using OneSignal
8. **Analytics**: ✅ **Deferred** - Analytics requirements will be defined later
9. **Mobile App**: ✅ **Complete** - Current API endpoints are sufficient for mobile app needs
10. **Multi-tenancy**: ✅ **Single station** - System will support single radio station only (no multi-tenancy)

---

## Document Version

- **Version**: 1.1
- **Date**: 2024-12-25
- **Last Updated**: 2024-12-25
- **Status**: ✅ Validated - Ready for Implementation
- **Author**: Product Requirements Document

---

**Next Steps**:

1. Review and validate requirements
2. Prioritize features for MVP
3. Create detailed technical specifications
4. Begin implementation
