# Database design

This relationship view focuses on scheduling, onboarding, and practice. Framework tables and account audit fields are outside this view.

```mermaid
erDiagram
    USERS ||--o| TUTOR_PROFILES : has
    USERS ||--o| STUDENT_PROFILES : has
    USERS ||--o{ STUDENTS : owns_roster_entries
    USERS o|--o{ STUDENTS : linked_learner
    USERS ||--o{ CALENDAR_EVENTS : owns
    USERS ||--o{ WORKING_HOURS : defines
    STUDENTS o|--o{ CALENDAR_EVENTS : associated_with
    CALENDAR_EVENTS ||--o{ CALENDAR_EVENT_OVERRIDES : has
    STUDENTS ||--o{ STUDENT_INVITATIONS : has
    STUDENTS ||--o{ TARIFF_AGREEMENTS : has
    USERS ||--o{ COOPERATION_REQUESTS : tutor_party
    USERS ||--o{ COOPERATION_REQUESTS : student_party
    STUDENTS o|--o{ COOPERATION_REQUESTS : linked_roster_entry
    USERS ||--o{ PRACTICE_SESSIONS : owns
    USERS ||--o{ FRACTION_ATTEMPTS : owns
    USERS ||--o{ ARITHMETIC_ATTEMPTS : owns
    USERS ||--o{ DECIMAL_ATTEMPTS : owns
    USERS ||--o{ POWER_ATTEMPTS : owns
    USERS ||--o{ DIVISOR_ATTEMPTS : owns
    PRACTICE_SESSIONS ||--o{ PRACTICE_SESSION_EXERCISES : orders
    PRACTICE_SESSIONS ||--o{ PRACTICE_SESSION_ACTIONS : records
    FRACTION_ATTEMPTS ||--o{ FRACTION_ATTEMPT_ACTIONS : records
    ARITHMETIC_ATTEMPTS ||--o{ ARITHMETIC_ATTEMPT_ACTIONS : records
    DECIMAL_ATTEMPTS ||--o{ DECIMAL_ATTEMPT_ACTIONS : records
    POWER_ATTEMPTS ||--o{ POWER_ATTEMPT_ACTIONS : records
    DIVISOR_ATTEMPTS ||--o{ DIVISOR_ATTEMPT_ACTIONS : records
```

## Scheduling and onboarding

The roster entry is tutor-owned. Its nullable account reference links a learner once they register or cooperate with the tutor. Calendar events can reference a roster entry, so accepting an invitation can link the learner without rewriting event associations. A recurring event has a unique override per original occurrence start. This supports changing an individual occurrence while preserving the series.

Pending cooperation requests and tariff offers use composite uniqueness with a status-dependent key. Tariff proposals use a student/subject/duration scope. Recorded history stays available after a proposal leaves the pending state.

## Practice

- Sessions belong to a user and retain trainer settings, mode, format, status, version, and timestamps. The user and creation request ID form a unique key.
- Each exercise has a position within its session. A unique trainer/attempt pair prevents a single attempt from being attached to multiple exercise rows.
- The exercise chooses its attempt table through the trainer discriminator. The diagram omits that application-managed association because there is no direct foreign key from the exercise to an attempt table. The greatest common divisor and least common multiple trainers share one table.
- Session action records are unique by session and request ID. Trainer attempt action records also have attempt-scoped request IDs. Session history can retrieve submitted inputs and associated feedback.
- A finished session with no solved exercises and no mistakes is deleted together with its attempts and receipts.
- Concepts, lessons, and learning paths live in code and translation files. They have no tables, and reading a lesson stores nothing about the student.
- History queries use user, status, or completion timestamps supported by indexes. The session service aggregates progress from exercise attempts.

See the [decision on roster records](technical-decisions.md) and the [practice flow](math-engine.md).
