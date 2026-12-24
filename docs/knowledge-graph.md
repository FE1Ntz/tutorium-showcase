# Knowledge graph and lessons

Tutorium describes mathematical ideas and their connections as a graph in code. Lessons and trainers use it to decide what a student should read first.

On 24 December 2026 the graph had 45 concepts and 104 relations. They connect 32 lessons, 6 learning paths, and 158 explanations.

```mermaid
flowchart TD
    Registry["Concepts and relations"] --> Graph["KnowledgeGraph"]
    Lessons["Lessons, explanations and screens"] --> Library["Lesson library"]
    Curriculum["Topics and learning paths"] --> Library
    Graph --> Library
    Library --> Map["Trainer step to required lessons"]
    Mistakes["Recognised mistakes"] --> Map
    Map --> Trainers["Fractions, GCD and LCM trainers"]
    Validator["Curriculum validator"] -.->|checks| Graph
    Validator -.->|checks| Library
    Validator -.->|checks| Map
```

## Relations

| Relation | Meaning |
| --- | --- |
| Prerequisite | The idea cannot be understood without the other one. These relations must not form a cycle. |
| Recommended before | Useful to know first, but another route works. |
| Related | Comparing the two ideas helps. The relation is written once and read both ways. |
| Application | The idea is used in the other one. |
| Alternative method | Another way to find the same result. |

The distinction keeps optional knowledge optional. A greatest common divisor shortens the simplification of a fraction, but dividing step by step also works. It is therefore recommended and not required.

## From a mistake to a lesson

1. A student answers 7 for the greatest common divisor of 28 and 42.
2. Laravel records one error and returns the reason `not_greatest`: 7 divides both numbers, but a larger common divisor exists.
3. The student opens the list of lessons for this exercise. The graph supplies the prerequisites in order, and the recognised mistake selects the explanation to start with.
4. The lesson opens in a new tab. Reading it is neither a hint nor a mistake, and the exercise keeps its state.

A code that does not reveal a cause has no mapped explanation. The application then shows the ordered list without a starting point.

## Validation

`php artisan materials:validate` reports duplicate and unknown identifiers, circular prerequisites, lessons placed before their prerequisites, gaps in learning paths, and missing translations. A PHPUnit test runs the same validator.

## Current limits

- Lessons cover fractions and divisibility. The integer, decimal, and power trainers have no lessons yet.
- The application does not estimate what a student knows. It does not store lesson progress.

See the [graph implementation and its tests](../code-examples/README.md#knowledge-graph) and [ADR 004](technical-decisions.md).
