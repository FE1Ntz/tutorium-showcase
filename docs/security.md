# Security and access control

## Application boundaries

- Laravel’s stateful Sanctum API supports same-origin sessions. The browser sends the CSRF token from the page shell with JSON requests.
- Practice and tutor workspace API routes require an active account and verified email. Platform administration uses its own privileged-role gate and checks session freshness.
- The tutor roster and calendar use ownership checks. The application scopes student session queries to the signed-in user. These checks apply to the record as well as the route.
- Public calendar responses use a restricted projection. Public tutor profile lookup does not confer write privileges.
- Email verification uses signed and rate-limited routes. The invitation service stores token hashes and checks availability on registration. Relevant registration, inspection, cooperation, practice, and admin actions are throttled.

The session action endpoint rejects client-supplied correctness and progress fields. Its service checks the current exercise and version before applying new actions. It stores receipts within the action transaction for consistent replay.

Lessons are available only to signed-in students. A lesson question reaches the browser without its answer, and Laravel checks the response. The lesson API accepts no arbitrary numbers, and numbers solved in a divisor lesson are never given as an exercise. The list of lessons for an exercise does not depend on its numbers.

## Evidence and scope

The source test suite covers unauthorized cross-tutor reads and writes, public calendar restrictions, account state, invitation handling, and student practice ownership. The [roster policy and Form Request](../code-examples/README.md#tutor-roster) illustrate the access boundary. This case study documents controls observed in the application code. It contains no production data or operational credentials.
