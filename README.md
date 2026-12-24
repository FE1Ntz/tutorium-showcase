# Tutorium

Tutorium is a SaaS product for independent math tutors and their students. It brings lesson scheduling, student records, math practice, and interactive lessons into one workspace. Tutors can share availability without exposing private lesson details. Students can resume a practice session, review their work, and open the lessons an exercise depends on.

**Product status:** In production and under active development.

## What the product does

- Tutors manage recurring lessons, occurrence overrides, working hours, and student records.
- Students can discover published tutor profiles, request cooperation, and join a tutor’s roster by invitation. Tutors and students can review proposed lesson tariffs.
- Students practise with six trainers: fractions, integers, decimals, powers, greatest common divisor, and least common multiple. They answer first. After a mistake in a fraction exercise they can work through the same exercise step by step. The practice area includes progress, session history, and per-exercise review.
- Students read 32 interactive lessons on fractions and divisibility, in Ukrainian and English. A knowledge graph determines which lessons an exercise links to.

## Screenshots

**Guided fractions.** The student tests a common denominator on the model before submitting it.

![Fraction exercise 1/4 + 1/6 with two bars showing that cutting into 12 parts fits both fractions](screenshots/guided-fractions.png)

**Lessons for an exercise.** After a mistake, the application suggests where to start reading.

![List of lessons for a GCD exercise with a highlighted starting point](screenshots/exercise-lessons.png)

**Tutor calendar.** Recurring and one-off lessons appear over the tutor’s working hours.

![Weekly tutor calendar with recurring and one-off lessons over highlighted working hours](screenshots/tutor-calendar.png)

See [all screenshots](screenshots/README.md). They use synthetic demo data.

## How it works

Laravel serves the page shell and a same-origin JSON API. React and TypeScript handle interaction and visualization. MySQL stores lesson schedules, tutor–student relationships, and practice state. The production build uses Vite, Tailwind CSS, Docker Compose, Caddy, and PHP-FPM. The backend test suite uses PHPUnit.

- **Server-graded practice.** Laravel generates problems, checks answers and intermediate steps, and records progress. React renders exercises, sends input, and displays feedback.
- **Lessons derived from a concept graph.** Mathematical ideas and their prerequisites form a typed graph in code. The application uses it to suggest what to read first. A validation command checks the graph, lessons, trainers, and both languages against each other.
- **Retryable session actions.** A repeated request can replay its stored response. Version and exercise checks detect stale actions before they can change a session.
- **Separate roster and account records.** Tutors can schedule lessons for a learner before the learner registers. Linking an account preserves the tutor’s existing roster and lessons.
- **Recurring schedules across time zones.** Weekly lessons and availability follow the tutor’s local time. The API projects them into the viewer’s requested week.

## Developer contribution

I contributed across the Laravel API and data model, the React workspace, and automated tests. The examples trace three workflows through those layers so the implementation can be discussed in a technical interview.

## Explore the case study

- [Architecture and testing](docs/architecture.md)
- [Database design](docs/database-design.md)
- [API design](docs/api-design.md)
- [Math engine](docs/math-engine.md)
- [Knowledge graph and lessons](docs/knowledge-graph.md)
- [Technical decisions](docs/technical-decisions.md)
- [Security and access control](docs/security.md)
- [Deployment](docs/deployment.md)
- [Code examples](code-examples/README.md)
- [Screenshots](screenshots/README.md)

Tutorium remains a private commercial product. This repository contains selected documentation and source excerpts. See the [publication notice](NOTICE.md).
