<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\ProjectManagement\Dictionary;

use ksfraser\CommonDb\Contract\DbConnectionInterface;
use ksfraser\CommonDb\Adapter\FaDbAdapter;
use Ksfraser\ProjectManagement\Dictionary\Schema as BaseSchema;

/**
 * PM data dictionary — FA side.
 *
 * Extends the transport-agnostic `Ksfraser\ProjectManagement\Dictionary\Schema`
 * (ksfraser/ksf-project-management) and adds the FA runtime transport adapter
 * (`FaDbAdapter` → native `db_*` calls). The table-name constants and table
 * definitions are inherited unchanged from the package; this class exists only
 * to host `Schema::adapter()` so repository constructors can default their
 * `DbConnectionInterface` to the FA transport at runtime.
 *
 * install.sql remains the source of truth applied by FA at activation; these
 * definitions mirror it for dictionary-driven CRUD (insertSql/updateSql/
 * deleteSql) and are available for CREATE TABLE in standalone/CLI use.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_ProjectManagement
 * @since   1.0.0
 *
 * @UML Note: AGENTS.md §ksf_common_db (data-dictionary + query-builder)
 * @BABOK Related: N/A — the PM data dictionary itself has no requirement in this repo.
 *   Replaces the previous `@BABOK BR-012`, which matches no ProjectDcs document. The
 *   tables here back FR-PROJECT-001-002, FR-PROJECT-003-001, FR-PROJECT-003-002-001
 *   and FR-PROJECT-004-001, plus the core PM tables.
 */
class Schema extends BaseSchema
{
    /**
     * The FA runtime adapter (native db_* only). DI'd into repositories by
     * default; tests/CLI inject PdoDbAdapter or a stub interface instead.
     *
     * @return DbConnectionInterface
     *
     * @BABOK Related: N/A — builds the FaDbAdapter this module is REQUIRED to use at runtime (native db_* calls; PdoDbAdapter is never used here)
     */
    public static function adapter(): DbConnectionInterface
    {
        return new FaDbAdapter(defined('TB_PREF') ? TB_PREF : '');
    }
}
