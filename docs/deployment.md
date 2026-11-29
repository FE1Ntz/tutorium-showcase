# Deployment

The private application uses a multi-stage Docker build and a Docker Compose production deployment. Node builds the React bundle, Composer prepares production dependencies in a PHP-FPM image, and Caddy serves public assets and forwards PHP requests. MySQL and application storage use persistent volumes.

```mermaid
flowchart LR
    CI["GitHub Actions"] --> Build["Build app and web images"]
    Build --> Transfer["Transfer release artifacts"]
    Transfer --> Release["Host deployment script"]
    Release --> DB[("MySQL and persistent storage")]
    Release --> Compose["Start Compose services"]
    Compose --> Web["Caddy"]
    Web --> App["Laravel on PHP-FPM"]
    App --> DB
```

The release script serializes deployments, loads the release images, and checks the database. It requires a nonempty database backup before putting the application in maintenance mode. It applies migrations and required seeds, starts the application and web containers, warms Laravel caches, and brings the application back up. It updates current and previous release pointers after the deployment. The release pointers and database backup provide inputs for operator-led recovery.

The source repository contains the build, release, and backup scripts. Host configuration, environment files, and deployment archives are private.
