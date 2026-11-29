# API design

Laravel serves JSON from `/api` and uses separate web routes for pages and account flows. The React client sends same-origin requests and reads validation and error payloads through a shared fetch wrapper.

| Method and path | Responsibility |
| --- | --- |
| `GET /api/public/tutors/{tutorProfile}/calendar/events` | Read a public calendar projection for the selected tutor |
| `GET /api/practice/trainers` | Read the trainer catalog |
| `GET /api/practice/overview` | Read practice totals and the latest active session |
| `GET /api/practice/sessions` | Page through session history |
| `POST /api/practice/sessions` | Create a session with its first exercise |
| `GET /api/practice/sessions/{session}` | Reload a session or review a supported fraction step |
| `GET /api/practice/sessions/{session}/details` | Page through exercises and responses |
| `POST /api/practice/sessions/{session}/actions` | Submit an answer, request a hint, advance, or finish |

Practice endpoints require an authenticated, active account with a verified email and the student role. The controller validates the request. The service scopes the session lookup to the authenticated user. Public calendar reads return availability and occupied slots with restricted detail.

## Example action lifecycle

```mermaid
sequenceDiagram
    participant UI as React session page
    participant API as Laravel API
    participant Sessions as PracticeSessions
    participant Trainer as Trainer service
    participant DB as MySQL
    UI->>API: POST action with request ID, version and exercise ID
    API->>API: Apply middleware, authorize student and validate input
    API->>Sessions: Execute action for the authenticated student
    Sessions->>DB: Lock owned session and check action receipt
    alt Existing request ID with same payload
        DB-->>Sessions: Saved response
    else New request with current version and exercise
        opt Answer or hint
            Sessions->>Trainer: Process input for current attempt
            Trainer-->>Sessions: Updated attempt and feedback
        end
        Sessions->>DB: Save state and receipt in a transaction
    else Conflicting state or request ID
        Sessions->>Sessions: Reject the action with a conflict
    end
    Sessions-->>API: State, saved response or conflict
    API-->>UI: JSON state, feedback or error
```

Creation returns `201`, including when the same creation input resumes an existing session. Invalid input returns `422`. An owned-record lookup returns `404` when the session is outside the student’s scope. Forbidden actions can return `403`. A `409` identifies cases such as a stale version, a mismatched exercise, or reuse of an action request ID with different input. On conflict, the client can reload current state. After an ambiguous failure, it can resubmit the same pending payload with the original request ID.

See the [controller, client and replay test](../code-examples/README.md).
