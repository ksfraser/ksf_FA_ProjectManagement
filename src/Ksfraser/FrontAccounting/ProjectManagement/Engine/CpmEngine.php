<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\ProjectManagement\Engine;

use Ksfraser\ProjectManagement\Scheduling\CpmEngine as BaseCpmEngine;

/**
 * Pure Critical Path Method engine (BR-PM-006).
 *
 * Thin FA-side wrapper over `Ksfraser\ProjectManagement\Scheduling\CpmEngine`
 * in ksfraser/ksf-project-management. All scheduling logic (forward/backward
 * passes, float, critical path, relation bounds FS/SS/FF/SF) lives in the
 * package; this class exists only so existing FA-side references
 * (`ksfraser\FrontAccounting\ProjectManagement\Engine\CpmEngine`) keep working
 * without a composer autoload entry for the package namespace.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_ProjectManagement
 * @since   1.0.0
 *
 * @BABOK Related: FR-PM-006-001, BR-PM-006
 * @UML Note: ProjectDcs/003-Scheduling/ARCH-PM-006-standalone-cpm-package.md
 */
class CpmEngine extends BaseCpmEngine
{
}
