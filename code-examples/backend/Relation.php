<?php

namespace App\Services\Knowledge;

/** Types of edges. `from` is the concept the edge is written at; see docs/knowledge-graph.md. */
enum Relation: string
{
    /** from cannot be understood without to. The only type that must not form a cycle. */
    case Prerequisite = 'prerequisite';
    /** to is useful to study before from, but not required. */
    case RecommendedBefore = 'recommended-before';
    /** Comparing the two helps; read in both directions. */
    case Related = 'related';
    /** from is applied in to. */
    case Application = 'application';
    /** from is another way to find to. */
    case AlternativeMethod = 'alternative-method';
}
