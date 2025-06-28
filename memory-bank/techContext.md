# GRMV Technical Context

## Technology Stack

### Backend
- Laravel 12
- PHP 8.3+
- MySQL 8.0
- Composer for dependency management

### Frontend
- Livewire for reactive components
- Alpine.js for lightweight JavaScript interactions
- TailwindCSS for styling
- Flowbite for UI components
- Vite for asset bundling

### Infrastructure
- AWS S3 for file storage
- Hosted web application (provider TBD)
- HTTPS encryption

## Development Environment

### Local Setup
- PHP 8.3+ with required extensions
- Composer for PHP dependencies
- Node.js and NPM for frontend tooling
- MySQL database
- Laravel Valet/Homestead/Sail for local development

### Version Control
- Git with GitHub for repository management
- Feature branch workflow

### Testing
- PHPUnit for PHP testing
- Pest as a testing framework
- Laravel Dusk for browser testing

## External Services

### File Storage
- AWS S3 for document storage
- Local filesystem for development

### Document Processing
- PDF parsing libraries
- Document conversion tools

## Security Considerations

### Authentication
- Laravel Fortify/Breeze for authentication
- Password policies
- CSRF protection

### Authorization
- Role-based access control
- Policy-based permissions

### Data Protection
- Input validation
- XSS protection
- SQL injection prevention

## Performance Optimization

### Caching
- Laravel's built-in caching system
- Query optimization

### Asset Management
- Vite for asset bundling and minification
- Image optimization

## Deployment Strategy

### CI/CD
- Automated testing
- Deployment pipeline

### Environments
- Development
- Staging
- Production

## Dependencies

### PHP Packages
- Laravel/Framework
- Laravel/Livewire
- Spatie/Laravel-Permission (for roles)
- League/Flysystem-AWS-S3 (for S3 integration)
- Relevant PDF/document processing libraries

### JavaScript Libraries
- AlpineJS
- TailwindCSS
- Flowbite UI components

## API Integrations
- None currently planned

## Database

### Schema Overview
- Users table with roles
- Candidates table
- Jobs table
- Many-to-many relationships
- File storage references

### Data Migration Strategy
- Laravel migrations for schema changes
- Seeders for initial data

## Monitoring & Logging
- Laravel's built-in logging
- Error tracking

## Backup Strategy
- Database backups
- File storage backups 