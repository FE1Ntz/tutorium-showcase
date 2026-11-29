# Math engine

**The backend is the single source of mathematical truth.** Laravel generates problems, checks integer answers and fraction steps, classifies errors, and computes progress from persisted attempts.

## Trainers and sessions

```mermaid
flowchart TD
    Page["React practice session"] --> Sessions["PracticeSessions"]
    Sessions --> Catalog["TrainerCatalog"]
    Catalog --> Fractions["FractionTrainer"]
    Catalog --> Integers["IntegerTrainer"]
    Fractions --> FractionCore["FractionPractice, FractionGenerator, FractionSteps and FractionMath"]
    Integers --> IntegerCore["ArithmeticPractice and ArithmeticGenerator"]
    FractionCore --> FA[("Fraction attempts")]
    IntegerCore --> IA[("Arithmetic attempts")]
    Sessions --> PS[("Sessions, exercises and action receipts")]
```

The `PracticeTrainer` interface defines four operations for normalizing settings, opening an attempt, presenting it, and applying an action. `TrainerCatalog` maps stable trainer IDs to implementations resolved through Laravel’s container. `PracticeSessions` manages ordering, progress, replay, and history above the trainer services.

In guided fraction mode, the server selects the next stage, validates its input, and stores confirmed steps. Depending on the problem, stages can cover a common denominator, conversion, calculation, and simplification. Independent fraction practice checks the submitted answer. Integer practice generates bounded exercises, including exact division, and verifies the submitted result server-side.

The session layer supports free practice and target counts. It creates the first exercise with the session, advances only when the exercise is complete, and derives counters and streaks from attempts. Older standalone attempts remain in a separate archive. Session-linked attempts must be managed through their session.

## Browser responsibilities and observed limits

The browser renders the server’s prompts, input fields, feedback, and fraction visualization data. It computes SVG coordinates, interpolates shape transitions, handles local input constraints, and can trigger the next action after a server-confirmed result. Those calculations and transitions do not determine correctness. Learning mode also exposes server-generated hints and lets learners review previously confirmed steps. Server authority controls grading and persistence. Some explanatory data is intentionally sent to the browser for teaching.

Adding a trainer involves an implementation of the contract and a catalog entry. The current session read model and React exercise rendering still branch on trainer type, and guided review is fraction-specific. A trainer with a new attempt shape also needs persistence and UI integration. The extension boundary centralizes dispatch while retaining those integration points.

See the [trainer contract and catalog](../code-examples/README.md#practice-backend).
