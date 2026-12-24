# Technical decisions

These records describe decisions visible in the code. The alternatives are design comparisons. The original evaluation of those alternatives and the historical rationale need owner confirmation.

## ADR 001 · Server-authoritative grading

| Field | Description |
| --- | --- |
| **Context** | The fraction trainer supports step-by-step learning, and all six trainers support independently submitted answers. |
| **Problem** | Grading, feedback, and session progress need to agree across retries, reloads, and different clients. |
| **Decision** | Generate problems, validate responses, and derive progress server-side. Return prompts, visualization data, and feedback for the React client to render. |
| **Alternatives** | Grade in the browser, or share a grading library across client and server. |
| **Trade-offs** | Server-side grading adds a round trip and requires persisted attempt state. It keeps progression and grading in one execution environment. |
| **Consequences** | The frontend renders server state and handles interaction. Trainer changes require updates to the relevant server logic and, when the presentation contract changes, to its React rendering. |

## ADR 002 · Versioned actions with stored receipts

| Field | Description |
| --- | --- |
| **Context** | A session continues across requests and can be reopened in another tab. A successful response can be lost after the server commits a change. |
| **Problem** | Retries should avoid double-counting answers and creating duplicate exercises. New actions based on stale state should fail predictably. |
| **Decision** | Lock the session row while processing an action. Check for a saved request receipt first and validate version and exercise for new actions. Store the response with the state change. |
| **Alternatives** | Use version checking alone, or keep only a record that a request ID was already processed. |
| **Trade-offs** | Full receipts increase storage and serialize mutations per session. Matching retries can return the original output without applying another transition. |
| **Consequences** | The browser keeps a pending payload across ambiguous failures. To recover from a conflict, it fetches current state before submitting a new action. |

## ADR 003 · Tutor-owned roster entries

| Field | Description |
| --- | --- |
| **Context** | A tutor can keep lesson records before a learner has signed up. A learner may work with multiple tutors. |
| **Problem** | Linking an account should preserve the existing schedule and the tutor’s control over their own records. |
| **Decision** | Model the tutor’s roster entry and the learner’s account separately. Link the roster entry to a learner account when appropriate and keep lessons attached to the roster entry. |
| **Alternatives** | Require registration before scheduling, or create placeholder user accounts for unregistered learners. |
| **Trade-offs** | The application must reconcile local and registered profile information and handle unlinked entries. Tutors can continue scheduling during onboarding. |
| **Consequences** | Authorization uses tutor ownership of the roster record. The resource can present account profile fields for linked learners and local roster fields for preliminary entries. |

## ADR 004 · Knowledge graph in code

| Field | Description |
| --- | --- |
| **Context** | Lessons and trainers cover connected ideas. Simplifying a fraction relies on common divisors, which rely on division without a remainder. |
| **Problem** | Lists of related lessons written by hand for each exercise drift apart as content grows. |
| **Decision** | Describe concepts and typed relations once, in PHP. Derive prerequisites and exercise reading lists from the graph, and check authored learning paths against it. Validate the graph, lessons, trainers, and translations together. |
| **Alternatives** | Store the graph in database tables, or maintain lesson lists for each trainer step. |
| **Trade-offs** | Content changes need a code change and a release. In return they go through review and tests, and need no migration or admin interface. |
| **Consequences** | Concept, lesson, and fragment identifiers must stay stable. A renamed concept needs an alias. A trainer gets reading lists once its steps are mapped to concepts. |
