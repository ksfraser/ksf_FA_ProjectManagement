<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\ProjectManagement\Service;

use ksfraser\CommonDb\Contract\DbConnectionInterface;
use Ksfraser\ProjectManagement\Service\EventCloseTaskService as BaseEventCloseTaskService;
use ksfraser\FrontAccounting\ProjectManagement\Dictionary\Schema as FaSchema;

/**
 * EventCloseTaskService — FR-PM-007-002 task time-window close subscriber.
 *
 * Thin FA-side wrapper over `Ksfraser\ProjectManagement\Service\EventCloseTaskService`
 * in ksfraser/ksf-project-management. The FA-only addition is the constructor
 * default: when no transport is injected, the FA runtime adapter
 * (`FaDbAdapter` → native `db_*` calls) is used via `Schema::adapter()`.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_ProjectManagement
 * @since   1.0.0
 *
 * @BABOK Related: BR-007, FR-PM-007-002, FR-CAL-007-002
 */
class EventCloseTaskService extends BaseEventCloseTaskService
{
    /**
     * @param DbConnectionInterface|null $db transport; defaults to the FA
     *        runtime adapter when omitted
     *
     * @BABOK Related: BR-007, FR-PM-007-002, FR-CAL-007-002 — the ksf_event_closed subscriber
     */
    public function __construct(?DbConnectionInterface $db = null)
    {
        parent::__construct($db ?? FaSchema::adapter());
    }
}
