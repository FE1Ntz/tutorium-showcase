# Architecture and testing

Tutorium is a single Laravel application with a same-origin React frontend. Laravel owns navigation entry points, access checks, server-side validation, and persistence. React owns page rendering and interaction.

```mermaid
flowchart LR
    Browser["React and TypeScript"] -->|Page navigation| Web["Laravel web routes"]
    Web -->|Blade shell and page data| Browser
    Browser -->|Same-origin JSON| API["Laravel API routes"]
    API --> Controllers["Controllers, requests and policies"]
    Controllers --> Calendar["Calendar and tutor workflows"]
    Controllers --> Practice["Practice sessions and trainer services"]
    Controllers --> Materials["Lessons"]
    Practice --> Materials
    Materials --> Graph["Knowledge graph in code"]
    Calendar --> DB[("MySQL")]
    Practice --> DB
```

## Frontend and request lifecycle

Laravel maps web routes to page identifiers and props. The Blade shell embeds bootstrap data and the CSRF token. React selects the page by identifier. The workspace navigation hook fetches HTML for eligible internal links and extracts the next page’s embedded data. The application uses the JSON API for operations such as loading lessons and submitting practice answers.

API requests pass route middleware before reaching the controller. A controller, Form Request or policy handles validation and authorization where appropriate. Domain services coordinate state changes and Eloquent or the query builder persists them. Responses use JSON resources or controller/service payloads. The [API case study](api-design.md) follows a practice action through that path.

## Module boundaries

| Area | Responsibilities |
| --- | --- |
| Accounts | Registration, verification, password recovery, role-specific sessions, account management, audit records |
| Scheduling | Tutor work hours, recurring lessons, occurrence overrides, public availability and student calendars |
| Tutor–student workflows | Profiles, tutor discovery, cooperation, invitations, roster management, and tariff proposals |
| Practice | Trainer catalog, problem generation, grading, session history, and statistics |
| Materials | Lessons, models, ungraded questions, learning paths, and links from trainer steps to lessons |
| Knowledge graph | Mathematical concepts, typed relations, and prerequisite order. It does not depend on lessons or trainers |

## Testing strategy

On 24 December 2026 the suite had 347 PHPUnit tests and 34 Node tests, all passing.

- PHPUnit unit tests cover fraction arithmetic and arithmetic-generator invariants, including exact division with nonzero divisors.
- PHPUnit feature tests exercise role and ownership checks, onboarding and invitation flows, scheduling around daylight-saving changes, tariff transitions, practice session replay, and automatic session expiry. The suite is configured to use in-memory SQLite.
- Content tests check every written equality and model in the lessons, matching keys in both languages, and that questions do not send their answers to the browser. The `materials:validate` command runs the same structural validator as the tests.
- Node’s test runner exercises frontend helpers such as fraction visualization geometry, calendar behavior, and tutor filtering.
- Separate concurrency scripts exercise invitation, cooperation, and tariff workflows. SQLite feature tests and those scripts provide different coverage. In particular, the session replay feature tests exercise API behavior without establishing MySQL row-lock performance.

See the [selected tests](../code-examples/README.md#tests) and the [data model](database-design.md).
