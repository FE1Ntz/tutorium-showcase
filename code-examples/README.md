# Code examples

These excerpts follow two workflows through the application. Paths are shortened for browsing. Full files retain the original source. The table identifies selections and the one import change. The original Laravel and React applications supply the omitted routes, translations, dependencies, and surrounding UI. The geometry test can run independently with Node.js 22.18 or newer.

## Practice backend

| Example | Why it is here | Publication scope |
| --- | --- | --- |
| [SessionController.php](backend/SessionController.php) | Maps JSON requests to student-only session operations. Shows constructor injection, validation, and the response boundary. | Full file. Routes, middleware, and framework and service dependencies are external. |
| [PracticeSessions.excerpt.php](backend/PracticeSessions.excerpt.php) | Shows application-level session creation, row locking, and replay by creation request ID. | Original constructor and creation method. Action handling, persistence helpers, and other methods remain private. |
| [PracticeTrainer.php](backend/PracticeTrainer.php) | Defines the settings, attempt and action operations that the session layer can call. | Full interface. The trainer implementations and math core remain private. |
| [TrainerCatalog.php](backend/TrainerCatalog.php) | Shows how stable trainer identifiers resolve server-side implementations and localized metadata. | Full file. Trainer implementations and translation files are omitted. |

## Tutor roster

| Example | Why it is here | Publication scope |
| --- | --- | --- |
| [Student.excerpt.php](backend/Student.excerpt.php) | Shows how an Eloquent roster entry links its tutor, optional learner account, lessons, and invitations. | The original class header and relationships. Name and invitation-status helpers are omitted. |
| [StudentPolicy.php](backend/StudentPolicy.php) | Shows ownership checks and how linked or ended records affect a tutor’s editing rights. | Full file. User and roster model dependencies are external. |
| [SavePreliminaryStudentRequest.php](backend/SavePreliminaryStudentRequest.php) | Shows policy-backed authorization and validation before a preliminary roster record is saved. | Full file. Routing and translations are external. |
| [StudentResource.php](backend/StudentResource.php) | Shows one response shape for linked and preliminary learners, including fallback to locally held fields. | Full file. Contains field definitions and no learner values. |

## Practice frontend

| Example | Why it is here | Publication scope |
| --- | --- | --- |
| [http.ts](frontend/http.ts) | Shows same-origin fetch, CSRF and locale headers, and normalized API errors. | Full file. The page shell and shared type module are external. |
| [practiceSessions.ts](frontend/practiceSessions.ts) | Shows the typed API client for session creation, actions, and history. | Full file. The shared session type module is external. |
| [PracticeSessionPage.excerpt.tsx](frontend/PracticeSessionPage.excerpt.tsx) | Shows how React guards in-flight requests, reuses pending payloads, and surfaces feedback or conflicts. | Original action handler. The surrounding component state, effects and rendering are omitted. |
| [fractionGeometry.ts](frontend/fractionGeometry.ts) | Shows interpolation between SVG shapes for the fraction explanation. Server-provided segment data drives the scene. | Full pure helper. The rendering component and server visualization payload producer are omitted. |

## Tests

| Example | Why it is here | Publication scope |
| --- | --- | --- |
| [PracticeSessionsTest.excerpt.php](tests/PracticeSessionsTest.excerpt.php) | Exercises replay of wrong answers and next actions, stale versions, and persisted statistics through the HTTP API. | Selected original test and its helpers. Requires the private Laravel project and database fixtures. |
| [ArithmeticGeneratorTest.php](tests/ArithmeticGeneratorTest.php) | Asserts expected arithmetic results and checks generator invariants across difficulty levels. | Full test. The integer generator and PHPUnit runtime are external. |
| [fraction-geometry.mjs](tests/fraction-geometry.mjs) | Checks stable vertex counts, finite coordinates, and bar layout over multiple partitions. | Original assertions. Import path adapted to this repository layout. |

```sh
node --test code-examples/tests/fraction-geometry.mjs
```
