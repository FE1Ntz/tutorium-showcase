# Math engine

**The backend is the single source of mathematical truth.** Laravel generates problems, checks answers and fraction steps, classifies errors, and computes progress from persisted attempts.

## Trainers and sessions

```mermaid
flowchart TD
    Page["React practice session"] --> Sessions["PracticeSessions"]
    Sessions --> Catalog["TrainerCatalog"]
    Catalog --> Fractions["FractionTrainer"]
    Catalog --> Integers["IntegerTrainer"]
    Catalog --> Decimals["DecimalTrainer"]
    Catalog --> Powers["PowerTrainer"]
    Catalog --> Divisors["GcdTrainer and LcmTrainer"]
    Fractions --> FractionCore["FractionPractice, FractionGenerator, FractionSteps and FractionMath"]
    Integers --> IntegerCore["ArithmeticPractice and ArithmeticGenerator"]
    FractionCore --> FA[("Fraction attempts")]
    IntegerCore --> IA[("Arithmetic attempts")]
    Decimals --> DA[("Decimal attempts")]
    Powers --> PA[("Power attempts")]
    Divisors --> GA[("Divisor attempts")]
    Sessions --> PS[("Sessions, exercises and action receipts")]
```

The `PracticeTrainer` interface defines four operations for normalizing settings, opening an attempt, presenting it, and applying an action. `TrainerCatalog` maps stable trainer IDs to implementations resolved through Laravel’s container. `PracticeSessions` manages ordering, progress, replay, and history above the trainer services.

Practice is answer-first. After a wrong answer in a fraction exercise, the student can move that attempt to the step-by-step breakdown. Students learning a new topic can choose to start every fraction exercise with the steps. In the breakdown, the server selects the next stage, validates its input, and stores confirmed steps. Depending on the problem, stages can cover a common denominator, conversion, calculation, and simplification.

| Trainer | Exercises |
| --- | --- |
| Fractions | Addition and subtraction with equal or different denominators |
| Integers | Four operations with exact division, optionally with negative numbers |
| Decimals | Four operations, optionally with negative numbers |
| Powers | Product, quotient, and power of a power; optional zero and negative exponents |
| Greatest common divisor, least common multiple | Two or three numbers |

The decimal, power, and divisor generators draw about a third of their exercises from edge cases, such as a zero inside a quotient, a hidden exponent of 1, or coprime composite numbers. The divisor trainers also name what a wrong answer shows. For example, 7 for the greatest common divisor of 28 and 42 is a common divisor but not the greatest.

The session layer supports free practice and target counts. Difficulty can stay fixed or rise from easy to hard during a session. A session ends after 10 minutes without activity, at the time of its last action. The check runs on the next practice request, so it needs no scheduler.

`PracticeSessions` creates the first exercise with the session, advances only when the exercise is complete, and derives counters and streaks from attempts. Accuracy is the share of solved exercises among all submitted answers. Session-linked attempts must be managed through their session.

## Browser responsibilities and observed limits

The browser renders the server’s prompts, input fields, feedback, and fraction visualization data. It lays out fraction bars, handles local input constraints, and can trigger the next action after a server-confirmed result. Those calculations do not determine correctness. Learners can request server-generated hints and review previously confirmed fraction steps. Server authority controls grading and persistence. Some explanatory data is intentionally sent to the browser for teaching.

Adding a trainer involves an implementation of the contract and a catalog entry. The current session read model and React exercise rendering still branch on trainer type, and guided review is fraction-specific. A trainer with a new attempt shape also needs persistence and UI integration. The extension boundary centralizes dispatch while retaining those integration points.

Fractions and the two divisor trainers link each open exercise to [the lessons it depends on](knowledge-graph.md). See the [trainer contract and catalog](../code-examples/README.md#practice-backend).
