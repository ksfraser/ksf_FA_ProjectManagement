<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\ProjectManagement\Engine;

use Ksfraser\ProjectManagement\Scheduling\TaskDependencyGraph as BaseTaskDependencyGraph;

/**
 * Task dependency graph / cycle detection for the CPM engine.
 *
 * Thin FA-side wrapper over `Ksfraser\ProjectManagement\Scheduling\TaskDependencyGraph`
 * in ksfraser/ksf-project-management.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_ProjectManagement
 * @since   1.0.0
 *
 * @BABOK Related: FR-PM-006-002, BR-PM-006
 * @UML Note: ProjectDcs/003-Scheduling/ARCH-PM-006-standalone-cpm-package.md
 */
class TaskDependencyGraph extends BaseTaskDependencyGraph
{
}
