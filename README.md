# Tutorium

Tutorium is a SaaS product for independent tutors and their students. It brings lesson scheduling, student records, and independent math practice into one workspace. Tutors can share availability without exposing private lesson details, and students can resume a practice session and review their work.

**Product status:** In production and under active development.

## What the product does

- Tutors manage recurring lessons, occurrence overrides, working hours, and student records.
- Students can discover published tutor profiles, request cooperation, and join a tutor’s roster by invitation. Tutors and students can review proposed lesson tariffs.
- Students can practise fractions and integer arithmetic in guided or independent sessions. The practice area includes progress, session history, and per-exercise review.

## How it works

Laravel serves the page shell and a same-origin JSON API. React and TypeScript handle interaction and visualization. MySQL stores lesson schedules, tutor–student relationships, and practice state. The production build uses Vite, Tailwind CSS, Docker Compose, Caddy, and PHP-FPM. The backend test suite uses PHPUnit.

- **Server-graded practice.** Laravel generates problems, checks answers and intermediate steps, and records progress. React renders exercises, sends input, and displays feedback.
- **Retryable session actions.** A repeated request can replay its stored response. Version and exercise checks detect stale actions before they can change a session.
- **Separate roster and account records.** Tutors can schedule lessons for a learner before the learner registers. Linking an account preserves the tutor’s existing roster and lessons.
- **Recurring schedules across time zones.** Weekly lessons and availability follow the tutor’s local time. The API projects them into the viewer’s requested week.

## Developer contribution

I contributed across the Laravel API and data model, the React workspace, and automated tests. The examples trace two workflows through those layers so the implementation can be discussed in a technical interview.

## Explore the case study

- [Architecture and testing](docs/architecture.md)
- [Database design](docs/database-design.md)
- [API design](docs/api-design.md)
- [Math engine](docs/math-engine.md)
- [Technical decisions](docs/technical-decisions.md)
- [Security and access control](docs/security.md)
- [Deployment](docs/deployment.md)
- [Code examples](code-examples/README.md)
- [Screenshot capture list](screenshots/README.md)

Tutorium remains a private commercial product. This repository contains selected documentation and source excerpts. See the [publication notice](NOTICE.md).
